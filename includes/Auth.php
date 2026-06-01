<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Security.php';

final class Auth
{
    public static function login(string $role, string $email, string $password): bool
    {
        $tables = [
            'admin' => 'admin_users',
            'teacher' => 'teachers',
            'student' => 'students',
        ];

        if (!isset($tables[$role])) {
            return false;
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare("SELECT * FROM {$tables[$role]} WHERE email = :email AND status = 'active' LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !Security::passwordVerify($password, $user['password_hash'])) {
            return false;
        }

        Security::startSession();
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'role' => $role,
            'name' => $user['name'],
            'email' => $user['email'],
            'college_id' => (int) ($user['college_id'] ?? 1),
        ];

        self::audit('login', $role, (int) $user['id']);
        return true;
    }

    public static function requireRole(array $roles): void
    {
        Security::startSession();
        $role = $_SESSION['user']['role'] ?? null;
        if (!$role || !in_array($role, $roles, true)) {
            header('Location: /modules/auth/login.php');
            exit;
        }
    }

    public static function user(): ?array
    {
        Security::startSession();
        return $_SESSION['user'] ?? null;
    }

    public static function logout(): void
    {
        Security::startSession();
        $_SESSION = [];
        session_destroy();
    }

    public static function audit(string $action, string $entity, int $entityId): void
    {
        try {
            $user = self::user();
            $stmt = Database::connection()->prepare(
                'INSERT INTO audit_logs (college_id, user_role, user_id, action, entity, entity_id, ip_address)
                 VALUES (:college_id, :role, :user_id, :action, :entity, :entity_id, :ip)'
            );
            $stmt->execute([
                'college_id' => $user['college_id'] ?? 1,
                'role' => $user['role'] ?? 'system',
                'user_id' => $user['id'] ?? null,
                'action' => $action,
                'entity' => $entity,
                'entity_id' => $entityId,
                'ip' => $_SERVER['REMOTE_ADDR'] ?? 'cli',
            ]);
        } catch (Throwable $ignored) {
        }
    }
}

