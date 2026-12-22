# Ödev 03

**Ad Soyad:** Onur Kangal  
**Tarih:** 22.12.2026

| | Adres |
|---|---|
| Laravel sürümü (GCP Compute Engine) | <http://136.112.92.105> |
| Workers sürümü (Cloudflare) | <https://bulut-sozlugu.onurkangal.workers.dev> |
| Kaynak kod | <https://github.com/o-kangal/CloudBootcampWorkplace/tree/main/odev-03> |

---

## 1. Laravel Projesi: Bulut Sözlüğü

**Bulut Sözlüğü**, AWS, Azure ve Google Cloud'daki eşdeğer servisleri yan yana gösteren küçük bir web uygulamasıdır. Örneğin "EC2" arandığında Azure'daki karşılığının Virtual Machines, Google Cloud'daki karşılığının Compute Engine olduğu görülür. Konuyu, atölyede üç sağlayıcıyla da çalıştığımız için seçtim. Sözlükte 18 madde var.

Kod, metinler ve iki sürümü karşılaştıran otomatik kontroller yapay zekâ desteğiyle hazırlandı; sunucu kurulumunu, yayınlamayı ve tarayıcı testlerini kendim yaptım.

### 1.1 Sayfalar ve API uç noktaları

| Adres | Görevi |
|---|---|
| `/` | Ana sayfa: bütün maddeler ve canlı arama |
| `/sozluk/{slug}` | Ek sayfa: bir maddenin ayrıntısı ve sağlayıcılar arasındaki fark |
| `/api/services?q=ec2` | Arama sonucunu JSON olarak döndürür |
| `/api/services/{slug}` | Tek bir maddeyi JSON olarak döndürür |

### 1.2 Yapı

Bir istek geldiğinde uygulama şu sırayla çalışır:

1. **Rota** (`routes/web.php`, `routes/api.php`) adresi ilgili controller'a bağlar.
2. **Controller** veriyi `ServiceDictionary` sınıfından ister.
3. **`ServiceDictionary`** maddeleri `resources/data/services.json` dosyasından okur ve aramayı yapar.
4. Sayfa istendiyse **Blade şablonu** HTML üretir, API istendiyse sonuç JSON olarak döner.

İçerik küçük ve sabit olduğu için veritabanı kullanmadım. Bu tercih, uygulamayı 3. bölümde Workers'a taşımayı da kolaylaştırdı.

Arama Türkçe karakterlere duyarlı değildir: "yuk", "yük" ve "YÜK" aynı sonucu verir. Kelime başından eşleştiği için "yuk" araması, içinde "büyük" geçen maddeleri getirmez.

| Bileşen | Sürüm |
|---|---|
| Laravel | 13.48.0 |
| PHP (yerel / sunucu) | 8.5.14 / 8.4.29 |
| Composer (yerel / sunucu) | 2.11.4 / 2.8.8 |

Yerelde ve sunucuda farklı PHP sürümleri olduğu için `composer.json` içinde hedef sürümü 8.4 olarak belirttim. Böylece Composer, sunucuda çalışmayacak bir paket sürümü seçmedi.

### 1.3 Yerel test

Otomatik testler sayfaları, API'yi, Türkçe karakterli aramaları ve olmayan bir maddede 404 dönmesini denetliyor. 12 testin tamamı geçti:

![php artisan test: 12 test, 35 doğrulama, hepsi başarılı](images/01-yerel-testler.png)

![php artisan serve ile yerel sunucu](images/02-artisan-serve.png)

![Yerelde ana sayfa: 18 madde](images/03-yerel-ana-sayfa.png)

![Yerelde arama: "blob" için Nesne depolama maddesi](images/04-yerel-arama.png)

![Ek sayfa: Sanal sunucu maddesi](images/06-yerel-madde.png)

![API uç noktası: /api/services?q=ec2](images/05-yerel-api.png)

### 1.4 Git deposu

Kaynak kodu GitHub'daki ders depomda, `odev-03/bulut-sozlugu` klasöründe tutuyorum. İki şey bilerek depoda yok:

- **`.env`**: uygulamanın gizli anahtarını (`APP_KEY`) içerir ve her ortamda ayrı oluşturulur.
- **`vendor/`**: paketlerin tam sürümleri `composer.lock` dosyasında yazılıdır, `composer install` aynı sürümleri yeniden indirir.

---

## 2. Google Cloud Platform Üzerinde Deploy

### 2.1 Sanal sunucunun oluşturulması

Google Cloud'da servisler projede kapalı başlar, bu yüzden önce Compute Engine API'sini etkinleştirdim. Sonra sunucuyu şu ayarlarla oluşturdum:

