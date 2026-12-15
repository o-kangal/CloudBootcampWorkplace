# Ödev 02

**Ad Soyad:** Onur Kangal  
**Tarih:** 15.12.2026

---

## 1. AWS VPC ve On-Premise Veri Merkezi

**AWS VPC (Virtual Private Cloud)**, AWS bulutunda kullanıcıya ayrılmış, mantıksal olarak izole edilmiş sanal bir ağdır. IP aralığını, alt ağları (subnet), yönlendirme tablolarını, internet çıkışını ve güvenlik kurallarını kullanıcı belirler; altındaki fiziksel ağ donanımı ise AWS tarafından işletilir.

**On-Premise (kurum içi) veri merkezi** ise kurumun kendi binasında veya kiraladığı bir veri merkezinde (colocation) bulunan, sunucularından kablolamasına, router, switch ve firewall cihazlarından internet hattına kadar tüm altyapısını kendisinin satın aldığı, kurduğu ve işlettiği ortamdır.

Kısaca: VPC, bir veri merkezi ağının **yazılımla tanımlanmış (software-defined)** karşılığıdır. Kavramlar büyük ölçüde aynıdır; fark, on-premise'de bu kavramların fiziksel cihazlar ve kablolar, VPC'de ise API çağrıları ve konsoldaki ayarlar olmasıdır.

### 1.1 Benzerlikler ve temel farklılıklar

**Benzerlikler**

- **Aynı ağ temelleri:** İkisi de TCP/IP üzerine kuruludur; özel (private) IP aralıkları (RFC 1918: `10.0.0.0/8`, `172.16.0.0/12`, `192.168.0.0/16`), CIDR gösterimi, alt ağlar ve yönlendirme tabloları her iki tarafta da aynı mantıkla çalışır.
- **Segmentasyon:** İki ortamda da ağ, görevlerine göre bölümlere ayrılır (örneğin internete açık web katmanı, kapalı uygulama ve veritabanı katmanları).
- **Katmanlı güvenlik:** İki ortamda da trafik birden fazla katmanda filtrelenir: on-premise'de firewall ve ACL'ler, VPC'de Network ACL ve Security Group'lar.
- **İzolasyon:** İkisi de dış dünyadan ayrılmış özel bir ağ sunar; dışarıya hangi kapının açılacağına kurum karar verir.
- **Birlikte çalışabilirlik:** İkisi Site-to-Site VPN veya AWS Direct Connect ile birbirine bağlanarak tek bir hibrit ağ gibi kullanılabilir. Bunun için iki taraftaki IP aralıklarının çakışmaması gerekir.

**Temel farklılıklar**

- **Sahiplik ve sorumluluk:** On-premise'de donanım, elektrik, soğutma, fiziksel güvenlik ve ağ yapılandırması tamamen kurumdadır. VPC'de fiziksel altyapı AWS'nin, ağ yapılandırması (subnet, route, güvenlik kuralları) kullanıcının sorumluluğundadır (**Shared Responsibility Model**).
- **Kurulum süresi ve esneklik:** On-premise'de yeni bir ağ segmenti cihaz siparişi, kablolama ve yapılandırma gerektirir, haftalar sürebilir. VPC'de yeni bir subnet veya ağ dakikalar içinde, konsoldan, CLI'dan veya Infrastructure as Code (CloudFormation, Terraform) ile oluşturulur ve silinebilir.
- **Maliyet modeli:** On-premise'de baştan büyük bir donanım yatırımı (CapEx) ve kapasite tahmini gerekir. VPC'nin kendisi ücretsizdir; NAT Gateway, public IPv4 adresi, VPN bağlantısı ve dışarı çıkan veri trafiği gibi bileşenler kullanıldıkça ücretlendirilir (OpEx).
- **Ağ katmanı:** On-premise'de Layer 2 (VLAN, broadcast, multicast) tamamen kurumun kontrolündedir. VPC ise Layer 3 düzeyinde çalışan bir overlay ağdır: broadcast ve multicast (varsayılan olarak) desteklenmez, VLAN etiketi kullanılmaz.
- **Ölçek ve erişilebilirlik:** On-premise'de yüksek erişilebilirlik için ikinci bir veri merkezi kurmak gerekir. VPC bir Region'ı kapsar ve subnet'ler farklı Availability Zone'lara (birbirinden bağımsız veri merkezlerine) dağıtılarak yüksek erişilebilirlik kolayca sağlanır.
- **Sınırlar:** On-premise'de sınır, cihazların fiziksel kapasitesidir (port sayısı, bant genişliği). VPC'de sınırlar AWS'nin servis kotalarıdır (örneğin VPC başına subnet veya Security Group sayısı).

### 1.2 IP adresleme, ağ segmentleri, yönlendirme, internet erişimi ve erişim kontrolü

**IP adresleme**

- *On-premise:* Kurum bütün IP planını kendisi yapar ve genellikle bir IPAM aracıyla veya tablolarla takip eder. Adresleri DHCP sunucusu dağıtır veya statik olarak atanır. Public IP adresleri internet servis sağlayıcısından (ISP) alınır.
- *VPC:* VPC oluşturulurken bir IPv4 CIDR bloğu seçilir (`/16` ile `/28` arasında, örneğin `10.0.0.0/16`); isteğe bağlı olarak IPv6 bloğu da eklenebilir. Her subnet'te AWS ilk 4 ve son 1 adresi kendine ayırır; bu yüzden `/24` bir subnet'te 256 yerine 251 adres kullanılabilir. Private IP'ler AWS'nin DHCP'si tarafından otomatik atanır; public IP'ler AWS'den otomatik olarak veya Elastic IP olarak alınır. (Ödev 01'de kullandığım varsayılan VPC'nin bloğu `172.31.0.0/16` idi.)

**Ağ segmentleri**

- *On-premise:* Segmentasyon genellikle switch'ler üzerinde **VLAN**'larla yapılır; her VLAN ayrı bir broadcast alanı ve genellikle ayrı bir IP alt ağıdır. Kritik sistemler için DMZ gibi ayrı bölgeler kurulur.
- *VPC:* Segmentasyon **subnet**'lerle yapılır. Her subnet tek bir Availability Zone'a aittir. Bir subnet'in **public** veya **private** olmasını cihazlar değil, bağlı olduğu route table belirler: Internet Gateway'e route'u olan subnet public, olmayan private'tır. Yaygın yapı, her AZ'de bir public (load balancer, NAT) ve bir private (uygulama, veritabanı) subnet olmasıdır.

**Yönlendirme**

