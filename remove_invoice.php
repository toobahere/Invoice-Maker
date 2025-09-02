<?php
$file = __DIR__ . '/data/invoices.json';
$id = $_GET['id'] ?? '';
if(!$id){ header('Location: history.php'); exit; }
if(file_exists($file)){
  $list = json_decode(file_get_contents($file), true) ?: [];
  $list = array_values(array_filter($list, fn($inv)=> $inv['id'] !== $id));
  file_put_contents($file, json_encode($list, JSON_PRETTY_PRINT));
}
header('Location: history.php');
exit;
