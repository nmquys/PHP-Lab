<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCafe Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4efe8;
            color: #2c241b;
            margin: 0;
            padding: 32px;
        }
        .card {
            max-width: 560px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(80, 50, 20, 0.12);
        }
        h1 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            text-align: left;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .total td { font-weight: bold; font-size: 1.05rem; }
        .ready { color: #1b7a3d; font-weight: bold; }
        .blocked { color: #b42318; font-weight: bold; }
        .debug {
            margin-top: 24px;
            background: #faf7f2;
            padding: 12px 16px;
            font-family: ui-monospace, monospace;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>SmartCafe Receipt</h1>
        <p>MSSV: 22110179 — NguyenMinhQuy</p>
        <table>
            <tr><th>Product</th><td><?= $productName ?></td></tr>
            <tr><th>Unit Price</th><td><?= $unitPrice ?> <?= CURRENCY ?></td></tr>
            <tr><th>Quantity</th><td><?= $quantity ?></td></tr>
            <tr><th>Subtotal</th><td><?= $subtotal ?> <?= CURRENCY ?></td></tr>
            <tr><th>Discount</th><td><?= $discount ?> <?= CURRENCY ?></td></tr>
            <tr><th>Packaging Fee</th><td><?= $packagingFee ?> <?= CURRENCY ?></td></tr>
            <tr><th>Service Fee</th><td><?= $serviceFee ?> <?= CURRENCY ?></td></tr>
            <tr class="total"><th>Total</th><td><?= $total ?> <?= CURRENCY ?></td></tr>
            <tr>
                <th>Status</th>
                <td class="<?= $canOrder ? 'ready' : 'blocked' ?>"><?= $orderStatus ?></td>
            </tr>
        </table>

        <div class="debug">
            <strong>Type boundary</strong><br>
            rawQuantity value: <?= $rawQuantity ?><br>
            rawQuantity type: <?= $rawQuantityType ?><br>
            quantity type after (int) cast: <?= $quantityType ?><br>
            specialNote type: <?= gettype($specialNote) ?><br>
            productAvailable type: <?= gettype($productAvailable) ?>
        </div>
    </div>
</body>
</html>
