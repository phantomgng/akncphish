<?php
header('Content-Type: application/json');

$logFile = 'logs.json';
$maxLogs = 500;

$type = $_POST['type'] ?? '';
$target = trim($_POST['target'] ?? '');
$count = intval($_POST['count'] ?? 0);
$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$time = date('Y-m-d H:i:s');

if (empty($target) || $count < 1) {
    echo json_encode(['status' => 'error', 'message' => 'Geçersiz bilgiler!']);
    exit;
}

if (!in_array($type, ['sms', 'mail'])) {
    echo json_encode(['status' => 'error', 'message' => 'Geçersiz işlem!']);
    exit;
}

$entry = [
    'time' => $time,
    'type' => $type,
    'target' => $target,
    'count' => $count,
    'ip' => $ip,
    'user_agent' => $user_agent
];

$logs = [];
if (file_exists($logFile)) {
    $content = file_get_contents($logFile);
    if (!empty($content)) $logs = json_decode($content, true) ?? [];
}
array_unshift($logs, $entry);
if (count($logs) > $maxLogs) $logs = array_slice($logs, 0, $maxLogs);
file_put_contents($logFile, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode([
    'status' => 'success',
    'message' => $type === 'sms' ? 'SMS gönderimi başlatıldı (simülasyon).' : 'Mail gönderimi başlatıldı (simülasyon).'
]);
?>
