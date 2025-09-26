<?php

namespace app\models;

use mysqli;

require __DIR__ . '/../config/database.php';

class User {

    private static mysqli $conn;

    public static function init(mysqli $connection): void
    {
        self::$conn = $connection;
    }

    public static function all(): array
    {
        $users = [];
        $stmt = self::$conn->prepare('SELECT * FROM users ORDER BY created_at DESC');
        if ($stmt && $stmt->execute()) {
            $result = $stmt->get_result();
            while ($user = $result->fetch_assoc()) {
                $users[] = $user;
            }
        }
        $stmt?->close();
        return $users;
    }

    public static function getById(int $id): ?array
    {
        $stmt = self::$conn->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        if (!$stmt) return null;

        $stmt->bind_param("i", $id);
        $user = null;

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
        }

        $stmt->close();
        return $user;
    }

    public static function create(array $data): bool
    {
        $stmt = self::$conn->prepare(
            "INSERT INTO users (name, email, phone, password, is_admin) VALUES (?, ?, ?, ?, ?)"
        );
        if (!$stmt) return false;

        $rawPassword = $data['password'] ?? '123456';
        $hashedPassword = password_hash($rawPassword, PASSWORD_DEFAULT);

        $stmt->bind_param(
            "ssssi",
            $data['name'],
            $data['email'],
            $data['phone'],
            $hashedPassword,
            $data['is_admin']
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public static function update(array $data): bool
    {
        $stmt = self::$conn->prepare(
            "UPDATE users SET name = ?, email = ?, phone = ?, is_admin = ? WHERE id = ?"
        );
        if (!$stmt) return false;

        $stmt->bind_param(
            "sssii",
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['is_admin'],
            $data['id']
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public static function delete(int $id): bool
    {
        $stmt = self::$conn->prepare("DELETE FROM users WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
