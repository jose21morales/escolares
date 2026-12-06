<?php

function saveOrderToDB(
    PDO $pdo,
    array|string $userSession,
    array $cartItems,
    string $paymentId,
    string $externalReference = ''
): ?int {
    // 1. Check inputs
    if (empty($cartItems) || trim($paymentId) === '' || $paymentId === 'N/A' || $paymentId === 'null') {
        #echo "<pre>DEBUG STOP 1 (Inputs): cart_count=" . count($cartItems) . " | paymentId=" . var_export($paymentId, true) . "</pre>";
        return null;
    }

    // 2. Resolve user
    $userId = null;
    $rawEmail = null;

    if (is_string($userSession)) {
        $rawEmail = $userSession;
    }

    if ($userId === null && is_string($rawEmail) && trim($rawEmail) !== '') {
        $userStmt = $pdo->prepare("SELECT client_id FROM clients WHERE email = :email LIMIT 1");
        $userStmt->execute([':email' => trim($rawEmail)]);
        $foundId = $userStmt->fetchColumn();
        if ($foundId !== false) {
            $userId = (int)$foundId;
        }
    }

    if ($userId === null) {
        #echo "<pre>DEBUG STOP 2 (User not found): userSession=" . var_export($userSession, true) . "</pre>";
        return null;
    }

    // 3. Check duplicate payment_id & execute transaction
    try {
        // NOTE: If your primary key in `orders` is `order_id` instead of `id`, change `SELECT id` below!
        $checkStmt = $pdo->prepare("SELECT id FROM orders WHERE payment_id = :payment_id LIMIT 1");
        $checkStmt->execute([':payment_id' => $paymentId]);
        $existingOrderId = $checkStmt->fetchColumn();
        if ($existingOrderId !== false) {
            #echo "<pre>DEBUG STOP 3 (Already exists): orderId=" . $existingOrderId . "</pre>";
            return (int)$existingOrderId;
        }

        $grandTotal = 0.0;
        foreach ($cartItems as $item) {
            $price = (float)($item['PRICE'] ?? 0);
            $qty = max(1, (int)($item['QUANTITY'] ?? 1));
            $grandTotal += ($price * $qty);
        }

        $pdo->beginTransaction();

        $orderSql = "INSERT INTO orders (client_id, payment_id, external_reference, total, status)
                     VALUES (:client_id, :payment_id, :external_reference, :total, 'approved')";
        $orderStmt = $pdo->prepare($orderSql);
        $orderStmt->execute([
            ':client_id'          => $userId,
            ':payment_id'         => $paymentId,
            ':external_reference' => $externalReference,
            ':total'              => round($grandTotal, 2),
        ]);

        $orderId = (int)$pdo->lastInsertId();

        $itemSql = "INSERT INTO order_items (order_id, product_id, product_name, product_img, unit_price, quantity)
                    VALUES (:order_id, :product_id, :product_name, :product_img, :unit_price, :quantity)";
        $itemStmt = $pdo->prepare($itemSql);

        foreach ($cartItems as $item) {
            $rawProductId = $item['ID'] ?? null;
            $productId = (is_numeric($rawProductId) && (int)$rawProductId > 0) ? (int)$rawProductId : null;
            $productName = (string)($item['NAME'] ?? '');
            $productImg = (string)($item['IMG'] ?? '');
            $unitPrice = (float)($item['PRICE'] ?? 0);
            $quantity = max(1, (int)($item['QUANTITY'] ?? 1));

            $itemStmt->execute([
                ':order_id'     => $orderId,
                ':product_id'   => $productId,
                ':product_name' => $productName,
                ':product_img'  => $productImg,
                ':unit_price'   => round($unitPrice, 2),
                ':quantity'     => $quantity,
            ]);
        }

        # DELETE CART AFTER TO BUY
        $clientId = $_SESSION['client_id'];
        $deleteCartStmt = $pdo->prepare("DELETE FROM cart WHERE client_id = :client_id");
        $deleteCartStmt->execute([':client_id' => $clientId]);

        $pdo->commit();
        #echo "<pre>DEBUG SUCCESS: Inserted orderId=" . $orderId . "</pre>";
        return $orderId;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<pre>DEBUG SQL/PHP ERROR: " . htmlspecialchars($e->getMessage()) . "</pre>";
        return null;
    }
}

?>