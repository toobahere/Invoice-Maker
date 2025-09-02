<?php
$file = __DIR__ . '/data/invoices.json';
$invoices = [];
if(file_exists($file)){
  $invoices = json_decode(file_get_contents($file), true) ?: [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invoice History</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Invoice History</h1>
      <a href="index.php" class="btn">＋ New Invoice</a>
    </div>
    <div class="card">
      <table class="table">
        <thead>
          <tr>
            <th>Invoice #</th>
            <th>Client</th>
            <th>Date</th>
            <th>Total (est.)</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach(array_reverse($invoices) as $inv): 
            $sub = 0; foreach($inv['items'] as $it){ $sub += floatval($it['qty'])*floatval($it['price']); }
            $tax = $sub * (floatval($inv['tax_percent'])/100.0);
            $disc = ($inv['discount_type']==='percent') ? $sub*(floatval($inv['discount_value'])/100.0) : floatval($inv['discount_value']);
            $total = max(0, $sub + $tax - $disc);
          ?>
          <tr>
            <td><?= $inv['invoice_number'] ?: $inv['id'] ?></td>
            <td><?= $inv['to_name'] ?></td>
            <td><?= htmlspecialchars($inv['invoice_date']) ?></td>
            <td><?= htmlspecialchars($inv['currency']) ?> <?= number_format($total,2) ?></td>
            <td>
              <a class="btn" href="view_invoice.php?id=<?= urlencode($inv['id']) ?>">View</a>
              <a class="btn danger" href="remove_invoice.php?id=<?= urlencode($inv['id']) ?>" onclick="return confirm('Delete this invoice?')">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
