<?php
// api_save_transaction.php - API untuk menyimpan transaksi dari customer
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['game']) || !isset($data['item']) || !isset($data['whatsapp'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            exit();
        }

        $transactionId = 'TRX' . time() . rand(1000, 9999);

        $conn = getDBConnection();

        $sql = "INSERT INTO transactions (
            transaction_id, game_name, item_name, user_id, zone_id, 
            whatsapp, payment_method, payment_number, price, 
            status, proof_image
        ) VALUES (
            :transaction_id, :game_name, :item_name, :user_id, :zone_id,
            :whatsapp, :payment_method, :payment_number, :price,
            :status, :proof_image
        )";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':transaction_id' => $transactionId,
            ':game_name' => $data['game'],
            ':item_name' => $data['item'],
            ':user_id' => $data['userId'] ?? '',
            ':zone_id' => $data['zoneId'] ?? '',
            ':whatsapp' => $data['whatsapp'],
            ':payment_method' => $data['paymentMethod'],
            ':payment_number' => $data['paymentNumber'],
            ':price' => $data['price'],
            ':status' => 'pending',
            ':proof_image' => $data['proofImage'] ?? ''
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Transaksi berhasil disimpan',
            'transaction_id' => $transactionId
        ]);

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