- *On-premise:* Fiziksel router'lar ve Layer 3 switch'ler kullanılır. Rotalar statik olarak veya OSPF, BGP gibi dinamik yönlendirme protokolleriyle öğrenilir; router'ların bakımı ve yedekliliği kurumdadır.
- *VPC:* Router görünmez ve AWS tarafından yönetilir; kullanıcı sadece **route table**'ları düzenler. Her route table'da VPC içi trafiği taşıyan bir `local` route hazır gelir ve silinemez. Diğer hedefler için route eklenir: internet için Internet Gateway, private subnet'lerin dışarı çıkışı için NAT Gateway, başka VPC'ler için VPC Peering veya Transit Gateway, on-premise için Virtual Private Gateway (VPN/Direct Connect). Dinamik yönlendirme (BGP) yalnızca VPN ve Direct Connect bağlantılarında kullanılır.

**İnternet erişimi**

- *On-premise:* ISP'den bir veya birden fazla hat alınır. Uçta bir edge router ve firewall bulunur; iç ağdaki cihazlar internete firewall'daki NAT üzerinden çıkar. Dışarıya açılacak servisler DMZ'ye konur ve port yönlendirme yapılır.
- *VPC:* VPC'ye bir **Internet Gateway** (IGW) bağlanır ve public subnet'in route table'ına `0.0.0.0/0 → IGW` route'u eklenir; ayrıca instance'ın public IP'si olmalıdır. Private subnet'teki sunucuların internete sadece *dışarı* çıkması (güncelleme indirmek gibi) gerekiyorsa public subnet'e bir **NAT Gateway** konur ve private route table'a `0.0.0.0/0 → NAT Gateway` route'u eklenir. Böylece bu sunuculara dışarıdan bağlantı başlatılamaz. Hiçbir internet bağlantısı olmadan AWS servislerine erişmek için **VPC Endpoint** kullanılabilir.

**Erişim kontrolü**

- *On-premise:* Ağ sınırında ve segmentler arasında **firewall** cihazları (genellikle stateful) ve router/switch üzerinde **ACL**'ler kullanılır. Kuralları ağ ekibi cihaz cihaz yönetir.
- *VPC:* İki katman vardır:
  - **Security Group:** Instance'ın ağ arayüzüne (ENI) bağlanan sanal firewall'dur. *Stateful* çalışır (içeri izin verilen bağlantının cevabı otomatik olarak çıkabilir), sadece *izin (allow)* kuralı içerir ve kaynak olarak IP aralığı yerine başka bir Security Group gösterilebilir (örneğin "sadece web sunucuları veritabanına erişsin"). Ödev 01'de SSH (port 22) erişimini sadece kendi IP adresime açtığım kural bir Security Group kuralıydı.
  - **Network ACL:** Subnet seviyesinde çalışır. *Stateless* olduğu için dönüş trafiğine (ephemeral portlar) ayrıca izin verilmelidir. Hem *allow* hem *deny* kuralı içerir ve kurallar numara sırasıyla değerlendirilir.
  - Bunların üstünde, ağ kaynaklarını kimin oluşturup değiştirebileceğini **IAM** belirler. Trafik kayıtları için on-premise'deki NetFlow'un karşılığı **VPC Flow Logs**'tur.

### 1.3 Karşılaştırma tablosu