| Ayar | Seçim | Neden |
|---|---|---|
| Bölge | `us-central1` (Iowa) | Always Free kapsamındaki üç bölgeden biri, konsolda "Low CO₂" etiketli |
| Makine tipi | `e2-micro` (2 paylaşımlı vCPU, 1 GB bellek) | Always Free kapsamında, bu uygulama için yeterli |
| İşletim sistemi | Debian 13 | PHP 8.4 kendi deposunda var |
| Disk | 10 GB Standard persistent disk | Ücretsiz sınır 30 GB; varsayılan "Balanced" disk bu kapsamda değil |
| Güvenlik duvarı | Yalnızca HTTP (80) | Sunucuda sertifika olmadığı için 443 açılmadı |
| Yedekleme, Ops Agent | Kapalı | Kısa süreli bir sunucu, bellek de sınırlı |

Türkiye'ye daha yakın bir Avrupa bölgesi gecikmeyi azaltırdı, ancak ücretsiz kapsamda kalmayı tercih ettim. Konsoldaki aylık 6,11 USD tahmini liste fiyatıdır; ücretsiz kullanım düşülmemiştir. Bu tahminde görünmeyen bir kalem daha var: VM'in dış IPv4 adresi saatte 0,005 USD (günde yaklaşık 0,12 USD) tutar. Bu tutar deneme kredisinden karşılanır.

![VM ayarları: e2-micro, us-central1, Debian 13, yalnızca HTTP trafiğine izin](images/07-gcp-vm-ayarlari.png)

![VM çalışıyor: us-central1-f, dış IP 136.112.92.105](images/08-gcp-vm-calisiyor.png)

### 2.2 SSH bağlantısı

```bash
gcloud compute ssh bulut-sozlugu --project=bulut-atolyesi --zone=us-central1-f
```

`gcloud`, ilk bağlantıda bir SSH anahtar çifti oluşturdu ve açık anahtarı projeye kendisi ekledi. Ödev 01'deki AWS EC2 sunucusunda ise `.pem` dosyasını elle indirip kullanmıştım.

![gcloud ile ilk SSH bağlantısı](images/09-ssh-baglanti.png)

![Sunucu bilgisi: Debian 13, 964 MB bellek, 9,7 GB disk](images/10-sunucu-bilgisi.png)

### 2.3 PHP, Composer ve web sunucusu

```bash
sudo apt update
sudo apt install -y nginx php-fpm php-cli php-mbstring php-xml php-curl php-zip composer git unzip
```

| Bileşen | Görevi |
|---|---|
| **Nginx** | 80 portunu dinler; CSS ve JavaScript'i kendisi sunar, diğer istekleri PHP-FPM'e iletir |
| **PHP-FPM** | PHP kodunu hazır bekleyen süreçlerde çalıştırır |
| **Composer** | `composer.lock` içindeki paketleri kurar |

![Paket listesinin güncellenmesi](images/11-apt-update.png)

![Kurulan sürümler ve çalışan servisler](images/12-surumler-servisler.png)

### 2.4 Projenin aktarılması ve ortam ayarları

```bash
git clone --depth 1 https://github.com/o-kangal/CloudBootcampWorkplace.git ~/repo
sudo cp -r ~/repo/odev-03/bulut-sozlugu /var/www/
sudo chown -R $USER: /var/www/bulut-sozlugu
cd /var/www/bulut-sozlugu
composer install --no-dev --optimize-autoloader
```

`--no-dev` seçeneği test araçlarını sunucuya kurmaz.

