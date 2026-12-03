<?php

/**
 * Retrieves user profile details from the database using PDO and $_SESSION['user'].
 *
 * @param PDO                  $pdo
 * @param array<string, mixed> $userSession
 * @return array<string, mixed>|null
 */
function getUserDetailsFromDB(PDO $pdo, $userSession): ?array
{
    if (empty($userSession)) {
        return null;
    }
    $rawEmail = $userSession ?? '';
    
    // Adjust table and column names to match your users table
    if (is_string($rawEmail) && trim($rawEmail) !== '') {
        $sql = "SELECT client_id, name, lastname, phone, date, email
                FROM clients
                WHERE email = :email
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => trim($rawEmail)]);
    } else {
        return null;
    }

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user !== false ? $user : null;
}