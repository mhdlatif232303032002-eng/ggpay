<?php
// api_get_transactions.php - API untuk mengambil semua transaksi
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $conn = getDBConnection();

        $sql = "SELECT 
            id, transaction_id, game_name, item_name, user_id, zone_id,
            whatsapp, payment_method, payment_number, price, status,
            proof_image, created_at, updated_at
        FROM transactions 
        ORDER BY created_at DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute();

        $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transactions as &$transaction) {
            $transaction['created_at'] = date('d/m/Y H:i:s', strtotime($transaction['created_at']));
            $transaction['updated_at'] = date('d/m/Y H:i:s', strtotime($transaction['updated_at']));
        }

        echo json_encode([
            'success' => true,
            'data' => $transactions,
            'total' => count($transactions)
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