![Projenin GitHub'dan sunucuya alınması](images/13-git-clone.png)

Ardından ortam ayarlarını yaptım:

- **`APP_ENV=production`, `APP_DEBUG=false`**: hata sayfaları ziyaretçiye kod veya ayar göstermez.
- **`php artisan key:generate`**: sunucuya özel gizli anahtarı üretir.
- **`php artisan optimize`**: ayarları, rotaları ve şablonları önbelleğe alır.
- **Dosya izinleri**: `storage` ve `bootstrap/cache` klasörlerini, PHP-FPM'in çalıştığı `www-data` kullanıcısına verdim. `.env` dosyasını diğer kullanıcılara kapattım (640).

![Ortam ayarları ve önbellekleme](images/14-ortam-ayarlari.png)

### 2.5 Belge kökünün `public` dizinine yönlendirilmesi

Nginx'in belge kökü, projenin kendisi değil **`/var/www/bulut-sozlugu/public`** dizinidir. Kök olarak proje klasörü verilseydi kaynak kod ve ayar dosyaları internetten indirilebilir hale gelebilirdi. `public` içinde yalnızca `index.php`, CSS, JavaScript ve ikon gibi dosyalar var.

`try_files` satırı, dosya olarak bulunmayan adresleri `index.php`'ye, yani Laravel'e iletir. `/sozluk/sanal-sunucu` gibi adresler bu sayede çalışır.

![Nginx ayarı ve başarılı sözdizimi testi](images/15-nginx-ayari.png)

### 2.6 Yayının doğrulanması

![GCP üzerinde ana sayfa: http://136.112.92.105](images/16-gcp-ana-sayfa.png)

![GCP üzerinde API yanıtı](images/18-gcp-api.png)

Dışarıdan yapılan kontroller:

| Kontrol                                         | Sonuç                               |
| ----------------------------------------------- | ----------------------------------- |
| Ana sayfa, madde sayfası, CSS                   | 200                                 |
| Olmayan madde (sayfa ve API)                    | 404, hata sayfasında kod görünmüyor |
| `public` dışındaki `composer.json` ve `vendor/` | 404                                 |
| `/.env`                                         | 403                                 |

![Gizli ayar dosyası dışarıya kapalı: 403 Forbidden](images/19-gizli-dosya-403.png)

**Güvenlik notu:** Google Cloud'un varsayılan ağında SSH (22) bütün internete açıktır ve site HTTP ile yayınlanmaktadır. Kısa ömürlü bir ödev sunucusu için bunu kabul ettim. Kalıcı bir sunucuda SSH'ı belirli IP adreslerine sınırlar, bir alan adı bağlayıp HTTPS sertifikası kurardım.

---

## 3. Cloudflare Workers Free Üzerinde Deploy

### 3.1 Ücretsiz planın koşulları

| Konu | Workers Free sınırı | Bu proje |
|---|---|---|
| Worker istekleri | Günde 100.000 | Yalnızca `/api/*` istekleri sayılır |
| Statik dosya istekleri | Ücretsiz ve sınırsız | HTML, CSS, JavaScript |
| CPU süresi | İstek başına 10 ms | Panelde ölçülen: 897 µs (yaklaşık 0,9 ms) |
| Bellek | 128 MB | 11 KB kod |
| Statik dosya | Sürüm başına 20.000 dosya, dosya başına 25 MiB | 22 dosya |
| Worker sayısı | Hesap başına 100 | 1 |

Günlük istek sınırı aşılırsa ek ücret çıkmaz: API istekleri 429 hatası alır, statik sayfalar açılmaya devam eder. Sınırlar her gün 00.00 UTC'de sıfırlanır.

### 3.2 Workers uyumlu sürüm

Workers, PHP çalıştırmaz. Bu yüzden görünümü ve arama işlevini koruyan ikinci bir sürüm hazırladım (`odev-03/bulut-sozlugu-workers`):

- Laravel'in ürettiği 19 sayfayı bir betikle **statik HTML** olarak dışa aktardım.
- API'yi **TypeScript** ile yeniden yazdım.
- `wrangler.jsonc` ayarıyla yalnızca `/api/*` isteklerini Worker koduna yönlendirdim. Diğer dosyaları Cloudflare doğrudan sunuyor.

Laravel testlerindeki arama senaryolarını TypeScript sürümüne de uyguladım. 11 testin tamamı geçti:

![Workers sürümünün testleri: 11 test başarılı](images/20-workers-testler.png)

![Workers sürümü yerelde: altbilgide "Cloudflare Workers / TypeScript"](images/21-workers-yerel-arama.png)

### 3.3 Yayınlama

```bash
pnpm exec wrangler login
pnpm run deploy
```

Wrangler kodu derledi, 22 statik dosyayı yükledi ve uygulamayı yayınladı. Sunucu, işletim sistemi veya web sunucusu ayarı gerekmedi.

![Wrangler ile yayınlama ve oluşan adres](images/22-workers-deploy.png)

### 3.4 Çalışan uygulama ve HTTPS

**Yayın bağlantısı:** <https://bulut-sozlugu.onurkangal.workers.dev>

![Yayındaki Workers sürümü](images/23-workers-canli-arama.png)

![Workers üzerindeki API yanıtı](images/24-workers-api.png)

HTTPS için ayrıca bir ayar yapmadım, sertifikayı Cloudflare sağladı. Tarayıcıda bağlantının **TLS 1.3** ile şifrelendiği ve sertifikanın **Google Trust Services** tarafından doğrulandığı görülüyor:

![Tarayıcıda sayfa bilgisi: TLS 1.3, Google Trust Services](images/25-workers-https.png)

`curl` ile düz `http://` adresine istek gönderildiğinde sunucu yönlendirme yapmadan yanıt veriyor. Tarayıcıda ise bu durum oluşmaz: `.dev` uzantısı tarayıcıların HSTS preload listesindedir, tarayıcı bu adresleri her zaman HTTPS ile açar.

### 3.5 Workers yönetim ekranı

![Cloudflare panelinde bulut-sozlugu Worker'ı: istekler, CPU süresi, hata sayısı ve yayın](images/26-workers-panel.png)

---

## 4. Karşılaştırma ve Değerlendirme

### 4.1 Aynı uygulama, iki ortam

Aynı aramayı ("aws IAM") iki ortamda da yaptım. Sayfa ve sonuç aynı, yalnızca sayfanın en altındaki "yanıtı veren" bilgisi farklı:

| Ortam | Adres | Altbilgide yazan |
|---|---|---|
| GCP Compute Engine | `http://136.112.92.105` | **yanıtı veren: Laravel / PHP** |
| Cloudflare Workers | `https://bulut-sozlugu.onurkangal.workers.dev` | **yanıtı veren: Cloudflare Workers / TypeScript** |

Bu bilgi sayfaya sabit yazılmadı, API yanıtındaki `runtime` alanından geliyor. Yani aramayı gerçekten hangi ortamın yanıtladığını gösteriyor.

![GCP Compute Engine: yanıtı veren Laravel / PHP](images/17-gcp-arama.png)

![Cloudflare Workers: yanıtı veren Cloudflare Workers / TypeScript](images/23-workers-canli-arama.png)

İki sürüm otomatik olarak da karşılaştırıldı. Yerelde gönderilen 143 API isteğinde yanıtlar, `runtime` alanı dışında aynıydı. Yayındaki 19 sayfanın HTML çıktısı da iki ortamda birebir aynıydı.

### 4.2 Compute Engine ve Workers karşılaştırması

| Konu | GCP Compute Engine | Cloudflare Workers |
|---|---|---|
| **Sunucu yönetimi** | İşletim sistemi, güncellemeler, Nginx, PHP, dosya izinleri ve güvenlik duvarı bana ait | Sunucu yönetimi yok; yalnızca kod ve ayar dosyası var |
| **Yayınlama** | SSH, paket kurulumu, `git clone`, ortam ayarı, Nginx ayarı | Tek komut: `wrangler deploy` |
| **Ölçeklenebilirlik** | Tek VM'in kapasitesi sabittir; büyümek için daha büyük makine ya da instance group, otomatik ölçekleme ve yük dengeleyici kurulur | Platform istekleri kendi ağına otomatik dağıtır; ek ayar gerekmez, ancak plan sınırları vardır |
| **Konum** | Seçilen tek bölge (`us-central1`) | Cloudflare'in dünya genelindeki ağı |
| **Maliyet** | VM açık kaldığı sürece ücretlenir, trafik olmasa bile; `e2-micro` belirli sınırlarda ücretsiz, dış IPv4 adresi ayrıca ücretli | İstek sayısına göre; günde 100.000 istek ücretsiz, statik dosyalar sınırsız |
| **Sınır aşılırsa** | Ücretli hesapta fatura artar | Ücretsiz planda fatura çıkmaz, istekler hata alır |
| **Çalışma ortamı** | Tam bir Linux: her dil, her paket, kalıcı disk, uzun süren işler | V8 isolate: JavaScript, TypeScript ve WebAssembly; istek başına 10 ms CPU ve 128 MB bellek |
| **HTTPS** | Alan adı ve sertifikayı kendim kurmalıyım | Hazır geliyor |

**Hız gözlemi:** Bilgisayarımdan iki ortama art arda beşer API isteği gönderildi. Yanıt süresi Compute Engine'de yaklaşık 0,39–0,45 saniye, Workers'ta yaklaşık 0,44 saniyeydi. Workers ölçümü, Compute Engine'deki HTTP bağlantısında olmayan TLS el sıkışmasını da içeriyor. Beş istek genel bir sonuç çıkarmak için az, ama sunucusuz bir ortamın her durumda daha hızlı olmadığını gösteriyor.

### 4.3 Laravel bileşenlerinin Workers'a uyarlanması

| Laravel'de | Workers'ta | Ne değişti? |
|---|---|---|
| Blade şablonları | 19 statik HTML dosyası | Sayfalar her istekte üretilmiyor, önceden üretilip yükleniyor |
| `routes/api.php` ve API controller'ı | `src/index.ts` | Adres eşleştirme ve JSON yanıtı TypeScript ile yazıldı |
| `ServiceDictionary.php` | `src/dictionary.ts` | Aynı arama mantığı: Türkçe harf dönüşümü ve kelime başından eşleşme |
| `services.json` | `services.json` | Aynı dosya; diskten okunmuyor, koda gömülüyor |
| `app.css`, `app.js` | Aynı dosyalar | Değişmedi |
| `DictionaryTest.php` | `api.test.ts` | Aynı arama senaryoları |
| Nginx, PHP-FPM, `.env` | Yok | İşlerini platform üstleniyor; uygulamada gizli bilgi yok |

Uygulamada oturum, veritabanı ve kullanıcı girişi olmadığı için geçiş kolay oldu. Bunlar olsaydı Cloudflare'in D1 (veritabanı) veya KV (anahtar-değer deposu) gibi hizmetlerine geçmek ya da Laravel'i sunucuda bırakmak gerekirdi.

### 4.4 Değerlendirmem

İki ortamı da kurduktan sonra **Workers bana daha kolay geldi**: tek komutla yayına aldım. Compute Engine'de ise web sunucusunu, PHP'yi, dosya izinlerini ve ortam ayarlarını tek tek yapmam gerekti.

Seçenekleri barınmaya benzetiyorum:

| Seçenek | Benzetme | Sorumluluk |
|---|---|---|
| On-premise | Arsa alıp ev inşa etmek | Her şey bana ait: donanım, ağ, elektrik, yazılım |
| VM (Compute Engine) | Ev kiralamak | Bina sağlayıcının; içi, yani işletim sistemi ve yazılım bana ait |
| Workers | Otelde kalmak | Yalnızca kodumu getiririm, ama otelin kurallarına uyarım |

Yukarıdan aşağıya indikçe hem sorumluluğum hem de kontrolüm azalıyor.

**Yoğun trafikte** iki ortamın sınırı farklı yerde. Siteye bir anda 100.000 kişi gelse tek ve küçük VM'de istekler sıraya girer, site yavaşlar ve hata vermeye başlar; bunu aşmak için daha büyük bir makine ya da yük dengeleyici arkasında birden çok makine kurmam gerekir. Workers istekleri kendi ağına dağıtır, ama ana sayfa her açılışta API'ye bir istek gönderdiği için bu ziyaret sayısı ücretsiz planın günlük 100.000 istek hakkını bitirir. Yani VM'in sınırı makinenin gücü, Workers'ın sınırı planın kotasıdır.

**Gerçek bir projede** kararı projenin kapsamı ve gereksinimleri belirler:

- **Workers:** Küçük projelerde, yoğun veritabanı veya işlem gücü gerekmiyorsa en pratik seçenek.
- **VM:** Laravel gibi gereksinimi fazla olan uygulamalarda, arka planda bir hesaplama motoru çalışacaksa veya karmaşık bir veritabanı kullanılacaksa.
- **On-premise:** Kurumsal bir projede verinin Türkiye'de tutulması gerekiyorsa. KVKK'nın yurt dışına veri aktarımı kuralları veya sektöre özel düzenlemeler bunu gerektirebilir. Böyle bir durumda Türkiye'deki bir veri merkezinden hizmet almak da değerlendirilebilir.

---

### Kapanış: Kaynak durumu

- **Compute Engine:** `bulut-sozlugu` sanal sunucusu değerlendirme için açık bırakıldı. Oluşan küçük tutar ücretsiz deneme kredisinden karşılanıyor. Değerlendirmeden sonra sunucu diskiyle birlikte silinecek.
- **Cloudflare Workers:** `bulut-sozlugu` Worker'ı ücretsiz planda yayında, maliyeti yok.

### Kaynaklar

- Google Cloud ücretsiz kullanım ve deneme koşulları: <https://docs.cloud.google.com/free/docs/free-cloud-features>
- Google Cloud ağ ve dış IP fiyatları: <https://docs.cloud.google.com/vpc/network-pricing>
- Compute Engine otomatik ölçekleme: <https://docs.cloud.google.com/compute/docs/autoscaler>
- Laravel deployment: <https://laravel.com/docs/13.x/deployment>
- Workers fiyatlandırma: <https://developers.cloudflare.com/workers/platform/pricing/>
- Workers sınırları: <https://developers.cloudflare.com/workers/platform/limits/>
- Workers statik dosyalar: <https://developers.cloudflare.com/workers/static-assets/billing-and-limitations/>
- Workers çalışma modeli: <https://developers.cloudflare.com/workers/reference/how-workers-works/>
- HSTS preload listesi: <https://hstspreload.org/>