| Kriter | On-Premise Veri Merkezi | AWS VPC |
|---|---|---|
| **Sahiplik ve sorumluluk** | Donanımdan yapılandırmaya her şey kurumda | Fiziksel altyapı AWS'de, ağ yapılandırması kullanıcıda (Shared Responsibility) |
| **Kurulum süresi** | Haftalar–aylar (satın alma, kablolama, kurulum) | Dakikalar (konsol, CLI, IaC) |
| **Maliyet modeli** | Peşin yatırım (CapEx), kapasite önceden alınır | VPC ücretsiz; NAT, public IPv4, VPN, veri çıkışı kullanıldıkça ödenir (OpEx) |
| **IP adresleme** | IP planı ve DHCP kurumda; public IP ISP'den | VPC CIDR (`/16`–`/28`), AWS DHCP; subnet başına 5 adres rezerve; public IP / Elastic IP AWS'den |
| **Ağ segmentleri** | VLAN'lar, Layer 2 broadcast alanları | Subnet'ler (her biri tek AZ'de), public/private ayrımı route table ile |
| **Yönlendirme** | Fiziksel router'lar, statik route veya OSPF/BGP | Yönetilen sanal router, route table'lar; BGP sadece VPN/Direct Connect'te |
| **İnternet erişimi** | ISP hattı + edge router + firewall NAT | Internet Gateway (public subnet), NAT Gateway (private subnet çıkışı) |
| **Erişim kontrolü** | Fiziksel/sanal firewall'lar, router ACL'leri | Security Group (stateful, instance) + Network ACL (stateless, subnet) + IAM |
| **Ölçeklenebilirlik** | Donanım kapasitesiyle sınırlı, büyümek için yeni cihaz | Kotalar dahilinde neredeyse anında büyür/küçülür |
| **Yüksek erişilebilirlik** | İkinci veri merkezi ve yedekli cihazlar gerekir | Subnet'leri birden fazla AZ'ye dağıtarak sağlanır |
| **İzleme** | SNMP, NetFlow, cihaz logları | VPC Flow Logs, CloudWatch |
| **Fiziksel kontrol** | Tam kontrol (donanım seçimi, Layer 2, özel cihazlar) | Fiziksel katmana erişim yok; broadcast/multicast varsayılan olarak yok |

---

## 2. AWS Route 53 Servisi

**Amazon Route 53**, AWS'nin yüksek erişilebilirlikli ve ölçeklenebilir **DNS (Domain Name System)** servisidir. DNS, insanların hatırlayabildiği alan adlarını (`ornek.com`) bilgisayarların iletişim kurmak için kullandığı IP adreslerine (`192.0.2.10`) çeviren sistemdir; kısaca internetin "telefon rehberi"dir. Servisin adındaki **53**, DNS'in kullandığı standart port numarasından gelir (UDP/TCP 53). Route 53 global bir servistir, yani belirli bir Region'a bağlı değildir ve AWS, servisin erişilebilirliği için %100 SLA taahhüt eder.

### 2.1 Route 53 servisinin görevleri

Route 53'ün üç ana görevi ve bunları tamamlayan yardımcı özellikleri vardır:

**1. Alan adı kaydı (Domain Registration)**

Route 53 bir **domain registrar** olarak çalışır: yeni bir alan adı (`ornek.com`, `ornek.net` vb.) satın alınabilir, yenilenebilir, başka bir registrar'dan Route 53'e transfer edilebilir. Kayıt sırasında alan adının sahiplik (WHOIS) bilgileri yönetilir ve kişisel bilgiler gizlenebilir (privacy protection). Alan adı Route 53'ten alındığında, onun için otomatik olarak bir hosted zone oluşturulur.

**2. DNS hizmeti (DNS Hosting / Authoritative DNS)**

Route 53, bir alan adı için **yetkili (authoritative) DNS sunucusu** olarak çalışır; yani "`www.ornek.com` hangi adreste?" sorusuna resmi cevabı verir. Kayıtlar **hosted zone** adı verilen kapsayıcılarda tutulur:

- **Public hosted zone:** İnternetten gelen DNS sorgularına cevap verir (örneğin web sitesinin adresi).
- **Private hosted zone:** Sadece ilişkilendirildiği VPC'lerin içinden gelen sorgulara cevap verir; böylece iç sistemler (`db.sirket.internal` gibi) dışarıya hiç görünmeden isimle bulunabilir.

Her public hosted zone için Route 53 farklı üst düzey alan adlarına dağıtılmış **4 adet name server** atar; bu, tek bir noktanın arızasının DNS'i durdurmasını engeller. Desteklenen başlıca kayıt tipleri:

| Kayıt | Görevi | Örnek |
|---|---|---|
| **A** | Alan adını IPv4 adresine çevirir | `www.ornek.com → 192.0.2.10` |
| **AAAA** | Alan adını IPv6 adresine çevirir | `www.ornek.com → 2001:db8::10` |
| **CNAME** | Bir ismi başka bir isme yönlendirir (takma ad) | `blog.ornek.com → ornek.wordpress.com` |
| **MX** | E-postaların hangi posta sunucusuna gideceğini belirtir | `ornek.com → mail.ornek.com` |
| **TXT** | Serbest metin; alan adı doğrulama, SPF/DKIM gibi e-posta güvenlik kayıtları | `"v=spf1 include:... ~all"` |
| **NS** | Alan adının hangi name server'lar tarafından yönetildiğini belirtir | `ornek.com → ns-123.awsdns-15.com` |
| **SOA** | Hosted zone hakkındaki temel yönetim bilgileri | Her zone'da otomatik bulunur |
| **CAA** | Alan adı için hangi sertifika otoritelerinin SSL/TLS sertifikası verebileceğini sınırlar | `0 issue "amazon.com"` |

Bunlara ek olarak Route 53'e özgü **Alias kaydı** vardır: Bir alan adını doğrudan bir AWS kaynağına (Elastic Load Balancer, CloudFront dağıtımı, S3 statik web sitesi, API Gateway vb.) yönlendirir. CNAME'den farkı, alan adının kökünde (`ornek.com`, yani zone apex) de kullanılabilmesi, hedef kaynağın IP adresi değiştiğinde otomatik güncellenmesi ve AWS kaynaklarına yapılan alias sorgularının ücretsiz olmasıdır.

**3. Trafik yönlendirme (Traffic Routing) ve sağlık kontrolü (Health Checks)**

Route 53, bir sorguya her zaman aynı cevabı vermek zorunda değildir; **routing policy** (yönlendirme politikası) ile hangi cevabın döneceğine karar verir:

| Politika | Ne yapar? | Kullanım örneği |
|---|---|---|
| **Simple** | Tek bir kaynağa yönlendirir | Tek sunuculu basit web sitesi |
| **Weighted** | Trafiği belirlenen ağırlıklara göre böler | Yeni sürüme trafiğin %10'unu göndermek (canary / A-B testi) |
| **Latency-based** | Kullanıcıyı en düşük gecikmeli AWS Region'ına yönlendirir | Avrupa ve ABD'de çalışan global uygulama |
| **Failover** | Birincil kaynak sağlıksızsa trafiği yedeğe aktarır (active-passive) | Felaket kurtarma (disaster recovery) senaryosu |
| **Geolocation** | Kullanıcının bulunduğu ülkeye/kıtaya göre yönlendirir | Türkiye'den gelenlere Türkçe siteyi göstermek, lisans/yasal kısıtlar |
| **Geoproximity** | Kaynaklarla kullanıcı arasındaki coğrafi mesafeye göre, ayarlanabilir bir "bias" ile yönlendirir | Bir bölgenin aldığı trafiği büyütüp küçültmek |
| **Multivalue answer** | Birden fazla sağlıklı IP'yi birlikte döner | DNS seviyesinde basit yük dağıtımı |
| **IP-based** | Kullanıcının IP aralığına (örn. internet servis sağlayıcısına) göre yönlendirir | Belirli bir ISP'nin kullanıcılarını belirli bir uç noktaya göndermek |

**Health check**'ler bir uç noktayı (IP, alan adı veya CloudWatch alarmı) düzenli aralıklarla kontrol eder; sağlıksız bulunan kaynak DNS cevaplarından çıkarılır ve isteğe bağlı olarak alarm üretilir. Failover, multivalue ve diğer politikalar bu kontrollerle birlikte çalışır.

**Diğer yardımcı özellikler**

- **Route 53 Resolver:** Her VPC'de hazır bulunan DNS çözümleyicisidir (VPC CIDR'ının "+2" adresinde, örneğin `10.0.0.2`). *Inbound/outbound endpoint*'ler ile on-premise DNS sunucuları ve VPC birbirinin kayıtlarını çözebilir (hibrit DNS).
- **Route 53 Resolver DNS Firewall:** VPC'den çıkan DNS sorgularını filtreleyerek zararlı alan adlarına erişimi engeller.
- **DNSSEC:** DNS cevaplarını kriptografik olarak imzalayarak sahte cevaplarla yapılan saldırılara (DNS spoofing / cache poisoning) karşı koruma sağlar.
- **Traffic Flow:** Karmaşık yönlendirme kurallarını görsel bir editörle tasarlamayı sağlar.

### 2.2 DNS, alan adı yönetimi ve trafik yönlendirme açısından karşıladığı ihtiyaçlar

**DNS açısından**

- **Güvenilir ve hızlı isim çözümleme:** Route 53, dünya genelindeki çok sayıda konuma dağıtılmış (anycast) name server'larla çalışır; kullanıcıya en yakın sunucu cevap verir ve tek bir sunucunun arızası hizmeti durdurmaz. Bu yüzden kurumun kendi DNS sunucularını kurup bakımını yapma ve yedekleme ihtiyacını ortadan kaldırır.
- **Ölçeklenebilirlik:** Sorgu sayısı ne kadar artarsa artsın kapasite planlaması gerektirmez; kullanıldıkça ödenir (hosted zone başına aylık sabit ücret + sorgu başına ücret).
- **AWS kaynaklarıyla entegrasyon:** Alias kayıtları sayesinde load balancer, CloudFront veya S3 gibi kaynakların IP adresleri değişse bile alan adı doğru yere gitmeye devam eder.
- **İç (private) DNS:** Private hosted zone'lar ve Resolver ile VPC içindeki ve hibrit ortamdaki sunucular IP yerine isimle bulunabilir; IP adresi değiştiğinde sadece DNS kaydını güncellemek yeterli olur.
- **Güvenlik:** DNSSEC ile sahte DNS cevaplarına, DNS Firewall ile zararlı alan adlarına karşı koruma sağlar. IAM ile DNS kayıtlarını kimin değiştirebileceği sınırlanır.

