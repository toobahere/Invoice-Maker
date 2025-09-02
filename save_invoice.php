<?php
// save_invoice.php - save invoice to data/invoices.json
$dataDir = __DIR__ . '/data';
$file = $dataDir . '/invoices.json';
if(!is_dir($dataDir)) mkdir($dataDir, 0777, true);

function clean($s){ return htmlspecialchars(trim($s ?? ''), ENT_QUOTES, 'UTF-8'); }

$payload = [
  'id' => uniqid('inv_', true),
  'created_at' => date('c'),
  'from_name' => clean($_POST['from_name'] ?? ''),
  'from_email' => clean($_POST['from_email'] ?? ''),
  'from_phone' => clean($_POST['from_phone'] ?? ''),
  'from_address' => clean($_POST['from_address'] ?? ''),
  'to_name' => clean($_POST['to_name'] ?? ''),
  'to_email' => clean($_POST['to_email'] ?? ''),
  'to_phone' => clean($_POST['to_phone'] ?? ''),
  'to_address' => clean($_POST['to_address'] ?? ''),
  'invoice_number' => clean($_POST['invoice_number'] ?? ''),
  'invoice_date' => clean($_POST['invoice_date'] ?? ''),
  'due_date' => clean($_POST['due_date'] ?? ''),
  'currency' => clean($_POST['currency'] ?? 'USD'),
  'tax_percent' => floatval($_POST['tax_percent'] ?? 0),
  'discount_type' => clean($_POST['discount_type'] ?? 'flat'),
  'discount_value' => floatval($_POST['discount_value'] ?? 0),
  'notes' => clean($_POST['notes'] ?? ''),
  'items' => json_decode($_POST['items_json'] ?? '[]', true)
];

$invoices = [];
if(file_exists($file)){
  $raw = file_get_contents($file);
  $invoices = json_decode($raw, true) ?: [];
}
$invoices[] = $payload;
file_put_contents($file, json_encode($invoices, JSON_PRETTY_PRINT));

header('Location: view_invoice.php?id=' . urlencode($payload['id']));
exit;
