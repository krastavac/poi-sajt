<?php
// Prima prijave sa sajta, šalje ih mejlom i upisuje u prijave.csv.
$TO = 'netamobg@gmail.com';       // adresa na koju stižu prijave
$FROM = 'noreply@in.co.rs';       // pošiljalac sa domena koji ima SPF zapis za ovaj server (inače Gmail odbija poruku)

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($_POST['sajt'])) {
  http_response_code(400);
  exit(json_encode(['ok' => false]));
}

$forms = [
  'donacija' => ['Donacija instrumenta', ['instrument', 'stanje', 'opis', 'grad', 'predaja', 'ime', 'kontakt']],
  'zahtev'   => ['Zahtev za instrument', ['tip', 'naziv', 'mesto', 'instrument', 'deca', 'nastavnik', 'ime', 'kontakt']],
];
$form = $_POST['forma'] ?? '';
if (!isset($forms[$form])) {
  http_response_code(400);
  exit(json_encode(['ok' => false]));
}
[$subject, $fields] = $forms[$form];

$row = [date('c'), $form];
$body = '';
foreach ($fields as $f) {
  $v = trim(str_replace(["\r", "\n"], ' ', (string)($_POST[$f] ?? '')));
  $v = mb_substr($v, 0, 1000);
  $row[] = $v;
  $body .= ucfirst($f) . ': ' . $v . "\n";
}
if (($_POST['ime'] ?? '') === '' || ($_POST['kontakt'] ?? '') === '') {
  http_response_code(422);
  exit(json_encode(['ok' => false]));
}

$fh = fopen(__DIR__ . '/prijave.csv', 'a');
if ($fh) { fputcsv($fh, $row); fclose($fh); }

$headers = "Content-Type: text/plain; charset=utf-8\r\nFrom: POI sajt <{$FROM}>";
$kontakt = trim((string)($_POST['kontakt'] ?? ''));
if (filter_var($kontakt, FILTER_VALIDATE_EMAIL)) { $headers .= "\r\nReply-To: {$kontakt}"; }
$sent = mail($TO, '=?UTF-8?B?' . base64_encode("POI: $subject") . '?=', $body, $headers, '-f' . $FROM);

echo json_encode(['ok' => (bool)$sent || (bool)$fh]);
