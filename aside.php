<?php
$currentPath = $_SERVER['REQUEST_URI'];
$currentPath = basename(parse_url($currentPath, PHP_URL_PATH)); // e.g. "users.php"
?>

<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link <?= $currentPath == 'index.php' || $currentPath == str_replace("/", "", $appConfig['app_url']) ? '' : 'collapsed' ?>" href="<?= $appConfig['app_url'] ?>">
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Users -->
        <?php
            $isUsersActive = ($currentPath == 'users.php');
        ?>
        <li class="nav-item">
            <a class="nav-link <?= $isUsersActive ? '' : 'collapsed' ?>" data-bs-target="#users-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person"></i><span>Users</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="users-nav" class="nav-content collapse <?= $isUsersActive ? 'show' : '' ?>" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="./users.php" class="<?= $isUsersActive ? 'active' : '' ?>">
                        <i class="bi bi-circle"></i><span>All Users</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Pages Heading -->
        <li class="nav-heading">Pages</li>

        <!-- Blank Page -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#">
                <i class="bi bi-file-earmark"></i>
                <span>Blank</span>
            </a>
        </li>

    </ul>

</aside><!-- End Sidebar-->
