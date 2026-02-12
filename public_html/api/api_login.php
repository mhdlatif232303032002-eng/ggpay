<?php
// api_login.php - API untuk login admin
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['username']) || !isset($data['password'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Username dan password harus diisi']);
            exit();
        }

        $conn = getDBConnection();

        $sql = "SELECT id, username, password, email FROM admin_users WHERE username = :username";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':username' => $data['username']]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($data['password'], $user['password'])) {
            $updateSql = "UPDATE admin_users SET last_login = CURRENT_TIMESTAMP WHERE id = :id";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->execute([':id' => $user['id']]);

            $logSql = "INSERT INTO activity_logs (admin_username, action, description, ip_address) 
                       VALUES (:username, 'login', 'Admin login sukses', :ip)";
            $logStmt = $conn->prepare($logSql);
            $logStmt->execute([
                ':username' => $user['username'],
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
            ]);

            $token = bin2hex(random_bytes(32));

            echo json_encode([
                'success' => true,
                'message' => 'Login berhasil',
                'data' => [
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'token' => $token
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Username atau password salah'
            ]);
        }

    } catch(PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>