<?php

/**
 * Retrieves all products purchased by the logged-in user using PDO.
 *
 * @param PDO                  $pdo
 * @param array<string, mixed> $userSession
 * @return array<int, array<string, mixed>>
 */
function getPurchasedProductsFromDB(PDO $pdo, $userSession): array
{
    if (empty($userSession)) {
        return [];
    }

    $rawEmail = $userSession ?? null;

    // Resolve numeric user_id if only email is stored in session
    $userId = null;
    if (is_string($rawEmail) && trim($rawEmail) !== '') {
        $userStmt = $pdo->prepare("SELECT client_id FROM clients WHERE email = :email LIMIT 1");
        $userStmt->execute([':email' => trim($rawEmail)]);
        $foundId = $userStmt->fetchColumn();
        if ($foundId !== false) {
            $userId = (int)$foundId;
        }
    }

    if ($userId === null) {
        return [];
    }

    $sql = "SELECT
                oi.id AS order_item_id,
                oi.order_id,
                oi.product_id,
                oi.product_name,
                oi.product_img,
                oi.unit_price,
                oi.quantity,
                (oi.unit_price * oi.quantity) AS subtotal,
                o.payment_id,
                o.external_reference,
                o.created_at
            FROM order_items oi
            INNER JOIN orders o ON o.id = oi.order_id
            WHERE o.client_id = :user_id
              AND o.status = 'approved'
            ORDER BY o.created_at DESC, oi.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $userId]);

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return is_array($rows) ? $rows : [];
}