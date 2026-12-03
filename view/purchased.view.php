<?php
$items = is_array($purchasedProducts ?? null) ? $purchasedProducts : [];
$totalSpent = 0.0;

foreach ($items as $row) {
    $totalSpent += (float)($row['subtotal'] ?? ((float)($row['unit_price'] ?? 0) * (int)($row['quantity'] ?? 1)));
}
?>

<section class="purchased-wrapper">
    <div class="purchased-card">
        <div class="purchased-header">
            <h2>Productos comprados</h2>
            <span class="purchased-summary">
                <?php echo count($items); ?> producto(s) &middot; Total: $<?php echo number_format($totalSpent, 2); ?>
            </span>
        </div>

        <?php if (!empty($items)): ?>
            <div class="purchased-table-wrap">
                <table class="purchased-table">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Producto</th>
                            <th>ID Pago</th>
                            <th>Cantidad</th>
                            <th>Precio unit.</th>
                            <th>Subtotal</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <?php
                            $qty = (int)($item['quantity'] ?? 1);
                            $unitPrice = (float)($item['unit_price'] ?? 0);
                            $subtotal = (float)($item['subtotal'] ?? ($qty * $unitPrice));
                            $imgFile = trim((string)($item['product_img'] ?? ''));
                            $dateRaw = $item['created_at'] ?? '';
                            $dateText = $dateRaw ? date('d/m/Y', strtotime((string)$dateRaw)) : '—';
                            ?>
                            <tr>
                                <td>
                                    <?php if ($imgFile !== ''): ?>
                                        <img class="purchased-thumb" src="img/<?php echo htmlspecialchars($imgFile, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars((string)($item['product_name'] ?? 'Producto'), ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php else: ?>
                                        <span>—</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars((string)($item['product_name'] ?? 'Producto'), ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><?php echo htmlspecialchars((string)($item['payment_id'] ?? 'N/A'), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo $qty; ?></td>
                                <td>$<?php echo number_format($unitPrice, 2); ?></td>
                                <td><strong>$<?php echo number_format($subtotal, 2); ?></strong></td>
                                <td><?php echo htmlspecialchars($dateText, ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="purchased-empty">
                <p>Aún no tienes productos comprados.</p>
                <a class="purchased-btn" href="index.php">Explorar productos</a>
            </div>
        <?php endif; ?>
    </div>
</section>