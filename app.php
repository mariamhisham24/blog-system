<?php
session_start();
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Comment.php';

// Auth Helper (adapt to your login)
function requireAuth($minRole = 'user') {
    $roles = ['user' => 1, 'author' => 2, 'admin' => 3];
    if (!isset($_SESSION['user_id']) || ($roles[$_SESSION['role']] ?? 0) < $roles[$minRole]) {
        header('Location: /login.php');  // Create a simple login if missing
        exit;
    }
}

// Slugify
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    return strtolower(trim($text, '-'));
}

// CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get URL Path
$requestUri = $_SERVER['REQUEST_URI'];
$path = trim(parse_url($requestUri, PHP_URL_PATH), '/');
$parts = explode('/', $path);
$module = $parts[0] ?? '';
$action = $parts[1] ?? 'index';
$param = $parts[2] ?? null;  // ID or slug

// Handle Forms (Global)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));  // Regenerate
}

// Blog Module
if ($module === 'blog') {
    requireAuth();
    $postModel = new Post();
    $commentModel = new Comment();
    switch ($action) {
        case 'index':
            $page = (int)($param ?? 1);
            $limit = 5;
            $offset = ($page - 1) * $limit;
            $posts = $postModel->getAll('published', $limit, $offset);
            $total = $postModel->getTotalCount('published');
            $pages = ceil($total / $limit);
            include 'views/articles/index.php';
            break;
        case 'create':
            requireAuth('author');
            $categoryModel = new Category();
            $categories = $categoryModel->getAll();
            if (isset($_POST['create_post'])) {
                $result = $postModel->create(
                    htmlspecialchars($_POST['title']),
                    slugify($_POST['title']),
                    $_POST['content'],  // HTML allowed
                    htmlspecialchars($_POST['excerpt']),
                    filter_var($_POST['featured_image'] ?? '', FILTER_SANITIZE_URL),
                    $_SESSION['user_id'],
                    (int)$_POST['category_id'],
                    $_POST['status']
                );
                if ($result) header('Location: /blog/index'); else $error = 'Creation failed';
            }
            include 'views/articles/create.php';
            break;
        case 'edit':
            requireAuth('author');
            $post = $postModel->getById((int)$param);
            if (!$post) die('Post not found');
            $categoryModel = new Category();
            $categories = $categoryModel->getAll();
            if (isset($_POST['update_post']) && $post['user_id'] == $_SESSION['user_id']) {
                $result = $postModel->update(
                    $post['id'],
                    htmlspecialchars($_POST['title']),
                    slugify($_POST['title']),
                    $_POST['content'],
                    htmlspecialchars($_POST['excerpt']),
                    filter_var($_POST['featured_image'] ?? '', FILTER_SANITIZE_URL),
                    (int)$_POST['category_id'],
                    $_POST['status']
                );
                if ($result) header('Location: /blog/index'); else $error = 'Update failed';
            }
            include 'views/articles/edit.php';
            break;
        case 'delete':
            requireAuth('admin');
            if (isset($_POST['delete_post'])) {
                $postModel->delete((int)$_POST['post_id']);
            }
            header('Location: /blog/index');
            break;
        case 'view':
            $post = $postModel->getBySlug($param);
            if (!$post) die('Post not found');
            $comments = $commentModel->getByPostId($post['id'], 1);  // Approved
            if (isset($_POST['add_comment'])) {
                $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
                $commentModel->create(
                    htmlspecialchars($_POST['name']),
                    filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
                    htmlspecialchars($_POST['content']),
                    $post['id'],
                    $user_id,
                    (int)($_POST['parent_id'] ?? null)
                );
                header("Location: /blog/view/" . $post['slug']);
            }
            include 'views/articles/view.php';
            break;
        default:
            http_response_code(404);
            echo '<div class="alert alert-danger">Blog page not found</div>';
    }
// Categories Module
} elseif ($module === 'categories') {
    requireAuth('admin');
    $categoryModel = new Category();
    switch ($action) {
        case 'index':
            $categories = $categoryModel->getAll();
            if (isset($_POST['delete_category'])) {
                $categoryModel->delete((int)$_POST['category_id']);
                header('Location: /categories/index');
            }
            include 'views/categories/index.php';
            break;
        case 'create':
            if (isset($_POST['create_category'])) {
                $result = $categoryModel->create(
                    htmlspecialchars($_POST['name']),
                    slugify($_POST['name']),
                    htmlspecialchars($_POST['description'])
                );
                if ($result) header('Location: /categories/index'); else $error = 'Creation failed';
            }
            include 'views/categories/create.php';
            break;
        case 'edit':
            $category = $categoryModel->getById((int)$param);
            if (!$category) die('Category not found');
            if (isset($_POST['update_category'])) {
                $result = $categoryModel->update(
                    $category['id'],
                    htmlspecialchars($_POST['name']),
                    slugify($_POST['name']),
                    htmlspecialchars($_POST['description'])
                );
                if ($result) header('Location: /categories/index'); else $error = 'Update failed';
            }
            include 'views/categories/edit.php';
            break;
        default:
            http_response_code(404);
            echo '<div class="alert alert-danger">Category page not found</div>';
    }
// Comments Management (Admin)
} elseif ($module === 'comments' && $action === 'manage') {
    requireAuth('admin');
    $postModel = new Post();
    $commentModel = new Comment();
    $comments = $commentModel->getByPostId(null, null);  // All, unapproved too
    if (isset($_POST['approve_comment'])) {
        $commentModel->approve((int)$_POST['comment_id']);
    }
    if (isset($_POST['delete_comment'])) {
        $commentModel->delete((int)$_POST['comment_id']);
    }
    include 'views/comments/manage.php';
} else {
    // Existing dashboard routing here
    include 'layouts/main.php';  // Fallback
}

// Simple Login Example (if you don't have one, create login.php)
// In login.php: if (password_verify($pass, $hashed)) { $_SESSION['user_id']=1; $_SESSION['role']='admin'; }
?>