KAFE YÖNETİM SİSTEMİ - KURULUM

1. ZIP dosyasını çıkarın.
2. İçindeki KAFE_YONETIM klasörünü C:\xampp\htdocs\ içine kopyalayın.
3. XAMPP Control Panel'de Apache ve MySQL için Start'a basın.
4. Tarayıcıda http://localhost/phpmyadmin adresini açın.
5. Import sekmesinden bu klasördeki database.sql dosyasını içe aktarın.
6. Siteyi açın: http://localhost/KAFE_YONETIM/

İlk yönetici:
Kullanıcı adı: admin
Şifre: Admin123!

Admin girişinden Personeller sayfasından garson ve kasiyer hesabı oluşturabilirsiniz.

Not: Bu, okul projesi için ilk entegre çalışan temel sürümdür. Canlı internete açmadan önce CSRF koruması,
şifre değiştirme, işlem geçmişi, sipariş düzenleme/iptal, stok ve yedekleme gibi güvenlik/işletme özellikleri
eklenmeli ve test edilmelidir. Gerçek işletme kullanımına hazır olduğu iddia edilmez.
