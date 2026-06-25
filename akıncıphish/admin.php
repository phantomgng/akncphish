<?php
include 'config.php';
$pass = $_GET['pass'] ?? '';
if ($pass !== ADMIN_PASS) {
    ?>
    <!DOCTYPE html>
    <html>
    <head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin</title><link rel="stylesheet" href="style.css"></head>
    <body style="display:flex;justify-content:center;align-items:center;min-height:100vh;background:#0b0e14;padding:16px;">
        <div style="background:#121820;padding:30px 20px;border-radius:16px;border:1px solid #1e2a36;text-align:center;max-width:350px;width:100%;">
            <h2 style="color:#00ffc8;font-size:1.5rem;">🔐 Admin Girişi</h2>
            <form method="GET" action="">
                <input type="password" name="pass" placeholder="Şifre" style="padding:14px 16px;width:100%;background:#0f1a24;border:1px solid #2a3a4a;border-radius:8px;color:#fff;margin:15px 0;font-size:1rem;">
                <button type="submit" class="btn-primary">Giriş</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$logs = [];
if (file_exists('logs.json')) {
    $content = file_get_contents('logs.json');
    if (!empty($content)) $logs = json_decode($content, true) ?? [];
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel – Bomber Logs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width:800px;">
        <div class="header" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;">
            <h1 style="font-size:1.6rem;">📊 Admin – Loglar</h1>
            <form method="POST" action="clear_logs.php" style="display:inline;">
                <button type="submit" class="btn-primary" style="width:auto;padding:8px 18px;font-size:0.8rem;" onclick="return confirm('Tüm loglar silinsin mi?')">🗑️ Tümünü Sil</button>
            </form>
        </div>
        <div class="admin-container">
            <table>
                <thead><tr><th>#</th><th>Tarih</th><th>Tür</th><th>Hedef</th><th>Miktar</th><th>IP</th></tr></thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                    <tr><td colspan="6" style="text-align:center;color:#8899aa;">Henüz kayıt yok.</td></tr>
                    <?php else: ?>
                    <?php foreach (array_slice($logs, 0, 50) as $i => $log): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= htmlspecialchars($log['time'] ?? '') ?></td>
                        <td><span class="badge"><?= strtoupper($log['type'] ?? '') ?></span></td>
                        <td><?= htmlspecialchars($log['target'] ?? '') ?></td>
                        <td><?= htmlspecialchars($log['count'] ?? '') ?></td>
                        <td><?= htmlspecialchars($log['ip'] ?? '') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <p style="color:#8899aa;margin-top:12px;">Toplam <?= count($logs) ?> kayıt.</p>
        </div>
        <a href="index.php" class="btn-back">← Ana Sayfaya Dön</a>
    </div>
</body>
</html>
