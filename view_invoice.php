<?php
// view_invoice.php - render a saved invoice
$file = __DIR__ . '/data/invoices.json';
$id = $_GET['id'] ?? '';
$invoice = null;
if(file_exists($file)){
  $list = json_decode(file_get_contents($file), true) ?: [];
  foreach($list as $inv){ if($inv['id'] === $id){ $invoice = $inv; break; } }
}
if(!$invoice){ http_response_code(404); echo "Invoice not found"; exit; }
function fmt($n, $cur){ return $cur . ' ' . number_format((float)$n,2); }
$sub=0; foreach($invoice['items'] as $it){ $sub += floatval($it['qty'])*floatval($it['price']); }
$tax = $sub * (floatval($invoice['tax_percent'])/100.0);
$disc = ($invoice['discount_type']==='percent') ? $sub*(floatval($invoice['discount_value'])/100.0) : floatval($invoice['discount_value']);
$total = max(0, $sub + $tax - $disc);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invoice <?= htmlspecialchars($invoice['invoice_number'] ?: $invoice['id']) ?></title>
  <link rel="stylesheet" href="assets/style.css">
  <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
</head>
<body>
  <div class="invoice-header">
  <h2 class="company-name">TL Foundation</h2>
</div>

  <div class="container">
    <div class="header">
      <h1>Invoice Preview</h1>
      <div class="actions">
        <a href="history.php" class="btn">⬅ Back</a>
        <button class="btn accent" id="pdf">⬇ Download PDF</button>
        <a class="btn" href="email_invoice.php?id=<?= urlencode($invoice['id']) ?>">✉ Email</a>
        <button class="btn" onclick="window.print()">🖨 Print</button>
      </div>
    </div>

    <div id="pdfArea" class="invoice-preview">
      <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px">
        <div>
          <div style="font-size:18px; font-weight:700"><?= htmlspecialchars($invoice['from_name']) ?></div>
          <div class="tag"><?= htmlspecialchars($invoice['from_address']) ?></div>
          <div class="tag"><?= htmlspecialchars($invoice['from_phone']) ?></div>
          <div class="tag"><?= htmlspecialchars($invoice['from_email']) ?></div>
        </div>
        <div style="text-align:right">
          <div style="font-size:28px; font-weight:800; color:#111">INVOICE</div>
          <div class="tag"># <?= htmlspecialchars($invoice['invoice_number'] ?: $invoice['id']) ?></div>
          <div class="tag">Date: <?= htmlspecialchars($invoice['invoice_date']) ?></div>
          <div class="tag">Due: <?= htmlspecialchars($invoice['due_date']) ?></div>
        </div>
      </div>
      <hr>
      <div style="margin:10px 0 14px">
        <div style="font-size:14px; font-weight:700">Bill To</div>
        <div><?= htmlspecialchars($invoice['to_name']) ?></div>
        <div class="tag"><?= htmlspecialchars($invoice['to_address']) ?></div>
        <div class="tag"><?= htmlspecialchars($invoice['to_phone']) ?></div>
        <div class="tag"><?= htmlspecialchars($invoice['to_email']) ?></div>
      </div>
      <table style="width:100%; border-collapse:collapse">
        <thead>
          <tr style="background:#f3f4f6">
            <th style="text-align:left; padding:8px">Description</th>
            <th style="text-align:right; padding:8px">Qty</th>
            <th style="text-align:right; padding:8px">Price</th>
            <th style="text-align:right; padding:8px">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($invoice['items'] as $it): 
            $line = floatval($it['qty']) * floatval($it['price']); ?>
            <tr>
              <td style="padding:8px; border-bottom:1px solid #eee"><?= htmlspecialchars($it['description']) ?></td>
              <td style="padding:8px; text-align:right; border-bottom:1px solid #eee"><?= htmlspecialchars($it['qty']) ?></td>
              <td style="padding:8px; text-align:right; border-bottom:1px solid #eee"><?= fmt($it['price'], $invoice['currency']) ?></td>
              <td style="padding:8px; text-align:right; border-bottom:1px solid #eee"><?= fmt($line, $invoice['currency']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div style="display:flex; justify-content:flex-end; margin-top:10px">
        <table>
          <tr><td style="padding:4px 12px">Subtotal</td><td style="padding:4px 12px; text-align:right"><?= fmt($sub, $invoice['currency']) ?></td></tr>
          <tr><td style="padding:4px 12px">Tax (<?= htmlspecialchars($invoice['tax_percent']) ?>%)</td><td style="padding:4px 12px; text-align:right"><?= fmt($tax, $invoice['currency']) ?></td></tr>
          <tr><td style="padding:4px 12px">Discount (<?= htmlspecialchars($invoice['discount_type']) ?>)</td><td style="padding:4px 12px; text-align:right">- <?= fmt($disc, $invoice['currency']) ?></td></tr>
          <tr><td style="padding:8px 12px; font-weight:700">TOTAL</td><td style="padding:8px 12px; text-align:right; font-weight:800"><?= fmt($total, $invoice['currency']) ?></td></tr>
        </table>
      </div>
      <div style="margin-top:16px; font-size:12px; color:#334155">
        <?= nl2br($invoice['notes']) ?>
      </div>
    </div>
  </div>
  <script>
    document.getElementById('pdf').addEventListener('click', async ()=>{
      const prev = document.getElementById('pdfArea');
      const { jsPDF } = window.jspdf;
      const canvas = await html2canvas(prev, {scale:2, useCORS:true});
      const img = canvas.toDataURL('image/png');
      const pdf = new jsPDF('p','pt','a4');
      const pageW = pdf.internal.pageSize.getWidth();
      const pageH = pdf.internal.pageSize.getHeight();
      const ratio = Math.min(pageW / canvas.width, pageH / canvas.height);
      const w = canvas.width * ratio;
      const h = canvas.height * ratio;
      const x = (pageW - w)/2;
      const y = 24;
      pdf.addImage(img, 'PNG', x, y, w, h, '', 'FAST');
      const file = 'Invoice_<?= htmlspecialchars($invoice['invoice_number'] ?: $invoice['id']) ?>.pdf';
      pdf.save(file);
    });
  </script>
</body>
</html>
