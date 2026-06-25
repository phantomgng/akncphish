<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Mail Bomber</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✉️ Mail Bomber</h1>
            <p>Hedef maile sınırsız e-posta gönder</p>
        </div>
        <div class="form-container">
            <div class="info-box">
                ⚠️ Önce <strong>kendi e-posta adresinize 3-5 mail gönderin</strong>, gelirse saldırı yapacağınız adrese gönderilsin.
            </div>
            <form action="submit.php" method="POST" data-ajax>
                <input type="hidden" name="type" value="mail">
                <label for="target">📧 Hedef E-posta Adresi</label>
                <input type="email" id="target" name="target" placeholder="ornek@mail.com" required>
                <label for="count">🔢 Gönderilecek Mail Sayısı</label>
                <input type="number" id="count" name="count" min="1" max="9999" value="50" required>
                <button type="submit" class="btn-primary">🚀 Mail Gönder</button>
            </form>
            <div id="resultMsg" class="success-msg"></div>
            <a href="index.php" class="btn-back">← Ana Sayfaya Dön</a>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
