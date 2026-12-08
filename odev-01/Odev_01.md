# Ödev 01

**Ad Soyad:** Onur Kangal  
**Tarih:** 07.12.2026

---

## 1. Araştırma Soruları

### 1.1 Cloud Computing (Bulut Bilişim) nedir?

Bulut bilişim; sunucu, depolama, veritabanı, ağ ve yazılım gibi bilişim kaynaklarının internet üzerinden, ihtiyaç duyulduğu anda ve kullanıldığı kadar ödenerek (pay-as-you-go) kiralanmasıdır. Kullanıcı fiziksel donanım satın almaz, kurmaz ve bakımını yapmaz; bu kaynaklar bir bulut sağlayıcısının veri merkezlerinde çalışır ve kullanıcı onları bir web konsolu, komut satırı (CLI) veya API aracılığıyla yönetir.

Bulut hizmetleri, sorumluluğun ne kadarının sağlayıcıda olduğuna göre üç temel modelde sunulur:

| Model | Açılımı | Sağlayıcı ne verir? | Örnek |
|---|---|---|---|
| **IaaS** | Infrastructure as a Service | Sanal sunucu, ağ, disk; işletim sistemi ve üstü kullanıcıda | AWS EC2 |
| **PaaS** | Platform as a Service | Uygulamanın çalışacağı hazır platform; kullanıcı sadece kodunu getirir | AWS Elastic Beanstalk, AWS Lambda |
| **SaaS** | Software as a Service | Doğrudan kullanılan hazır yazılım | Gmail, Microsoft 365 |

Kurulum şekline göre de **public cloud** (genel bulut, örn. AWS), **private cloud** (bir kuruma özel bulut) ve ikisinin birlikte kullanıldığı **hybrid cloud** modellerinden söz edilir.

### 1.2 Bulut bilişim teknolojilerinin avantajları nelerdir?

- **Maliyet modeli:** Baştan büyük donanım yatırımı (CapEx) yerine kullanıldıkça ödenen bir işletme gideri (OpEx) vardır. Kullanılmayan kaynak kapatılınca ücreti de durur.
- **Ölçeklenebilirlik ve esneklik (elasticity):** Trafik arttığında kaynak dakikalar içinde artırılabilir, azaldığında küçültülebilir. Kapasiteyi önceden tahmin etmek zorunluluğu ortadan kalkar.
- **Hız ve çeviklik:** Yeni bir sunucu haftalar yerine dakikalar içinde hazır olur. Bu da denemeyi ve yeni ürün çıkarmayı hızlandırır.
- **Küresel erişim:** Sağlayıcıların dünyanın farklı bölgelerindeki (Region) veri merkezleri sayesinde uygulama kullanıcılara yakın bir yerde çalıştırılabilir.
- **Yüksek erişilebilirlik ve felaket kurtarma:** Kaynaklar birden fazla veri merkezine (Availability Zone) dağıtılarak bir arızada hizmetin devam etmesi sağlanabilir. Yedekleme ve kurtarma kolaylaşır.
- **Bakım yükünün azalması:** Donanım, elektrik, soğutma ve fiziksel güvenlik sağlayıcının sorumluluğundadır. Ekip, altyapı yerine kendi uygulamasına odaklanır.
- **Güvenlik ve uyumluluk:** Büyük sağlayıcılar şifreleme, kimlik ve erişim yönetimi (IAM) ve sertifikalı uyumluluk standartları gibi araçları hazır sunar. Güvenlik, sağlayıcı ile kullanıcı arasında paylaşılan bir sorumluluktur (Shared Responsibility Model).

### 1.3 Dünyanın önde gelen 5 bulut bilişim sağlayıcısı hangileridir?

1. **Amazon Web Services (AWS)**: Pazarın lideri.
2. **Microsoft Azure**
3. **Google Cloud Platform (GCP)**
4. **Alibaba Cloud**
5. **Oracle Cloud Infrastructure (OCI)**

Synergy Research Group'un 2026 üçüncü çeyrek verilerine göre küresel bulut altyapı pazarında AWS yaklaşık %26, Microsoft yaklaşık %19, Google Cloud yaklaşık %16 paya sahiptir. İlk üç sağlayıcı pazarın yaklaşık üçte ikisini oluşturur. Alibaba Cloud ve Oracle ise ikinci kademede yer alan büyük sağlayıcılardır (Oracle, 2026'nın ikinci çeyreğinde yaklaşık %4 paya sahiptir).