**Alan adı yönetimi açısından**

- **Tek yerden yönetim:** Alan adının satın alınması, yenilenmesi, transferi ve DNS kayıtlarının yönetimi aynı yerde, aynı hesapta yapılır. Registrar başka bir firmada olsa bile, sadece NS kayıtları Route 53'e çevrilerek DNS yönetimi Route 53'e alınabilir.
- **Otomatik yenileme ve kilitleme:** Alan adının süresi dolup kaybedilmemesi için otomatik yenileme, izinsiz transferi önlemek için transfer kilidi (transfer lock) kullanılabilir.
- **Gizlilik:** WHOIS kayıtlarındaki kişisel iletişim bilgileri gizlenebilir.
- **Otomasyon:** Kayıtlar konsolun yanında AWS CLI, SDK ve CloudFormation/Terraform gibi altyapı-kod (IaC) araçlarıyla da yönetilebilir; böylece DNS değişiklikleri sürüm kontrolüne alınabilir ve tekrarlanabilir hale gelir.

**Trafik yönlendirme açısından**

- **Yüksek erişilebilirlik:** Health check + failover politikası ile bir sunucu veya bölge çöktüğünde trafik otomatik olarak sağlıklı kaynağa aktarılır.
- **Performans:** Latency-based ve geolocation/geoproximity politikalarıyla kullanıcılar kendilerine en hızlı veya en uygun konumdaki sunucuya gider.
- **Yük dağıtımı:** Weighted ve multivalue politikalarıyla trafik birden fazla kaynağa dağıtılır.
- **Güvenli sürüm geçişi:** Weighted politika ile yeni sürüme trafiğin önce küçük bir kısmı gönderilir (canary / blue-green deployment); sorun çıkarsa ağırlık sıfıra çekilerek geri dönülür.
- **Yasal ve içerik gereksinimleri:** Geolocation ile belirli ülkelerden gelen trafik farklı sitelere yönlendirilebilir veya engellenebilir.

> **Not:** Benim kullandığım yeni AWS deneyimi hesabı tek bir Region'la (eu-north-1) sınırlı olduğu için, birden fazla Region gerektiren latency-based, geolocation ve failover yönlendirme politikaları bu hesap türünde kullanılamıyor. Yukarıdaki açıklamalar servisin genel yeteneklerini anlatmaktadır.

### 2.3 Kullanıcı tarayıcısına web sitesinin adresini yazdığında DNS'in görevi

Kullanıcı tarayıcıya `www.ornek.com` yazdığında tarayıcı bu isimle doğrudan bağlantı kuramaz; önce sunucunun **IP adresini** öğrenmesi gerekir. DNS'in görevi, alan adını bu IP adresine çevirmektir (**DNS resolution / isim çözümleme**). Bu işlem birkaç adımda gerçekleşir:

```text
 Kullanıcı                                              DNS hiyerarşisi
 ─────────                                              ───────────────
 [Tarayıcı] ──1──▶ Tarayıcı önbelleği
      │       ──2──▶ İşletim sistemi önbelleği + hosts dosyası
      │
      └──3──▶ [Recursive Resolver] ──4──▶ [Root (.) sunucusu]
              (ISP, 1.1.1.1, 8.8.8.8)     "Ben bilmem, .com sunucularına sor"
                     │
                     ├──────────5──────▶ [.com TLD sunucusu]
                     │                    "ornek.com'un name server'ları Route 53'te"
                     │
                     ├──────────6──────▶ [Route 53 authoritative name server]
                     │                    "www.ornek.com = 192.0.2.10 (TTL 300)"
                     │
      ◀──────7───────┘  Cevap önbelleğe alınır ve tarayıcıya döner

 [Tarayıcı] ──8──▶ 192.0.2.10:443  (TCP + TLS bağlantısı, HTTP isteği, sayfa yüklenir)
```

