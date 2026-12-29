# Bitirme Projesi: AWS Üzerinde Uçtan Uca Web Uygulaması Yayını

**Ad Soyad:** Onur Kangal  
**Tarih:** 29.12.2026

---

## 1. EC2, Laravel, Next.js ve RDS uygulaması

Bu bölümde <https://github.com/rifatkilic/laravel-nextjs-rds> deposundaki **Akçakent Haber** uygulamasını AWS üzerinde yayınladım. Uygulama bir haber sitesidir. "Kullanıcı Oluştur" formuna girilen bilgiler Laravel API'sine gider ve Amazon RDS'deki `students` tablosuna kaydedilir.

AWS konsolundaki adımları, sunucu kurulumunu ve tarayıcı testlerini kendim yaptım. Nginx yapılandırmasını, komutları ve rapor metnini hazırlarken yapay zekâ desteği aldım.

### 1.1 Mimari

```text
Tarayıcı ──► EC2 (Nginx, port 80)
               ├─ /api/... ve /up ──► Laravel (PHP-FPM) ──► Amazon RDS MySQL (3306)
               └─ diğer adresler ───► Next.js (127.0.0.1:3000)
```

| Bileşen | Kullanılan |
|---|---|
| Bölge | eu-north-1 (Stockholm) |
| Sunucu | EC2 `c7i-flex.large` (2 vCPU, 4 GB RAM), 16 GiB gp3 disk |
| İşletim sistemi | Ubuntu 26.04 LTS |
| Veritabanı | RDS MySQL 8.4.13, `db.t4g.micro`, 20 GiB |
| Backend | Laravel 13, PHP 8.5.4 |
| Frontend | Next.js 16.5.3, Node.js 22.24.0 |
| Web sunucusu | Nginx 1.28.3 |

**Depodaki rehberden farkım:** Rehber iki alan adı kullanıyor: site için `akcakent.com`, API için `api.akcakent.com`. Ben alan adı yerine EC2'nin genel IP adresini kullandım. Elimde tek adres olduğu için Nginx istekleri alan adına göre değil, adresin yoluna göre ayırıyor. Site ve API aynı adresten sunulduğundan tarayıcının farklı kaynaklar arası (CORS) kısıtlaması da devreye girmiyor.

### 1.2 EC2 sunucusunun oluşturulması

Next.js'in derlenmesi bellek isteyen bir iş olduğu için 1 GB RAM'li `t3.micro` yerine 4 GB RAM'li `c7i-flex.large` tipini seçtim.

Security group'ta yalnızca iki kapı açtım:

| Port | Kaynak | Neden |
|---|---|---|
| 22 (SSH) | Yalnızca kendi IP adresim | Sunucuya benden başkası bağlanmayı deneyemesin |
| 80 (HTTP) | `0.0.0.0/0` | Siteyi herkes açabilsin |

3000 (Next.js) ve 3306 (MySQL) portlarını internete açmadım.

![EC2 oluşturma ekranı: SSH yalnızca kendi IP adresime (maskeli), HTTP herkese açık](images/01-ec2-guvenlik-kurallari.png)

![bitirme-web sunucusu "Running" durumunda](images/02-ec2-calisiyor.png)

![Sunucuya SSH anahtarıyla bağlantı: Ubuntu 26.04.1 LTS](images/03-ssh-baglanti.png)

### 1.3 Amazon RDS veritabanının oluşturulması

RDS, veritabanı sunucusunun kurulumunu, yedeklemesini ve güncellemesini AWS'nin üstlendiği yönetilen bir servistir. Veritabanını web sunucusundan ayırmak, sunucu silinse bile verinin korunmasını sağlar.