### 1.4 AWS'nin açılımı nedir?

**AWS = Amazon Web Services.** Amazon'un bulut bilişim platformudur. 2006 yılında S3 (Simple Storage Service, depolama) ve EC2 (Elastic Compute Cloud, sanal sunucu) hizmetleriyle genel kullanıma açılmıştır. Bugün işlem gücü, depolama, veritabanı, ağ, yapay zekâ ve güvenlik gibi alanlarda 200'ü aşkın hizmet sunmaktadır.

### 1.5 AWS EC2 nedir ve ne işe yarar?

**EC2 = Amazon Elastic Compute Cloud.** AWS'nin bulutta sanal sunucu kiralama hizmetidir ve bir IaaS örneğidir. EC2'de oluşturulan her sanal sunucuya **instance** denir.

Temel kavramlar:

- **AMI (Amazon Machine Image):** Sunucunun açılacağı hazır işletim sistemi şablonu (örn. Ubuntu, Amazon Linux, Windows).
- **Instance type:** Sunucunun işlemci ve bellek kapasitesi (örn. `t3.micro`: 2 vCPU, 1 GiB RAM).
- **EBS (Elastic Block Store):** Sunucuya bağlanan kalıcı disk.
- **Security Group:** Sunucuya hangi portlardan, hangi adreslerden erişilebileceğini belirleyen sanal güvenlik duvarı.
- **Key pair:** Sunucuya SSH ile şifre yerine anahtar dosyasıyla güvenli bağlanmayı sağlayan anahtar çifti.

Ne işe yarar? Web sitesi ve uygulama barındırma, yazılım geliştirme ve test ortamları, veri işleme, oyun sunucuları, makine öğrenmesi gibi işler için ihtiyaç duyulan sunucu gücünü dakikalar içinde sağlar. Sunucu büyütülüp küçültülebilir, durdurulabilir veya silinebilir. Ücret, sunucunun çalıştığı süre ve kullanılan kaynaklar üzerinden alınır.

### 1.6 AWS Free Tier nedir?

AWS Free Tier, yeni kullanıcıların AWS hizmetlerini ücret ödemeden ya da sınırlı bir maliyetle deneyebilmesi için sunulan ücretsiz kullanım programıdır. 15 Temmuz 2025'ten itibaren açılan hesaplar için program şöyle işler:

- **Kredi:** Hesap açılışında 100 USD kredi verilir. EC2, RDS, Lambda, Bedrock gibi hizmetleri deneyerek 100 USD daha kazanılabilir (toplam 200 USD'ye kadar).
- **Free plan:** Hesap açıldıktan sonra 6 ay boyunca veya krediler bitene kadar (hangisi önce olursa) geçerlidir. Bu süre içinde yalnızca kredilerle ödeme yapılır.
- **Paid plan:** İstenirse ücretli plana geçilebilir. Krediler bittikten sonra kullanım normal fiyattan faturalanır.
- **Always Free hizmetler:** 30'u aşkın hizmetin belirli aylık kullanım miktarları her zaman ücretsizdir (örn. Lambda'da aylık 1 milyon istek).
- **EC2 için:** Free Tier kapsamındaki instance tipleri `t3.micro`, `t3.small`, `t4g.micro`, `t4g.small`, `c7i-flex.large` ve `m7i-flex.large`'dır. (15 Temmuz 2025'ten önce açılan hesaplarda bu liste `t2.micro` ve `t3.micro` ile sınırlıdır.)

**Dikkat:** Free Tier, her kaynağın koşulsuz ücretsiz olduğu anlamına gelmez. Kapsam dışı bir instance tipi, fazla disk, Elastic IP veya bölgeler arası veri aktarımı gibi kalemler krediden harcar ya da ücret doğurur. Durdurulan (stop) bir sunucunun diski (EBS) de ücretlendirilmeye devam eder. Bu nedenle kullanım bittiğinde kaynaklar silinmeli ve faturalandırma ekranından kontrol edilmelidir.

**Kaynaklar (Bölüm 1):**

