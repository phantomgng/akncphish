<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>SMS Bomber</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📱 SMS Bomber</h1>
            <p>Hedef numaraya sınırsız SMS gönder</p>
        </div>
        <div class="form-container">
            <div class="info-box">
                ⚠️ Önce <strong>kendi numaranıza 3-5 SMS gönderin</strong>, gelirse saldırı yapacağınız numaraya gönderilsin.
            </div>
            <form action="submit.php" method="POST" data-ajax>
                <input type="hidden" name="type" value="sms">
                <label for="target">📞 Hedef Telefon Numarası</label>
                <input type="text" id="target" name="target" placeholder="+905551234567" required>
                <label for="count">🔢 Gönderilecek SMS Sayısı</label>
                <input type="number" id="count" name="count" min="1" max="9999" value="100" required>
                <button type="submit" class="btn-primary">🚀 SMS Gönder</button>
            </form>
            <div id="resultMsg" class="success-msg"></div>
            <a href="index.php" class="btn-back">← Ana Sayfaya Dön</a>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