1. **Tarayıcı önbelleği:** Tarayıcı bu adrese yakın zamanda gittiyse IP adresini kendi önbelleğinde bulur ve DNS sorgusu hiç yapılmaz.
2. **İşletim sistemi:** Bulunamazsa işletim sistemine sorulur. İşletim sistemi önce `hosts` dosyasına (Linux'ta `/etc/hosts`), sonra kendi DNS önbelleğine bakar (benim kullandığım Fedora'da bunu `systemd-resolved` yapar).
3. **Recursive resolver:** Cevap yerelde yoksa sorgu, cihazın ayarlı olduğu **recursive resolver**'a (çözümleyici) gider: genellikle internet servis sağlayıcısının DNS sunucusu veya `1.1.1.1`, `8.8.8.8` gibi açık bir çözümleyici. (Bir EC2 sunucusu içinde bu görevi Route 53 Resolver üstlenir.) Resolver da önce kendi önbelleğine bakar; yoksa cevabı kullanıcı adına adım adım bulur.
4. **Root sunucusu:** Resolver, DNS hiyerarşisinin en üstündeki **root name server**'lardan birine sorar. Root sunucusu cevabı bilmez ama `.com` uzantısından sorumlu sunucuların adresini verir.
5. **TLD sunucusu:** Resolver `.com` **TLD (Top-Level Domain) sunucusuna** sorar. TLD sunucusu da IP'yi bilmez ama `ornek.com`'un hangi name server'lar tarafından yönetildiğini (NS kaydı) söyler. Alan adı Route 53'te yönetiliyorsa bunlar Route 53'ün name server'larıdır (örneğin `ns-123.awsdns-15.com`).
6. **Authoritative sunucu (Route 53):** Resolver son olarak Route 53'e sorar. Route 53, hosted zone'daki **A kaydına** (ve tanımlıysa yönlendirme politikasına ve health check sonuçlarına) bakarak IP adresini döner. Örneğin weighted veya failover politikası varsa, o anda sağlıklı olan ve politikaya uyan kaynağın IP'sini seçer.
7. **Önbelleğe alma ve cevap:** Resolver cevabı, kayıttaki **TTL (Time To Live)** süresi boyunca önbelleğe alır ve tarayıcıya iletir; işletim sistemi ve tarayıcı da cevabı önbelleğe alır. Böylece aynı adrese bir sonraki gidişte bu adımların tamamı tekrarlanmaz. (TTL'nin kısa veya uzun tutulması, DNS değişikliklerinin ne kadar hızlı yayılacağını belirler.)
8. **Bağlantı:** Tarayıcı artık IP adresini bildiği için sunucuya TCP (HTTPS için ayrıca TLS) bağlantısı kurar, HTTP isteğini gönderir ve web sayfası yüklenir. Bu noktadan sonra DNS'in görevi biter; sayfanın içeriği DNS üzerinden değil, doğrudan sunucuyla kurulan bağlantı üzerinden gelir.

Özetle DNS bu süreçte **adres defteri** görevi görür: kullanıcının hatırlaması kolay olan alan adını, sunucuya ulaşmak için gereken IP adresine çevirir. Route 53 gibi akıllı bir DNS servisi ise bu çeviriyi yaparken kullanıcının konumuna, sunucuların sağlığına ve belirlenen kurallara göre **en uygun** IP adresini döndürerek trafiği de yönetir. DNS sorguları genellikle UDP 53 üzerinden yapılır; cevap büyük olduğunda TCP 53 kullanılır.

#### Uygulamada gözlem: `dig +trace`

Yukarıdaki adımları kendi bilgisayarımda (Fedora) `dig +trace www.example.com` komutuyla gözlemledim. `+trace` seçeneği, resolver'ın arka planda yaptığı işi adım adım yapar ve her adımda hangi sunucunun ne cevap verdiğini gösterir:

![dig +trace www.example.com çıktısı: root → .com TLD → yetkili name server → A kaydı](images/01-dig-trace.png)

Çıktıdaki dört blok, isim çözümlemenin adımlarına birebir karşılık geliyor:

| Blok | Cevabı veren                  | Ne söyledi?                                                              | İlgili adım                                                                                 |
| ---- | ----------------------------- | ------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------- |
| 1    | `127.0.0.53` (yerel resolver) | 13 root sunucusunun adı (`a`–`m.root-servers.net`)                       | 2–3: İşletim sistemi / resolver. `127.0.0.53`, Fedora'daki `systemd-resolved`'ın adresidir. |
| 2    | `a.root-servers.net`          | `.com` için 13 TLD sunucusu (`a`–`m.gtld-servers.net`)                   | 4: Root sunucusu "`.com` sunucularına sor" der.                                             |
| 3    | `e.gtld-servers.net`          | `example.com`'un name server'ları: `hera` ve `elliott.ns.cloudflare.com` | 5: TLD sunucusu NS kayıtlarını verir.                                                       |
| 4    | `hera.ns.cloudflare.com`      | `www.example.com` → `104.20.23.154` ve `172.66.147.243`, TTL 300         | 6: Yetkili sunucu A kayıtlarını döner.                                                      |

Çıktıdan çıkan diğer gözlemler:

- **Yetkili sunucu her zaman Route 53 değildir:** `example.com` alan adının DNS'i Cloudflare'de barındırıldığı için son cevabı Cloudflare'in name server'ı verdi. Alan adı Route 53'te barındırılsaydı 3. blokta `ns-xxx.awsdns-xx.com/.net/.org/.co.uk` gibi dört Route 53 name server'ı görünürdü ve son cevabı Route 53 verirdi. Süreç tamamen aynıdır, sadece yetkili sunucu değişir.
- **Birden fazla A kaydı:** Son cevapta iki IP adresi var. İstemci bunlardan birini seçer; biri erişilemezse diğeri denenir. Bu, Route 53'teki *multivalue answer* politikasının yaptığına benzer basit bir yük dağıtımı ve yedekliliktir.
- **TTL değerleri:** Root ve TLD kayıtları günlerce önbellekte tutulur, çünkü nadiren değişirler: `.com` sunucularının NS kayıtlarında TTL `172800` saniyedir (2 gün). İlk bloktaki `157835` değeri ise root kayıtlarının yerel önbellekte *kalan* süresidir; cevabın önbellekten geldiğini ve TTL'nin geriye saydığını gösterir. Sitenin A kaydının TTL'i ise `300` saniyedir (5 dakika); böylece IP adresi değiştiğinde yeni adres en geç birkaç dakika içinde herkese yayılır.
- **DNSSEC:** Her blokta görülen `RRSIG` (imza) ve `DS` (delegation signer) kayıtları DNSSEC'e aittir. Root, `.com`'u; `.com` da `example.com`'u imzalayarak bir güven zinciri oluşturur. Bu sayede cevabın yolda değiştirilmediği doğrulanabilir.
- **IPv6 denemeleri:** Son adımda `dig` önce Cloudflare sunucularının IPv6 adreslerini denedi ve "network unreachable" hatası aldı, çünkü kullandığım ağda IPv6 bağlantısı yok. Ardından IPv4 adresine geçerek cevabı aldı. DNS'in kendisinde bir sorun yoktur; istemci erişebildiği adresle devam eder.

---

## 3. Uygulamalı LAB: Web Sitesi Geliştirme ve Yayınlama

**Senaryo:** Projemiz var ama sunucumuz yok ve siteyi kendi bilgisayarımızda da barındırmıyoruz. Sitemiz sadece HTML, CSS ve JavaScript dosyalarından oluşan **statik** bir site olduğu için (sunucu tarafında çalışan kod veya veritabanı yok) sunucu kiralamamıza gerek yoktur: dosyaları bir **statik barındırma (static hosting)** platformuna yüklemek yeterlidir. Bu platformlar dosyaları kendi **CDN (Content Delivery Network)** ağlarında dünyanın birçok noktasına dağıtır, HTTPS sertifikasını otomatik olarak sağlar ve küçük projeler için ücretsiz plan sunar.

### 3.1 Ücretsiz barındırma platformlarının karşılaştırılması

Dört yaygın platformu inceledim: **Cloudflare Pages**, **GitHub Pages**, **Netlify** ve **Vercel**. (Ücretsiz plan sınırları sık değiştiği için değerler, Aralık 2026'da platformların kendi dokümantasyonlarından alınmıştır; kaynaklar bölümün sonundadır.)

**Kısa tanıtım**

- **Cloudflare Pages:** Cloudflare'in statik site ve full-stack uygulama barındırma servisi. Siteyi Cloudflare'in dünya geneline yayılmış ağı üzerinden sunar. Git deposuna bağlanarak veya dosyalar doğrudan yüklenerek (Direct Upload) yayınlanabilir.
- **GitHub Pages:** GitHub'ın, bir depodaki HTML/CSS/JS dosyalarını doğrudan web sitesi olarak yayınlayan servisi. Proje dokümantasyonu ve kişisel siteler için çok yaygındır.
- **Netlify:** Statik siteler ve modern web framework'leri için barındırma platformu. Form işleme, serverless fonksiyonlar gibi ek özellikler sunar.
- **Vercel:** Next.js'in geliştiricisi olan firmanın barındırma platformu. Özellikle Next.js ve frontend framework'leri için optimize edilmiştir.

**Ücretsiz kullanım sınırları**

| Kriter | Cloudflare Pages (Free) | GitHub Pages | Netlify (Free) | Vercel (Hobby) |
|---|---|---|---|---|
| **Bant genişliği / trafik** | Statik dosyalar için sınırsız istek ve bant genişliği | Aylık 100 GB (esnek / soft limit) | Aylık 300 kredilik havuz; bant genişliği GB başına 20 kredi (≈ 15 GB, başka kullanım yoksa) | Aylık 100 GB Fast Data Transfer |
| **Build / deploy** | Ayda 500 build, aynı anda 1 build | Saatte 10 build (soft limit; GitHub Actions ile yayınlamada uygulanmaz) | Her production deploy 15 kredi; önizleme deploy'ları ücretsiz | Hobby planı kullanım limitleri dahilinde |
| **Site / dosya boyutu** | Site başına 20.000 dosya, dosya başına 25 MiB | Yayınlanan site en fazla 1 GB | Kredi havuzuyla sınırlı | Hobby planı kullanım limitleri dahilinde |
| **Proje sayısı** | Hesap başına 100 proje | Depo başına 1 site | Kredi havuzuyla sınırlı | Hobby planı kullanım limitleri dahilinde |
| **Özel alan adı** | Var (proje başına 100) | Var | Var | Var |
| **Ticari kullanım** | Serbest | Ticari site / e-ticaret için kullanılamaz | Serbest | Sadece kişisel, ticari olmayan kullanım |
| **Aşım durumunda** | Statik içerikte trafik sınırı yok | GitHub iletişime geçebilir | Kredi bitince site bir sonraki döneme kadar durur | Hesap duraklatılabilir; çoğu durumda 30 gün beklemek gerekir |

**HTTPS desteği**

| Kriter | Cloudflare Pages | GitHub Pages | Netlify | Vercel |
|---|---|---|---|---|
| **Varsayılan adres** | `proje.pages.dev`, HTTPS ile | `kullanici.github.io`, HTTPS ile | `site.netlify.app`, HTTPS ile | `proje.vercel.app`, HTTPS ile |
| **Özel alan adında sertifika** | Otomatik, ücretsiz, otomatik yenilenir | Otomatik (Let's Encrypt) | Otomatik (Let's Encrypt) | Otomatik |
| **HTTP → HTTPS yönlendirme** | Otomatik | "Enforce HTTPS" seçeneğiyle | Otomatik | Otomatik |
| **HSTS ve özel header'lar** | `_headers` dosyasıyla | Özel HTTP header tanımlanamaz | `_headers` dosyası veya `netlify.toml` | `vercel.json` ile |

**Güvenlik özellikleri**

| Kriter | Cloudflare Pages | GitHub Pages | Netlify | Vercel |
|---|---|---|---|---|
| **DDoS koruması** | Cloudflare ağının DDoS koruması dahil | GitHub altyapısı ve CDN'i | Platform seviyesinde | Platform seviyesinde DDoS koruması |
| **Güvenlik header'ları (CSP, HSTS vb.)** | Var (`_headers`) | Yok; sadece HTML `<meta>` etiketiyle sınırlı CSP | Var | Var |
| **Kaynak kodun görünürlüğü** | Kod paylaşılmaz; sadece yayınlanan dosyalar görünür | Ücretsiz hesapta depo **public** olmalı, kaynak kod herkese açık | Depo private olabilir | Depo private olabilir |
| **Önizleme / erişim kısıtlama** | Önizleme deploy'ları; Cloudflare Access ile erişim kısıtlanabilir | Yok (site herkese açık) | Şifre koruması ücretli planlarda | Önizleme deploy'ları için kimlik doğrulama (Deployment Protection) |
| **Sunucu yönetimi** | Yok: işletim sistemi, açık port veya yamalanacak yazılım yok (tüm platformlar için geçerli) | Yok | Yok | Yok |

**AWS seçeneği hakkında not:** AWS'de de statik site barındırılabilir. Ancak S3'ün "static website hosting" uç noktası **HTTPS desteklemez**; HTTPS için önüne CloudFront dağıtımı ve sertifika (ACM) eklemek gerekir. AWS Amplify Hosting bu işi tek serviste yapar, fakat ücretsiz kullanımı AWS Free Tier ve hesap kredileriyle sınırlıdır. Bu yüzden "ücretsiz, güvenli ve en az kurulum" kriterleri için yukarıdaki dört platform daha uygundur.

### 3.2 Projem için en uygun seçenek: Cloudflare Pages

Projem için **Cloudflare Pages**'i seçtim. Gerekçelerim:

1. **Ücretsiz planda trafik sınırı yok:** Statik dosyalar için istek ve bant genişliği sınırsız. Site beklenmedik şekilde çok ziyaret alsa bile (örneğin bir paylaşım sonrası) ne fatura çıkar ne de site durur. Netlify'da kredi bitince site duruyor, Vercel'de hesap duraklatılabiliyor, GitHub Pages'te ise 100 GB'lık esnek bir sınır var.
2. **HTTPS ve güvenlik hazır geliyor:** `pages.dev` adresi ilk andan itibaren HTTPS ile sunuluyor, sertifika otomatik yenileniyor ve HTTP istekleri HTTPS'e yönlendiriliyor. `_headers` dosyasıyla HSTS ve CSP gibi güvenlik header'larını kendim ekleyebiliyorum; GitHub Pages bunu desteklemiyor. Cloudflare'in DDoS koruması da ücretsiz planda dahil.
3. **Kaynak kodu public yapmak zorunda değilim:** GitHub Pages'in ücretsiz planında depo herkese açık olmak zorunda. Cloudflare Pages'te dosyaları doğrudan yükleyebiliyor veya private bir depoya bağlayabiliyorum.
4. **Kurulum ve öğrenme kolaylığı:** Dashboard'dan **Direct Upload** ile klasörü sürükleyip bırakmak yeterli; git, build aracı veya komut satırı zorunlu değil. İleride bir Git deposuna bağlanarak her `push`'ta otomatik yayın da yapılabiliyor.
5. **Global performans:** Site, Cloudflare'in dünya geneline yayılmış ağı üzerinden ziyaretçiye en yakın noktadan sunuluyor. 2. sorudaki DNS ve yönlendirme konusuyla da doğrudan bağlantılı.
6. **Deneyim:** Kendi projelerimde de Cloudflare Pages kullanıyorum; derste de örnek olarak bu platform gösterildi.

**Dezavantaj / dikkat edilmesi gerekenler:** Ayda 500 build ve site başına 20.000 dosya sınırı var; bu basit bir site için fazlasıyla yeterli. Ayrıca Cloudflare yeni projeler için artık **Workers (static assets)** servisini öne çıkarıyor: dashboard'daki "Upload your static files" seçeneği bir Pages değil bir Worker projesi oluşturuyor ve Pages, "legacy Pages workflow" olarak ayrı bir bağlantıdan açılıyor (bkz. 3.4). Pages hâlâ tam destekli ve statik bir site için en basit yol; ileride yeni projelerde Workers'ın tercih edilmesi gerekebilir.

### 3.3 Web sitesinin geliştirilmesi

Site, `odev-02/site/` klasöründe sadece HTML, CSS ve JavaScript ile geliştirildi. Hiçbir framework, build aracı veya dış kaynak (CDN'den font, kütüphane vb.) kullanılmadı; bu sayede build adımına gerek kalmadan dosyalar doğrudan yüklenebiliyor. Sitenin kodları AI desteğiyle yazıldı, tasarım ve içerik kararları benim tarafımdan verildi.

| Dosya | Görevi |
|---|---|
| `index.html` | Tek sayfalık site: ödevin 1. ve 2. sorularının kısa özeti (VPC karşılaştırması, DNS'in yolculuğu) ve statik barındırmanın avantajları |
| `styles.css` | "Papercraft" (kâğıt işi) temalı görünüm: kâğıt kartlar, washi bantlar, mürekkep tonları. Açık ve koyu temayı (`prefers-color-scheme`) ve mobil ekranları destekler |
| `script.js` | İki küçük özellik: (1) sayfanın HTTPS ile yüklenip yüklenmediğini kontrol edip üstteki kutuda gösterir, (2) DNS adımlarını "İleri/Geri" butonlarıyla tek tek gezdirir |
| `404.html` | Olmayan bir adrese gidildiğinde gösterilen hata sayfası |
| `_headers` | Cloudflare Pages'e özel dosya: her cevaba güvenlik header'ları ekler |

**Güvenlik için alınan önlemler:**

- **Inline kod yok:** CSS ve JavaScript ayrı dosyalarda. Böylece sıkı bir **Content Security Policy (CSP)** uygulanabiliyor: tarayıcı sadece sitenin kendi adresinden gelen script ve stilleri çalıştırıyor. Sayfaya bir şekilde zararlı kod enjekte edilse bile (XSS) tarayıcı onu çalıştırmaz.
- **`_headers` ile eklenen güvenlik başlıkları:**

| Header | Değer | Ne işe yarar? |
|---|---|---|
| `Strict-Transport-Security` | `max-age=31536000` | Tarayıcıya siteye 1 yıl boyunca sadece HTTPS ile bağlanmasını söyler (HSTS) |
| `Content-Security-Policy` | `default-src 'self'; ...; frame-ancestors 'none'` | Sadece kendi kaynaklarının yüklenmesine izin verir, sayfanın başka sitelerde iframe içine alınmasını engeller |
| `X-Frame-Options` | `DENY` | Eski tarayıcılar için de iframe'e alınmayı engeller (clickjacking koruması) |
| `X-Content-Type-Options` | `nosniff` | Tarayıcının dosya türünü tahmin etmesini engeller |
| `Referrer-Policy` | `strict-origin-when-cross-origin` | Başka sitelere geçerken tam adresin sızmasını önler |
| `Permissions-Policy` | `camera=(), microphone=(), geolocation=()` | Sayfanın kamera, mikrofon ve konuma erişimini tamamen kapatır |

- **Kişisel bilgi yok:** Site herkese açık olduğu için içinde ad, e-posta gibi kişisel bilgilere yer verilmedi.

### 3.4 Cloudflare Pages ile yayınlama (deploy)

Yayınlama, komut satırı (Wrangler CLI) yerine Cloudflare dashboard'u üzerinden **Direct Upload** (dosyaları doğrudan yükleme) yöntemiyle yapıldı. Bu yöntemde Git deposu veya build aracı gerekmiyor.

**Adım 1:** Dashboard'da **Workers & Pages → Create application** seçildi. Açılan ekrandaki "Upload your static files" seçeneği artık bir *Worker* projesi oluşturduğu için, alttaki **"Need to use the legacy Pages workflow? Continue to Pages"** bağlantısıyla Pages'e geçildi.

![Create application ekranı: Pages'e geçiş için alttaki "Continue to Pages" bağlantısı](images/02-create-app-pages.png)

**Adım 2:** Pages'in başlangıç ekranında, Git deposu bağlamak yerine **"Drag and drop your files"** seçeneği seçildi.

![Pages başlangıç ekranı: Git deposu içe aktarma veya dosyaları sürükleyip bırakma](images/03-pages-direct-upload.png)

**Adım 3:** Proje adı `bulut-atolyesi-odev02` olarak girildi; Cloudflare sitenin `bulut-atolyesi-odev02.pages.dev` adresinde yayınlanacağını gösterdi. Ardından `site` klasöründeki 5 dosya yüklendi ("5/5 files uploaded").

![Proje adı ve yüklenen 5 dosya: 404.html, _headers, index.html, script.js, styles.css](images/04-pages-upload-files.png)

**Adım 4:** **Deploy site** butonuyla yayınlama başlatıldı ve birkaç saniye içinde tamamlandı. Başarı mesajındaki "Region: Earth" ifadesi, sitenin tek bir bölgeye değil Cloudflare'in dünya genelindeki tüm ağına dağıtıldığını anlatır.

![Deploy başarılı: "Success! Your project is deployed to Region: Earth"](images/05-pages-deploy-success.png)

### 3.5 HTTPS kontrolü

Yayınlanan sitenin HTTPS üzerinden erişilebilir ve güvenli olduğu üç şekilde kontrol edildi.

**1. Sertifika ve şifreleme:** Tarayıcıda (Firefox) sayfa bilgisi → **Security** sekmesinde sitenin kimliği ve bağlantı ayrıntıları incelendi:

- Sertifikayı veren otorite: **Let's Encrypt** (Cloudflare tarafından otomatik alınır ve yenilenir; benim herhangi bir işlem yapmam gerekmedi).
- Bağlantı: **TLS 1.3**, `TLS_AES_128_GCM_SHA256` şifreleme.
- Site **Certificate Transparency** politikasına uygun (sertifika herkese açık kayıtlara işlenmiş).

![Firefox sayfa bilgisi: Let's Encrypt sertifikası, TLS 1.3 ile şifreli bağlantı](images/07-sertifika.png)

**2. HTTP cevabı ve güvenlik header'ları:** Tarayıcının geliştirici araçlarında (**F12 → Network**) ana sayfa isteğinin cevabı incelendi:

- `Status: 200`, protokol **HTTP/3** (QUIC üzerinden, HTTPS'in en yeni sürümü).
- `_headers` dosyasında tanımladığım 6 güvenlik header'ının hepsi cevapta yer alıyor (`strict-transport-security`, `content-security-policy`, `x-frame-options`, `x-content-type-options`, `referrer-policy`, `permissions-policy`).
- `server: cloudflare` ve `cf-ray: ...-FRA` başlıkları, sayfanın Cloudflare'in **Frankfurt (FRA)** uç noktasından sunulduğunu gösteriyor. Yani site tek bir sunucuda değil, CDN üzerinden bana en yakın noktadan geliyor.

![Network sekmesi: 200 OK, HTTP/3 ve _headers dosyasından gelen güvenlik header'ları](images/08-guvenlik-headerlari.png)

**3. HTTP → HTTPS:** Adres çubuğuna `http://bulut-atolyesi-odev02.pages.dev` yazıldığında sayfa yine `https://` ile açıldı. Network sekmesinde sunucudan gelen bir 301/308 yönlendirmesi görünmedi; bunun sebebi, `.dev` uzantısının tamamının tarayıcıların **HSTS preload** listesinde olmasıdır. Tarayıcı `.dev` ile biten adreslere hiç düz HTTP isteği göndermez, isteği daha bilgisayardan çıkmadan kendi içinde HTTPS'e çevirir. Bu, sunucu tarafında yönlendirme yapmaktan daha güvenlidir, çünkü şifresiz tek bir istek bile ağa çıkmaz. Sitenin kendi `Strict-Transport-Security` header'ı da aynı korumayı site seviyesinde sağlar.

**Not: Komut satırından kontrol denemesi.** Aynı kontrolü bilgisayarımda `curl` ile de yapmaya çalıştım, ancak bağlantı TLS el sıkışması sırasında kesildi (`Connection reset by peer`). Sorunu daraltmak için yaptığım testler:

| Test | Sonuç |
|---|---|
| `bulut-atolyesi-odev02.pages.dev` için DNS çözümleme | Başarılı (`188.114.96.3`, `188.114.97.3`, Cloudflare) |
| `https://example.com` | Başarılı (200) |
| `https://bulut-atolyesi-odev02.pages.dev` ve daha önceki başka bir `pages.dev` projem | TLS el sıkışmasında bağlantı kesildi |
| Aynı Cloudflare IP adresine farklı bir alan adıyla (SNI: `example.com`) bağlanmak | Başarılı (200) |

Aynı sunucuya başka bir isimle bağlanılabilmesi, bağlantının TLS el sıkışmasında açık metin olarak giden sunucu adına (**SNI**, Server Name Indication) göre yolda kesildiğini gösteriyor; yani sorun sitede değil, `*.pages.dev` adreslerine yönelik ağ seviyesindeki bir filtrede. Tarayıcıda ise site sorunsuz açılıyor. En olası açıklama, tarayıcının **ECH (Encrypted Client Hello)** ile sunucu adını şifreleyerek göndermesi ve filtrenin hangi siteye gidildiğini görememesidir. Site ayrıca mobil internet üzerinden de açıldı. Bu gözlem, 2. sorudaki DNS sürecinin ardından gelen TLS bağlantısının da ağ üzerinde nasıl görülebildiğini ve filtrelenebildiğini gösteren iyi bir örnek oldu.

### 3.6 Çalışan site

**Site bağlantısı:** <https://bulut-atolyesi-odev02.pages.dev>

Sitedeki `script.js`, sayfanın hangi protokolle yüklendiğini kontrol edip sonucu üstteki kutuda gösteriyor. Aynı dosyaları iki farklı ortamda açarak farkı karşılaştırdım:

**Önce, yerelde HTTP ile:** Site, VS Code'un Live Server eklentisiyle kendi bilgisayarımda `http://127.0.0.1:5500` adresinde açıldı. Bu yerel sunucu şifresiz HTTP kullandığı için kutu turuncu renkte **"Dikkat: bu sayfa HTTPS üzerinden yüklenmedi (http:)"** uyarısını gösteriyor. (Yerel sunucuda `_headers` dosyası da uygulanmaz, çünkü o dosyayı Cloudflare Pages okur.)

![Yerelde Live Server ile: http://127.0.0.1:5500, turuncu "HTTPS üzerinden yüklenmedi (http:)" uyarısı](images/09-site-yerel-http.png)

**Sonra, Cloudflare Pages'te HTTPS ile:** Hiçbir dosya değiştirilmeden yayınlanan sitede kutu yeşile dönüyor ve **"Güvenli bağlantı: bu sayfa HTTPS üzerinden yüklendi (bulut-atolyesi-odev02.pages.dev)"** mesajını gösteriyor. Aradaki tek fark, sitenin sunulduğu ortam: HTTPS'i, sertifikayı ve güvenlik header'larını platform sağlıyor.

![Yayındaki site: adres çubuğunda bulut-atolyesi-odev02.pages.dev ve yeşil "Güvenli bağlantı" damgası](images/06-site-tarayici.png)

### Kapanış: Kaynak durumu

- Bu ödevde AWS üzerinde herhangi bir kaynak oluşturulmadı; ücretlendirilebilecek bir AWS kaynağı yok.
- Cloudflare Pages projesi (`bulut-atolyesi-odev02`) değerlendirme için yayında bırakıldı. Ücretsiz planda olduğu için maliyeti yok; değerlendirme sonrasında dashboard'dan **Settings → Delete project** ile silinebilir.

### Kaynaklar

- Cloudflare Pages limits: <https://developers.cloudflare.com/pages/platform/limits/>
- Cloudflare Pages ürün sayfası: <https://pages.cloudflare.com/>
- GitHub Pages limits: <https://docs.github.com/en/pages/getting-started-with-github-pages/github-pages-limits>
- Netlify credit-based pricing plans: <https://docs.netlify.com/manage/accounts-and-billing/billing/billing-for-credit-based-plans/credit-based-pricing-plans/>
- Netlify pricing updates (Nisan 2026): <https://www.netlify.com/changelog/2026-04-14-pricing-updates-april-2026/>
- Vercel Hobby plan: <https://vercel.com/docs/plans/hobby>
- Vercel fair use guidelines: <https://vercel.com/docs/limits/fair-use-guidelines>
- HSTS preload listesi (`.dev` dahil): <https://hstspreload.org/>