- AWS News Blog: [AWS Free Tier update: New customers can get started and explore AWS with up to $200 in credits](https://aws.amazon.com/blogs/aws/aws-free-tier-update-new-customers-can-get-started-and-explore-aws-with-up-to-200-in-credits)
- AWS What's New: [AWS Free Tier now offers $200 in credits and 6-month free plan](https://aws.amazon.com/about-aws/whats-new/2025/07/aws-free-tier-credits-month-free-plan)
- AWS: [AWS Free Tier](https://aws.amazon.com/free)
- AWS Docs: [Track your Free Tier usage for Amazon EC2](https://docs.aws.amazon.com/AWSEC2/latest/UserGuide/ec2-free-tier-usage.html)
- CRN: [Cloud Market Share Q3 2026](https://www.crnasia.com/news-network/2026/cloud-market-share-q3-google-cloud-gains-as-aws-loses-ground-anthropic-and-spacex-crack-into-top-10)
- CRN: [Cloud Market Share Q2 2026](https://www.crnasia.com/news-network/2026/cloud-market-share-q2-2026-google-gains-share-as-aws-falls)

---

## 2. Uygulamalı Ödev: EC2 Kurulumu

AWS Management Console üzerinden Free Tier koşullarına uygun bir EC2 sunucusu oluşturulmuştur.

| Özellik | İstenen değer | Uygulanan değer |
|---|---|---|
| Instance Name (Sunucu adı) | Adınız-Soyadınız | `Onur-Kangal` |
| Region (Bölge) | Frankfurt (eu-central-1) | Europe (Stockholm) `eu-north-1`, Availability Zone `eu-north-1b` (eğitmen onayıyla, bkz. 2.1) |
| Operating System (İşletim sistemi) | Ubuntu Server 24.04 LTS | Ubuntu Server 24.04 LTS, 64-bit (x86), `ami-086cdc5fb4423be9f` |
| Instance Type (Sunucu tipi) | Free Tier uyumlu | `t3.micro` (2 vCPU, 1 GiB RAM, Free Tier eligible) |
| Storage (Disk) | 8 GB | 8 GiB, gp3 (EBS) |
| Security Group | SSH – Port 22 – My IP | Yeni security group (`launch-wizard-1`): SSH, TCP 22, kaynak: My IP (`x.x.x.x/32`) |
| Instance State (Sunucu durumu) | Running | **Running**, 3/3 status checks passed |

### 2.1 Free Tier kontrolü

Sunucu oluşturulmadan önce hesabın plan durumu ve bölgedeki Free Tier uyumlu instance tipleri AWS CLI ile kontrol edilmiştir.

**Hesap planı:**

```
$ aws freetier get-account-plan-state
{
    "accountId": "************",
    "accountPlanType": "FREE",
    "accountPlanStatus": "ACTIVE",
    "accountPlanRemainingCredits": {
        "amount": 100.0,
        "unit": "USD"
    },
    "accountPlanExpirationDate": "2027-06-01T11:23:00.647000+00:00"
}
```

Hesap **Free plan** üzerindedir, 100 USD kredisi bulunmaktadır ve plan 01.06.2027'ye kadar geçerlidir.

**Bölgedeki (eu-north-1) Free Tier uyumlu instance tipleri:**

```
$ aws ec2 describe-instance-types --region eu-north-1 \
    --filters Name=free-tier-eligible,Values=true

| Instance type  | vCPU | Bellek (MiB) | Mimari |
|----------------|------|--------------|--------|
| t3.micro       | 2    | 1024         | x86_64 |
| t3.small       | 2    | 2048         | x86_64 |
| t4g.micro      | 2    | 1024         | arm64  |
| t4g.small      | 2    | 2048         | arm64  |
| c7i-flex.large | 2    | 4096         | x86_64 |
| m7i-flex.large | 2    | 8192         | x86_64 |
```

**Seçim: `t3.micro`.** Gerekçeler:

- Free Tier uyumlu listede yer almaktadır.
- Listedeki en küçük ve en ucuz x86_64 tipidir. Yeni Free Tier modelinde kullanım kredilerden düştüğü için en küçük tipi seçmek kredinin en az harcanmasını sağlar.
- x86_64 mimarisi, Ubuntu Server 24.04 LTS'nin standart (64-bit x86) imajıyla uyumludur. `t4g` tipleri ARM (arm64) mimarisinde çalıştığı için ARM sürümü bir imaj gerektirir.
- Ödevdeki iş yükü (sunucuyu oluşturup SSH ile erişmek) için 2 vCPU ve 1 GiB bellek yeterlidir.

**Bölge notu:** Ödevde Frankfurt (eu-central-1) istenmektedir. Ancak hesap, yeni AWS deneyimiyle açıldığı için tek bir bölgeye (Europe (Stockholm) eu-north-1) bağlıdır ve diğer bölgelerde kaynak oluşturulamamaktadır. Bu nedenle sunucu, eğitmenin onayıyla eu-north-1 bölgesinde oluşturulmuştur.

### 2.2 Kurulum adımları

1. **AWS Console → EC2 → Launch instance** ekranı açıldı. Hesap yeni AWS deneyiminde tek bölgeye bağlı olduğu için konsolda bölge seçici bulunmaz; bölge projeyle birlikte otomatik olarak `eu-north-1` gelir.
2. **Name and tags:** Sunucu adı `Onur-Kangal` olarak girildi. (Bu değer, sunucuya `Name` anahtarıyla eklenen bir etikettir.)
3. **Application and OS Images (AMI):** Ubuntu → **Ubuntu Server 24.04 LTS (HVM), SSD Volume Type**, mimari **64-bit (x86)** seçildi. Konsol varsayılan olarak daha yeni olan 26.04 LTS sürümünü getirdiği için sürüm elle 24.04 olarak değiştirildi. Ek lisans ücreti olan "Ubuntu Pro" sürümleri seçilmedi.
4. **Instance type:** Free Tier kontrolü sonucunda `t3.micro` seçildi.
5. **Key pair (login):** SSH ile bağlanmak için yeni bir key pair (`onur-kangal-key`, ED25519, `.pem`) oluşturuldu. Özel anahtar dosyası yalnızca yerel bilgisayarda saklanmakta olup hiçbir yerde paylaşılmamıştır.
6. **Network settings:** Yeni bir security group oluşturuldu. Yalnızca **SSH (TCP 22)** trafiğine, yalnızca **My IP** (kullanıcının kendi IP adresi, `/32`) kaynağından izin verildi. HTTP ve HTTPS erişimleri ödevde istenmediği için açılmadı. Böylece en az yetki ilkesine (least privilege) uygun olarak sunucu internetin geri kalanına kapalı tutuldu.
7. **Configure storage:** Kök disk **8 GiB, gp3** olarak bırakıldı. Ek disk veya dosya sistemi (EFS/FSx/S3 Files) eklenmedi.
8. **Advanced details** bölümünde değişiklik yapılmadı ve **Launch instance** ile sunucu başlatıldı.
9. Sunucu durumu `Pending`'den `Running`'e geçti ve durum kontrolleri **3/3 checks passed** oldu.

**AWS CLI ile doğrulama** (salt okunur komutlar):

```
$ aws ec2 describe-instances --region eu-north-1 --instance-ids i-0c57af4c7ace82e02 ...
| AMI   | ami-086cdc5fb4423be9f |
| AZ    | eu-north-1b           |
| Key   | onur-kangal-key       |
| Name  | Onur-Kangal           |
| State | running               |
| Type  | t3.micro              |

$ aws ec2 describe-images --image-ids ami-086cdc5fb4423be9f --query "Images[0].Name"
ubuntu/images/hvm-ssd-gp3/ubuntu-noble-24.04-amd64-server-20261205

$ aws ec2 describe-volumes ...          # kök disk
| DeleteOnTermination | Size | Type |
| True                | 8    | gp3  |

$ aws ec2 describe-security-groups ...  # gelen trafik kuralları
| Cidr         | From | Proto | To |
| x.x.x.x/32   | 22   | tcp   | 22 |
```

_(Not: IP adresi gizlilik nedeniyle maskelenmiştir.)_

### 2.3 Running durumundaki sunucu

EC2 yönetim panelinde `Onur-Kangal` adlı sunucunun **Running** durumu, `t3.micro` tipi ve **3/3 checks passed** durum kontrolü görülmektedir:

![EC2 Instances ekranı: Onur-Kangal sunucusu Running durumunda](images/01-ec2-running.png)

---

## 3. Sunucunuzu Tanıyın

Bu bölümdeki bilgiler, sunucuya SSH ile bağlanılarak doğrudan sunucu üzerinde çalıştırılan komutlarla elde edilmiştir.

**Bağlantı ortamı:** Derste Windows üzerinde Bitvise SSH Client kullanılmıştır. Bu ödevde ise Linux (Fedora) işletim sisteminde, terminalden **OpenSSH** istemcisi (`OpenSSH_10.6p1`) kullanılmıştır. Özel anahtar dosyası `~/.ssh/` klasörüne taşınmış ve izinleri yalnızca sahibinin okuyabileceği şekilde (`chmod 400`) ayarlanmıştır; aksi hâlde OpenSSH, başkaları tarafından okunabilen bir anahtarı güvensiz bularak kullanmayı reddeder.

```bash
chmod 400 ~/.ssh/onur-kangal-key.pem
ssh -i ~/.ssh/onur-kangal-key.pem ubuntu@16.171.27.192
```

İlk bağlantıda sunucunun kimliği (ED25519 host key parmak izi) onaylanarak `~/.ssh/known_hosts` dosyasına kaydedilmiştir. `ubuntu`, Ubuntu AMI'lerinin varsayılan kullanıcı adıdır.

![SSH bağlantısı ve Ubuntu 24.04.5 LTS karşılama ekranı](images/02-ssh-baglanti.png)

### 3.1 Sunucunuz hangi ülkede bulunmaktadır?

Sunucu **İsveç**'te, AWS'nin **Europe (Stockholm) – `eu-north-1`** bölgesinde, bu bölgenin **`eu-north-1b`** Availability Zone'unda bulunmaktadır.

Bilgi, sunucunun içinden **EC2 Instance Metadata Service (IMDS)** sorgulanarak alınmıştır. IMDS, her EC2 sunucusunun içinden `169.254.169.254` adresiyle erişilebilen ve sunucunun kendisi hakkında bilgi veren bir servistir. Sunucuda daha güvenli olan IMDSv2 zorunlu olduğu için önce kısa ömürlü bir token alınmış, sorgular bu token ile yapılmıştır:

```bash
TOKEN=$(curl -s -X PUT http://169.254.169.254/latest/api/token \
  -H "X-aws-ec2-metadata-token-ttl-seconds: 60")
curl -s -H "X-aws-ec2-metadata-token: $TOKEN" \
  http://169.254.169.254/latest/meta-data/placement/region             # eu-north-1
curl -s -H "X-aws-ec2-metadata-token: $TOKEN" \
  http://169.254.169.254/latest/meta-data/placement/availability-zone  # eu-north-1b
```

![IMDS sorgusu: eu-north-1, eu-north-1b](images/03-bolge.png)

### 3.2 Sunucunuzun işlemci (vCPU) sayısı kaçtır?

Sunucunun **2 vCPU**'su vardır. İşlemci modeli **Intel Xeon Platinum 8259CL @ 2.50 GHz**'dir.

```bash
nproc                                      # 2
lscpu | grep -E "Model name|^CPU\(s\)"     # CPU(s): 2, Intel(R) Xeon(R) Platinum 8259CL CPU @ 2.50GHz
```

**vCPU** (virtual CPU), sanal sunucuya ayrılan işlemci iş parçacığıdır. Intel işlemcilerde bir fiziksel çekirdek Hyper-Threading ile iki iş parçacığı çalıştırabildiğinden, `t3.micro`'nun 2 vCPU'su bir fiziksel çekirdeğin iki iş parçacığına karşılık gelir. Ayrıca `t3` ailesi **burstable** (patlamalı) bir tiptir: sürekli tam güçte değil, bir temel performans seviyesinde çalışır ve biriktirdiği CPU kredileriyle kısa süreli olarak daha yüksek performansa çıkabilir.

![nproc ve lscpu çıktısı](images/04-cpu.png)

### 3.3 Sunucunuzun RAM kapasitesi ne kadardır?

`t3.micro` tipine **1 GiB** RAM ayrılmıştır. İşletim sisteminin kullanabildiği toplam bellek **909 MiB** olarak görünmektedir.

```bash
free -h
#        total   used   free   shared  buff/cache  available
# Mem:   909Mi   308Mi  347Mi  2.7Mi   364Mi       600Mi
# Swap:  0B      0B     0B
```

1 GiB = 1024 MiB olduğu hâlde 909 MiB görünmesinin nedeni, çekirdeğin (kernel) açılışta belleğin bir kısmını kendi kodu ve donanım yönetimi için ayırmasıdır; `free` yalnızca kalan, kullanılabilir alanı "total" olarak gösterir. Sunucuda swap (diske taşan sanal bellek) tanımlı değildir.

![free -h çıktısı](images/05-ram.png)

### 3.4 Sunucunuzun disk kapasitesi ne kadardır?

Sunucuya **8 GiB**'lık bir EBS diski (gp3) bağlıdır. Bu diskin işletim sistemine ayrılan kök (`/`) bölümü **7 GiB**'tır; dosya sistemi üzerinde **6.8 GiB** kapasite görünmekte, bunun **2.0 GiB**'ı kullanılmakta ve **4.8 GiB**'ı boş durmaktadır.

```bash
lsblk
# nvme0n1        8G  disk
# ├─nvme0n1p1    7G  part /
# ├─nvme0n1p14   4M  part
# ├─nvme0n1p15 106M  part /boot/efi
# └─nvme0n1p16 913M  part /boot
df -h /
# Filesystem  Size  Used  Avail  Use%  Mounted on
# /dev/root   6.8G  2.0G  4.8G   30%   /
```

- 8 GiB'lık disk dört bölüme (partition) ayrılmıştır: kök dosya sistemi (`/`, 7 GiB), açılış dosyaları (`/boot`, 913 MiB), UEFI açılış bölümü (`/boot/efi`, 106 MiB) ve BIOS ile açılış için küçük bir bölüm (4 MiB).
- `df`'nin 7 GiB yerine 6.8 GiB göstermesi, dosya sisteminin (ext4) kendi yönetim yapıları için yer ayırmasından kaynaklanır.
- EBS diski, `t3` gibi Nitro tabanlı sunucularda işletim sistemine **NVMe** aygıtı (`nvme0n1`) olarak görünür.
- `loop0`–`loop2` aygıtları ayrı diskler değil, Ubuntu'nun snap paketlerinin (örn. `amazon-ssm-agent`) bağlandığı sanal aygıtlardır.

![lsblk ve df -h çıktısı](images/06-disk.png)

### 3.5 Public IP ve Private IP nedir?

- **Public IP (genel IP adresi):** İnternet üzerinde benzersiz olan ve sunucuya internetin herhangi bir yerinden ulaşılmasını sağlayan adrestir. SSH ile sunucuya bu adres üzerinden bağlanılır. EC2'de otomatik atanan public IP kalıcı değildir: sunucu durdurulup (stop) yeniden başlatıldığında değişir. Sabit bir adres gerekiyorsa **Elastic IP** kullanılır.
- **Private IP (özel IP adresi):** Yalnızca sunucunun bulunduğu sanal ağ (VPC) içinde geçerli olan adrestir; internetten doğrudan erişilemez. Aynı VPC'deki kaynaklar (örneğin bir web sunucusu ile veritabanı) birbirleriyle bu adres üzerinden haberleşir. Private IP, sunucu durdurulup başlatılsa da değişmez; yalnızca sunucu silindiğinde (terminate) serbest kalır. Özel adresler RFC 1918 ile ayrılmış aralıklardan verilir: `10.0.0.0/8`, `172.16.0.0/12`, `192.168.0.0/16`.

Bu ödevdeki sunucu için:

| | Adres | Açıklama |
|---|---|---|
| Public IP | `16.171.27.192` | İnternetten erişim (SSH bağlantısı bu adresle yapıldı) |
| Private IP | `172.31.39.208` | Varsayılan VPC'nin (`172.31.0.0/16`) içindeki adres |

Sunucunun içinden yapılan kontrol de bunu doğrulamaktadır: `hostname -I` komutu yalnızca private IP'yi (`172.31.39.208`) gösterirken, sunucunun dış dünyaya hangi adresle çıktığını soran `curl -s https://checkip.amazonaws.com` komutu public IP'yi (`16.171.27.192`) döndürmektedir.

![hostname -I ve checkip çıktısı](images/07-ip.png)

İşletim sisteminin ağ arayüzünde (`ens5`) yalnızca private IP görünür. Public IP sunucunun üzerinde tanımlı değildir; AWS, VPC'nin **Internet Gateway**'i üzerinden public IP'ye gelen trafiği private IP'ye çevirir (NAT).

### 3.6 Stop, Reboot ve Terminate işlemleri arasındaki farklar nelerdir?

| | **Reboot** (yeniden başlatma) | **Stop** (durdurma) | **Terminate** (sonlandırma) |
|---|---|---|---|
| Ne olur? | İşletim sistemi yeniden başlatılır; sunucu aynı fiziksel makinede kalır | Sunucu kapatılır, istenildiğinde **Start** ile yeniden açılabilir | Sunucu **kalıcı olarak silinir**, geri alınamaz |
| Sunucu (işlem) ücreti | Devam eder | Durur | Durur |
| Disk (EBS) ve veriler | Korunur | Korunur, **disk ücreti devam eder** | Kök disk varsayılan olarak silinir (`DeleteOnTermination`) |
| Public IP | Değişmez | Değişir (Elastic IP yoksa) | Serbest bırakılır |
| Private IP | Değişmez | Değişmez | Serbest bırakılır |
| Tipik kullanım | Güncelleme sonrası, takılan bir sunucuyu düzeltmek | Bir süre kullanılmayacak sunucuyu saklamak, instance tipini değiştirmek | Artık ihtiyaç duyulmayan sunucuyu tamamen kaldırmak |

Ek olarak: Stop edilen sunucu tekrar başlatıldığında genellikle farklı bir fiziksel makineye yerleşir. Bu nedenle `t3.micro`'da bulunmayan ama bazı instance tiplerinde olan geçici **instance store** disklerindeki veriler stop veya terminate ile kaybolur; EBS diskindeki veriler ise stop sırasında korunur.

---

## 4. Bonus Soru

**Soru:** Bir mobil uygulamanız var. Bugün 100 kişi, yarın 1 milyon kişi uygulamanızı kullanmaya başladı. Bulut bilişim teknolojileri bu sorunu çözmenize nasıl yardımcı olabilir?

### Sorun: Ne olur?

Kullanıcı sayısı bir günde 10.000 katına çıktığında, 100 kişiye göre kurulmuş altyapı yetersiz kalır: sunucuların işlemci ve belleği dolar, istekler (request) kuyrukta bekler ve zaman aşımına (timeout) uğrar, hata oranı yükselir ve sonunda uygulama çöker. Kendi veri merkezimiz (on-premises) olsaydı yeni donanımı sipariş etmek, kurmak ve devreye almak haftalar sürerdi; kullanıcılar ise o süre boyunca çalışmayan bir uygulamayla karşılaşırdı.

Çözümün anahtarı, uygulamanın **ölçeklenebilir (scalable)** tasarlanması ve kaynakların yük arttıkça **otomatik olarak** büyütülmesidir. Bulut bunu dakikalar içinde ve yalnızca kullanıldığı kadar ödeyerek mümkün kılar.

### Çözüm: Bulut nasıl yardımcı olur?

1. **Yatay ölçeklendirme ve Auto Scaling:** Tek bir sunucuyu büyütmek (dikey ölçeklendirme, *scale up*) bir sınıra dayanır. Bunun yerine aynı uygulamayı çalıştıran sunucu sayısı artırılır (yatay ölçeklendirme, *scale out*). **EC2 Auto Scaling**, örneğin işlemci kullanımı %70'i geçtiğinde otomatik olarak yeni sunucu ekler, yük azaldığında da fazla sunucuları kapatır.

2. **Yük dengeleyici (Load Balancer):** Gelen istekleri sağlıklı sunucular arasında dağıtan **Elastic Load Balancing (ALB)** kullanılır. Mobil uygulama tek bir adrese bağlanır; arkada kaç sunucu çalıştığını bilmesi gerekmez. Yük dengeleyici, arızalanan sunucuya trafik göndermeyi de bırakır.

3. **Sunucusuz (serverless) mimari:** Uygulamanın API'si **AWS Lambda** ve **Amazon API Gateway** ile kurulursa sunucu yönetimine hiç gerek kalmaz; AWS her isteği otomatik olarak karşılar ve 100 istekte de 1 milyon istekte de yalnızca çalışan istek kadar ücret alınır.

4. **Veritabanının ölçeklenmesi:** Sunucular çoğaltılsa bile tek bir veritabanı darboğaz hâline gelebilir. Okuma yükü **Amazon RDS / Aurora okuma kopyaları (read replica)** ile dağıtılabilir veya çok yüksek trafik için otomatik ölçeklenen **Amazon DynamoDB** gibi yönetilen bir NoSQL veritabanı kullanılabilir.

5. **Önbellekleme (cache):** Sık istenen veriler **Amazon ElastiCache** ile bellekte tutulursa veritabanına giden isteklerin büyük kısmı ortadan kalkar ve yanıt süresi kısalır.

6. **Statik içerik ve CDN:** Fotoğraf, video gibi dosyalar sunuculardan alınıp **Amazon S3**'te saklanır ve **Amazon CloudFront** (içerik dağıtım ağı) ile kullanıcıya en yakın noktadan sunulur. Böylece hem sunucuların yükü azalır hem de uygulama dünyanın her yerinde hızlı açılır.

7. **Yüksek erişilebilirlik:** Sunucular ve veritabanı birden fazla **Availability Zone**'a dağıtılarak bir veri merkezindeki arıza durumunda uygulamanın çalışmaya devam etmesi sağlanır. Milyonlarca kullanıcıda birkaç dakikalık kesinti bile büyük kayıptır.

8. **İzleme ve alarm:** **Amazon CloudWatch** ile işlemci kullanımı, istek sayısı, hata oranı ve yanıt süreleri izlenir. Auto Scaling kararları bu metriklere göre verilir; beklenmedik durumlarda ekip alarm ile uyarılır.

9. **Maliyet esnekliği:** Kapasite önceden satın alınmaz. Trafik gündüz yüksek, gece düşükse sistem gece kendini küçültür ve ödenen ücret de düşer. Yani 1 milyon kullanıcıya hizmet verebilen bir altyapı, ilk günden 1 milyon kullanıcı için ödeme yapmadan kurulabilir.

### Özet

Bulut bilişim, "yarın kaç kullanıcı geleceğini" önceden tahmin etme zorunluluğunu ortadan kaldırır. Ölçeklenebilir tasarlanmış bir uygulama, yük dengeleyici ve Auto Scaling ile sunucu sayısını otomatik olarak artırıp azaltır; yönetilen veritabanı, önbellek ve CDN servisleriyle darboğazlar giderilir; birden fazla Availability Zone ile kesintiye karşı dayanıklı hâle gelir. Tüm bunlar donanım satın almadan, dakikalar içinde ve yalnızca kullanıldığı kadar ödenerek yapılır.

---

## Kapanış: Kaynak Temizliği

Ödev kuralları gereği, uygulama tamamlandıktan sonra sunucu sonlandırılmış ve hesapta ücret doğurabilecek kaynak kalmadığı kontrol edilmiştir.

### Yapılan işlemler

- ☑ **Sunucu sonlandırıldı (terminate):** `Onur-Kangal` (`i-0c57af4c7ace82e02`) sunucusu **Instance state → Terminate (delete) instance** ile silindi. İşletim sisteminin düzgün kapanabilmesi için "Skip OS shutdown" seçeneği kullanılmadı.
- ☑ **Disk (EBS):** Kök diskin `DeleteOnTermination` ayarı açık olduğu için disk sunucuyla birlikte otomatik silindi.
- ☑ **Snapshot:** Hesapta snapshot (disk yedeği) bulunmamaktadır.
- ☑ **Elastic IP:** Elastic IP ayrılmamıştır; otomatik atanan public IP sunucuyla birlikte serbest bırakıldı.
- ☑ **Security group:** Sunucu için oluşturulan `launch-wizard-1` silindi. Yalnızca VPC'nin varsayılan (`default`) grubu kalmıştır; bu grup silinemez ve ücretsizdir.
- ☑ **Key pair:** Artık kullanılmayan `onur-kangal-key` anahtar çifti AWS'den silindi.

### Konsoldan kontrol

![Sunucu Terminated durumunda](images/08-terminated.png)

![Volumes: bölgede disk yok](images/09-volumes-bos.png)

![Snapshots: snapshot yok](images/10-snapshots-bos.png)

![Elastic IPs: Elastic IP yok](images/11-elastic-ip-bos.png)

![Security Groups: yalnızca default grup kaldı](images/12-security-groups.png)

![Key pairs: anahtar çifti yok](images/13-key-pairs-bos.png)

### AWS CLI ile doğrulama

```
== Instances (not terminated)       → (boş)
== Terminated instance              → terminated
== Volumes                          → (boş)
== Snapshots (mine)                 → (boş)
== Elastic IPs                      → (boş)
== Security groups                  → default
== Key pairs                        → (boş)
== Network interfaces               → (boş)
== Plan                             → FREE
```

Sonuç olarak `eu-north-1` bölgesinde çalışan veya ücret doğurabilecek hiçbir EC2 kaynağı kalmamıştır. Hesap Free plan üzerinde olduğundan kullanım kredilerden karşılanmakta olup kart tanımlı değildir; yine de kullanılmayan kaynakların silinmesi kredinin boşa harcanmasını önler.
