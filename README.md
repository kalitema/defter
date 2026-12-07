# Defter

Reklamla kazanan blog ve içerik siteleri için hızlı, okunaklı, ücretsiz WordPress teması. Türkçe öncelikli, çeviriye hazır.

![Defter teması: yazı listesi, kenar çubuğu ve koyu mod düğmesi](screenshot.png)

- **Canlı demo:** [demo.kalitema.com/blog](https://demo.kalitema.com/blog/)
- **Tema sayfası:** [kalitema.com/defter](https://kalitema.com/defter/)
- **İndir:** [Releases](https://github.com/kalitema/defter/releases/latest) sayfasındaki `defter-<sürüm>.zip`

## Özellikler

- **Reklam alanları doğru yerlerde:** üst bilgi altı, yazı öncesi ve sonrası, listelerde yazılar arası, yapışkan kenar çubuğu. Her alanın yüksekliği önceden ayrılır, reklam yüklenirken sayfa kaymaz (Core Web Vitals için iyi).
- **Koyu mod:** ziyaretçinin cihaz ayarını izler, istersen üst bilgide açma kapama düğmesi.
- **Renkler:** dört hazır palet ve istediğin vurgu rengi. Bağlantılar okunur kalsın diye renkler otomatik ayarlanır.
- **Üç liste düzeni:** liste, ızgara ve dergi.
- **Okur için:** okuma süresi, "güncellendi" tarihi, okuma çizgisi, yazar kutusu, ilgili yazılar ve içerik haritası. Rank Math ya da Yoast SEO etkinse onların içerik haritasını kullanır.
- **Hafif:** jQuery yok, ikon fontu yok, dış istek yok. Yazı tipleri temayla gelir.

SEO, analiz, paylaşım ve formlar eklentilere bırakılır.

## Kurulum

1. [Releases](https://github.com/kalitema/defter/releases/latest) sayfasından `defter-<sürüm>.zip` dosyasını indir. (Yeşil "Code > Download ZIP" düğmesi değil: o zip'in klasör adı farklı olur.)
2. WordPress panelinde **Görünüm > Temalar > Yeni ekle > Tema yükle** ile zip'i yükle ve etkinleştir.
3. Kurulum rehberi **Görünüm > Defter rehberi** altında.

**Reklam eklemek:** Görünüm > Bileşenler'de "Reklam:" ile başlayan alanlardan birine Özel HTML bileşeni ekle ve reklam kodunu yapıştır. Ayrılan yüksekliği Görünüm > Özelleştir > Defter ayarları > Reklam alanları'ndan ayarla.

**Gereksinimler:** WordPress 6.4 ve üzeri, PHP 7.4 ve üzeri.

**Gizlilik:** Defter veri toplamaz. Açık/koyu tercihi yalnız ziyaretçinin tarayıcısında (localStorage) durur, hiçbir yere gönderilmez.

## Hata ve öneri

[Issues](https://github.com/kalitema/defter/issues) bölümünden yaz.

## Lisans

GPLv2 ya da üzeri. Yazı tipleri (Open Sans, Source Serif 4) SIL Open Font License 1.1, marka ikonları [Simple Icons](https://simpleicons.org/) (CC0). Ayrıntılar `readme.txt` dosyasında.

Defter, [kalitema](https://kalitema.com/)'nın ücretsiz teması. kalitema'da esnaf, e-ticaret ve webmasterlar için sektöre özel Türkçe WordPress temaları var.

---

## English

Defter (Turkish for "notebook") is a fast, reader-friendly, free WordPress blog theme for sites that earn from their content.

- Ad slots below the header, before and after posts, between posts in lists and in a sticky sidebar. Each slot reserves its height, so the page does not jump while ads load.
- Dark mode that follows the visitor's device, four colour palettes plus any accent colour, three post list layouts.
- Reading time, updated date, reading line, author box, related posts, breadcrumbs (Rank Math or Yoast SEO when active).
- No jQuery, no icon fonts, no external requests; fonts are bundled. Turkish first, translation ready.

Download `defter-<version>.zip` from [Releases](https://github.com/kalitema/defter/releases/latest) and upload it under Appearance > Themes > Add New > Upload Theme. Requires WordPress 6.4+ and PHP 7.4+. Licensed under GPLv2 or later.