![RDS'de MySQL motorunun ve ücretsiz plana uygun yapılandırmanın seçilmesi](images/04-rds-motor-secimi.png)

Oluştururken **Connect to an EC2 compute resource** seçeneğiyle `bitirme-web` sunucusunu seçtim. AWS bunun üzerine iki security group oluşturdu: sunucuya `ec2-rds-1`, veritabanına `rds-ec2-1`.

![Veritabanının bitirme-web sunucusuna bağlanması](images/05-rds-ec2-baglantisi.png)

![Ayar özeti: şifreleme açık, dışarıya kapalı, MySQL 8.4.13 (database-1 adını oluşturmadan önce bitirme-db yaptım)](images/06-rds-varsayilan-ayarlar.png)

![bitirme-db veritabanı "Available" durumunda](images/07-rds-available.png)

Aşağıdaki kurala göre veritabanına yalnızca `ec2-rds-1` grubundaki sunucu ulaşabilir. Kaynak olarak IP adresi yerine security group kullanıldığı için sunucunun IP'si değişse de kural geçerli kalır.

![RDS güvenlik kuralı: gelen bağlantı yalnızca EC2'nin security group'undan kabul ediliyor](images/08-rds-guvenlik.png)

### 1.4 Sunucu paketleri ve projenin GitHub'dan indirilmesi

Önce sistemi güncelledim, ardından Nginx, PHP 8.5, MySQL istemcisi, Composer ve Node.js 22'yi kurdum.

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx git unzip curl mysql-client php-fpm php-cli php-common \
  php-mysql php-curl php-mbstring php-xml php-bcmath php-zip php-intl
```

![Sistem güncellemesi: bütün paketler güncel](images/09-apt-update.png)

![Kurulan sürümler; Nginx ve PHP-FPM servisleri "active"](images/10-surumler-servisler.png)

```bash
sudo mkdir -p /var/www/akcakent
sudo chown ubuntu:www-data /var/www/akcakent
git clone https://github.com/rifatkilic/laravel-nextjs-rds.git /var/www/akcakent
```

![Proje GitHub'dan indirildi: backend ve frontend klasörleri](images/11-git-clone.png)

### 1.5 Laravel backend kurulumu ve RDS bağlantısı

Sunucudan RDS'ye bağlanıp uygulamanın kullanacağı `akcakent` veritabanını oluşturdum:

```sql
CREATE DATABASE IF NOT EXISTS akcakent CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

![EC2'den RDS'ye bağlantı: akcakent veritabanı listede](images/14-veritabani.png)

Composer ile paketleri kurdum, `.env` dosyasını düzenledim ve uygulama anahtarını ürettim:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
cp .env.example .env
nano .env
php artisan key:generate --force
```

![Backend ayarları: veritabanı adresi, kullanıcı adı ve parola maskeli](images/16-backend-ayarlari.png)

`APP_DEBUG=false` ayarı önemlidir: açık kalırsa hata sayfaları, uygulamanın iç ayrıntılarını ziyaretçilere gösterebilir.

`php artisan migrate --force` komutu tabloları RDS üzerinde oluşturdu. Bu adımın başarılı olması, backend ile veritabanı arasındaki bağlantının çalıştığını gösterir.

![Migration çıktısı: students dahil bütün tablolar oluşturuldu](images/15-migration.png)

### 1.6 Next.js frontend kurulumu

```bash
cd /var/www/akcakent/frontend
echo 'NEXT_PUBLIC_API_URL=/api/v1' > .env.production
npm ci
npm run build
```

`NEXT_PUBLIC_API_URL` değeri derleme sırasında koda gömüldüğü için dosyayı `npm run build` komutundan önce oluşturdum. Site ve API aynı adreste olduğundan `/api/v1` yazmak yeterli oldu.

![Next.js derlemesi başarıyla tamamlandı](images/12-nextjs-build.png)

Next.js'i bir systemd servisi olarak tanımladım. Böylece terminal kapansa da çalışmaya devam eder, çökerse veya sunucu yeniden başlarsa kendiliğinden ayağa kalkar. Servis yalnızca `127.0.0.1` adresini dinler, yani dışarıdan doğrudan erişilemez.

![Next.js servisi "active (running)" ve 200 OK yanıtı veriyor](images/13-nextjs-servis.png)

### 1.7 Nginx yapılandırması

Nginx, `/api/` ile başlayan istekleri ve `/up` sağlık kontrolünü Laravel'e, diğer bütün istekleri Next.js'e yönlendirir.

![Nginx yapılandırması ve söz dizimi kontrolü](images/17-nginx-ayari.png)

![Son kontrol: ana sayfa (Next.js) ve /up (Laravel) 200 OK döndürüyor](images/18-nginx-kontrol.png)

### 1.8 Tarayıcıdan ve veritabanından doğrulama

Siteyi EC2'nin genel IP adresiyle açtım. Bağlantı HTTP üzerinden, yani şifresiz olduğu için formu gerçek kişisel bilgilerle değil, örnek verilerle doldurdum. Gerçek kullanıcıları olan bir sitede alan adı ve HTTPS sertifikası gerekir.

![Uygulamanın ana sayfası, EC2 genel IP adresi üzerinden](images/19-ana-sayfa.png)

![Kayıt formu örnek verilerle dolduruldu](images/20-kayit-formu.png)

![Kayıt başarıyla tamamlandı](images/21-kayit-basarili.png)

Son olarak kaydı doğrudan RDS'de sorguladım. Formdan gönderilen bilgiler `students` tablosunda duruyor. Saat UTC olarak kaydedildiği için Türkiye saatinden 3 saat geride görünüyor.

![RDS'deki students tablosu: formdan gönderilen kayıt](images/22-rds-kayit.png)

---

## 2. AWS Load Balancer

### Ne işe yarar?

Load Balancer (yük dengeleyici), siteye gelen istekleri karşılayıp arkasındaki sunuculara dağıtan servistir. Ziyaretçi tek bir adres bilir, arkada kaç sunucu çalıştığını görmez.

Ben bunu **tren istasyonunda yolcuları yoğunluğa göre vagonlara dağıtan bir görevliye** benzetiyorum. Görevli olmasa herkes en yakın vagona doluşur; o vagon tıkanırken diğerleri boş gider.

### Trafiği nasıl dağıtır?

- **Sırayla (round robin):** Varsayılan yöntemdir. İlk istek birinci sunucuya, ikinci istek ikinci sunucuya gider.
- **En az meşgul olana (least outstanding requests):** İstek, o anda en az bekleyen işi olan sunucuya gider. Tren görevlisinin en boş vagonu göstermesi gibi.
- **İçeriğe göre:** Application Load Balancer, isteğin yoluna veya alan adına bakarak da yönlendirme yapabilir. Bu projede Nginx'in `/api/` isteklerini Laravel'e göndermesi, aynı fikrin tek sunucu içindeki küçük bir örneğidir.

### Erişilebilirliğe katkısı nedir?

Bu projede tek web sunucusu var. `bitirme-web` çökerse site tamamen kapanır. Yük dengeleyicinin arkasında birden fazla sunucu olsaydı, biri çöktüğünde ziyaretçiler diğerine yönlendirilir, site çalışmaya devam ederdi. Ziyaretçi büyük olasılıkla bir şey fark etmezdi.

Bunu **sağlık kontrolü (health check)** mümkün kılar. Yük dengeleyici her sunucuya düzenli aralıklarla istek gönderir ve cevap vermeyene trafik göndermeyi bırakır; görevlinin arızalı vagona yolcu almaması gibi. Bu uygulamadaki `/up` adresi böyle bir kontrol için uygundur.

Geçiş anlık değildir. Application Load Balancer'ın varsayılan ayarlarında kontrol 30 saniyede bir yapılır ve sunucu, art arda 2 başarısız kontrolden sonra devre dışı sayılır. Bu kısa sürede bazı istekler hata alabilir.

Sunucular farklı **Availability Zone**'lara, yani aynı bölgedeki birbirinden ayrı veri merkezlerine yerleştirilirse, bir veri merkezinde sorun çıktığında da site ayakta kalır. Veritabanı tek kaldığı sürece ise zayıf halka orası olur; bunun için RDS'nin Multi-AZ seçeneği kullanılabilir.

---

## 3. AWS Auto Scaling

### Ne işe yarar?

Auto Scaling, sunucu sayısını ihtiyaca göre otomatik olarak artırıp azaltan servistir. Tren örneğiyle devam edersem: **yolcu artınca trene vagon eklemek, azalınca çıkarmak** gibidir. Load Balancer yolcuyu vagonlara dağıtır, Auto Scaling kaç vagon olacağına karar verir.

Bir Auto Scaling grubunda üç sayı belirlenir:

| Ayar | Anlamı | Örnek |
|---|---|---|
| Minimum | Hiçbir zaman altına inilmeyecek sunucu sayısı | 2 |
| Desired | O anda çalışması istenen sunucu sayısı | 2 |
| Maximum | Maliyeti sınırlamak için üst sınır | 6 |

### Kapasiteyi ne zaman artırır?

Akçakent Haber bir haber sitesi olduğu için trafiği, çok kişiyi ilgilendiren bir duyuru veya **kritik bir son dakika haberi** yayınlandığında birden artar. "Ortalama işlemci kullanımı %50 civarında kalsın" gibi bir kural tanımlanırsa, kullanım bu değerin üzerine çıktığında yeni sunucular açılır ve yük dengeleyicinin arkasına eklenir.

Burs başvurusunun son günü gibi önceden bilinen yoğunluklar için zamana bağlı artış da planlanabilir. Bir sunucu bozulduğunda ise Auto Scaling onu kapatıp yerine yenisini açar.

### Kapasiteyi ne zaman azaltır?

Haberin etkisi geçip trafik düştüğünde işlemci kullanımı hedefin altına iner. Auto Scaling fazla sunucuları kapatır, ama minimum sayının altına inmez. Böylece boş duran sunuculara para ödenmez.

### Neden sabit sayıda sunucu kullanmıyoruz?

- **Hep çok sunucu:** Güvenlidir, ama trafik düşükken boşuna ödeme yapılır.
- **Hep tek sunucu:** Ucuzdur, ama ani yoğunlukta site yavaşlar veya çöker.

Bence doğru yaklaşım, **beklenen trafiğin biraz üzerinde bir kapasiteyi hazır tutmak**, bu sınır aşılmaya başlayınca Auto Scaling'i devreye sokmaktır. Pay bırakmak gerekir, çünkü yeni sunucunun açılıp hazır hale gelmesi zaman alır.

Auto Scaling için ayrı bir ücret alınmaz, yalnızca çalışan kaynaklar ücretlendirilir.

---

## Kapanış: Kaynak durumu

Kanıtları topladıktan sonra bu proje için açtığım AWS kaynaklarını sildim:

| Kaynak | Durum |
|---|---|
| EC2 sunucusu `bitirme-web` ve diski | Silindi |
| RDS veritabanı `bitirme-db` ve otomatik yedekleri | Silindi, son yedek (final snapshot) alınmadı |
| Security group'lar: `bitirme-web-sg`, `ec2-rds-1`, `rds-ec2-1` | Silindi |
| Key pair, DB subnet group ve `RDSOSMetrics` log grubu | Silindi |

Geriye yalnızca VPC'nin `default` security group'u ve RDS'nin oluşturduğu `rds-monitoring-role` IAM rolü kaldı. İkisi de ücretsizdir. Sunucu silindiği için ekran görüntülerindeki IP adresi artık bu siteye ait değildir.

![EC2 sunucusu "Terminated" durumunda](images/23-ec2-terminated.png)

![RDS'de veritabanı kalmadı](images/24-rds-silindi.png)

![Projenin security group'ları silindi, yalnızca "default" kaldı](images/25-security-groups.png)

### Kaynaklar

- Proje deposu: <https://github.com/rifatkilic/laravel-nextjs-rds>
- EC2 ile RDS'yi otomatik bağlama: <https://docs.aws.amazon.com/AmazonRDS/latest/UserGuide/ec2-rds-connect.html>
- RDS Multi-AZ: <https://docs.aws.amazon.com/AmazonRDS/latest/UserGuide/Concepts.MultiAZ.html>
- Elastic Load Balancing nasıl çalışır: <https://docs.aws.amazon.com/elasticloadbalancing/latest/userguide/how-elastic-load-balancing-works.html>
- Application Load Balancer sağlık kontrolleri: <https://docs.aws.amazon.com/elasticloadbalancing/latest/application/target-group-health-checks.html>
- Amazon EC2 Auto Scaling: <https://docs.aws.amazon.com/autoscaling/ec2/userguide/what-is-amazon-ec2-auto-scaling.html>
- Hedef takipli ölçekleme: <https://docs.aws.amazon.com/autoscaling/ec2/userguide/as-scaling-target-tracking.html>
- Zamanlanmış ölçekleme: <https://docs.aws.amazon.com/autoscaling/ec2/userguide/ec2-auto-scaling-scheduled-scaling.html>

---

## 4. Öğrenci bilgileri

**Ad:** Onur  
**Soyad:** Kangal  
**E-posta:** onurkangal@gmail.com
