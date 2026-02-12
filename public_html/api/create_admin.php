<?php
// create_admin.php
// Script untuk membuat user admin dengan password yang di-hash

require_once 'config.php';

$username = 'ggpay0109';
$password = 'jakartapusat213';
$email = 'admin@ggpay.com';

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

try {
    $conn = getDBConnection();

    // Cek apakah user sudah ada
    $checkSql = "SELECT id FROM admin_users WHERE username = :username";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute([':username' => $username]);

    if ($checkStmt->rowCount() > 0) {
        // Update password yang ada
        $sql = "UPDATE admin_users SET password = :password WHERE username = :username";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':password' => $hashedPassword,
            ':username' => $username
        ]);
        echo "✅ Password admin berhasil diupdate!\n";
    } else {
        // Insert user baru
        $sql = "INSERT INTO admin_users (username, password, email) 
                VALUES (:username, :password, :email)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':password' => $hashedPassword,
            ':email' => $email
        ]);
        echo "✅ Admin user berhasil dibuat!\n";
    }

    echo "\n📋 Kredensial Admin:\n";
    echo "Username: $username\n";
    echo "Password: $password\n";
    echo "Email: $email\n";
    echo "\n⚠️ PENTING: Hapus file ini setelah selesai!\n";

} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>