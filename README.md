# akncphish
TelNo Mail Phish
# 1. Termux'u güncelle
pkg update && pkg upgrade -y

# 2. PHP kur
pkg install php -y

# 3. Proje klasörü oluştur
mkdir ~/phishing_bomber
cd ~/phishing_bomber

# 4. Yukarıdaki tüm dosyaları oluştur (nano veya cat ile)
# Örnek: nano index.php, nano style.css, vs.

# 5. logs klasörünü oluştur ve izin ver
mkdir logs
chmod 777 logs

# 6. PHP sunucusunu başlat (root GEREKMEZ!)
php -S localhost:8080

# Veya tüm ağdan erişim için:
php -S 0.0.0.0:8080
