<?php
$namaWebsite = "Dapoer Warisan Ibu";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapoer Warisan Ibu By Ermi N</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <a href="#beranda" class="brand">
        <span>Dapoer Warisan Ibu</span>
        <small>BY ERMI N.</small>
    </a>

    <nav class="nav-menu">
        <a href="#beranda">Beranda</a>
        <a href="#katalog">Katalog</a>
        <a href="#pricelist">Pricelist</a>
        <a href="#tentang">Tentang</a>
        <a href="#kontak">Kontak</a>
    </nav>
</header>

<main>
    <section class="hero" id="beranda">
        <div class="hero-decoration" aria-hidden="true">
            <svg viewBox="0 0 1600 850" preserveAspectRatio="none"
                 xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="waveBlue" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#FFFFFF" stop-opacity="0"/>
                        <stop offset="1" stop-color="#B9D8F2" stop-opacity=".9"/>
                    </linearGradient>
                </defs>

                <path d="M0 740 C250 640 420 720 650 700
                         C920 670 1050 790 1280 710
                         C1430 660 1510 620 1600 590
                         L1600 850 L0 850Z"
                      fill="url(#waveBlue)"/>

                <path d="M0 780 C280 670 430 750 680 730
                         C960 700 1100 820 1330 750
                         C1450 710 1530 675 1600 650"
                      fill="none" stroke="#FFFFFF" stroke-width="18"
                      opacity=".85"/>

                <path d="M0 820 C270 710 450 790 700 770
                         C970 740 1120 850 1360 790
                         C1480 760 1540 730 1600 710"
                      fill="none" stroke="#A9D0EB" stroke-width="9"
                      opacity=".75"/>

                <g fill="#A9CFE9" opacity=".58">
                    <ellipse cx="75" cy="620" rx="17" ry="65" transform="rotate(-35 75 620)"/>
                    <ellipse cx="120" cy="690" rx="16" ry="58" transform="rotate(55 120 690)"/>
                    <ellipse cx="55" cy="745" rx="15" ry="55" transform="rotate(-55 55 745)"/>
                    <ellipse cx="145" cy="765" rx="15" ry="55" transform="rotate(65 145 765)"/>

                    <ellipse cx="1510" cy="330" rx="17" ry="65" transform="rotate(35 1510 330)"/>
                    <ellipse cx="1465" cy="420" rx="16" ry="60" transform="rotate(-45 1465 420)"/>
                    <ellipse cx="1530" cy="505" rx="17" ry="62" transform="rotate(55 1530 505)"/>
                    <ellipse cx="1450" cy="560" rx="15" ry="58" transform="rotate(-60 1450 560)"/>
                    <ellipse cx="1500" cy="640" rx="16" ry="58" transform="rotate(60 1500 640)"/>
                </g>

                <g fill="none" stroke="#8DBDE0" stroke-width="5"
                   stroke-linecap="round" opacity=".7">
                    <path d="M35 820 Q90 700 110 580"/>
                    <path d="M110 700 Q45 670 25 620"/>
                    <path d="M100 730 Q160 690 175 645"/>
                    <path d="M1480 680 Q1490 510 1550 300"/>
                    <path d="M1500 540 Q1430 490 1420 420"/>
                    <path d="M1510 470 Q1580 420 1590 370"/>
                </g>
            </svg>
        </div>

        <div class="hero-content">
            <span class="eyebrow">SELAMAT DATANG DI</span>
            <h1>Dapoer Warisan Ibu</h1>
            <p class="brand-subtitle">BY ERMI N.</p>
            <p class="tagline">Cita Rasa Tradisi, Kehangatan dari Hati.</p>
            <p class="hero-description">
                Menghadirkan hidangan istimewa dengan cita rasa rumahan
                untuk menemani setiap momen berharga Anda.
            </p>
            <a href="#katalog" class="button-primary">Lihat Katalog</a>
        </div>

        <div class="hero-image">
            <img
                src="assets/images/dapoer-warisan-ibu-logo.webp"
                alt="Hidangan makanan"
            >
        </div>
    </section>

    <section class="introduction" id="tentang">
        <span class="eyebrow">CERITA KAMI</span>
        <h2>Rasa Istimewa dari Dapur Ibu</h2>
        <p>
            Dapoer Warisan Ibu By Ermi N hadir untuk menyajikan
            berbagai pilihan hidangan dengan rasa yang istimewa.
            Setiap sajian dibuat untuk membawa kehangatan dan
            kebahagiaan di setiap kesempatan.
        </p>
    </section>

    <section class="catalog-section" id="katalog">
        <div class="section-heading">
            <span class="eyebrow">PILIHAN HIDANGAN</span>
            <h2>Katalog Makanan</h2>
            <p>Temukan pilihan hidangan favorit Anda.</p>
        </div>

        <div class="menu-grid">

            <article class="menu-card">
                <div class="menu-image">
                    <img src="assets/images/ayam-katsu.webp" alt="Ricebowl Ayam Katsu">
                </div>
                <div class="menu-info">
                    <span class="menu-number">MENU 01</span>
                    <h3>Ricebowl Ayam Katsu</h3>
                    <p class="menu-price">Rp20.000</p>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image">
                    <img src="assets/images/masbojo.webp" alt="Ricebowl Masbojo">
                </div>
                <div class="menu-info">
                    <span class="menu-number">MENU 02</span>
                    <h3>Ricebowl Masbojo</h3>
                    <p class="menu-price">Rp20.000</p>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image">
                    <img src="assets/images/ayam-teriyaki.webp" alt="Ricebowl Ayam Teriyaki">
                </div>
                <div class="menu-info">
                    <span class="menu-number">MENU 03</span>
                    <h3>Ricebowl Ayam Teriyaki</h3>
                    <p class="menu-price">Rp20.000</p>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image">
                    <img src="assets/images/ayam-sambal-matah.webp" alt="Ricebowl Ayam Sambal Matah">
                </div>
                <div class="menu-info">
                    <span class="menu-number">MENU 04</span>
                    <h3>Ricebowl Ayam Sambal Matah</h3>
                    <p class="menu-price">Rp20.000</p>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image">
                    <img src="assets/images/ayam-asam-manis.webp" alt="Ricebowl Ayam Asam Manis">
                </div>
                <div class="menu-info">
                    <span class="menu-number">MENU 05</span>
                    <h3>Ricebowl Ayam Asam Manis</h3>
                    <p class="menu-price">Rp20.000</p>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image">
                    <img src="assets/images/ayam-suwir.webp" alt="Ricebowl Ayam Suwir">
                </div>
                <div class="menu-info">
                    <span class="menu-number">MENU 06</span>
                    <h3>Ricebowl Ayam Suwir</h3>
                    <p class="menu-price">Rp20.000</p>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image">
                    <img src="assets/images/risol-ayam-suwir-pedas.webp" alt="Risol Ayam Suwir Pedas">
                </div>
                <div class="menu-info">
                    <span class="menu-number">MENU 07</span>
                    <h3>Risol Ayam Suwir Pedas</h3>
                    <p class="menu-price">Rp3.000</p>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image">
                    <img src="assets/images/risol-jando.webp" alt="Risol Jando">
                </div>
                <div class="menu-info">
                    <span class="menu-number">MENU 08</span>
                    <h3>Risol Jando</h3>
                    <p class="menu-price">Rp3.000</p>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image">
                    <img src="assets/images/risol-sayur.webp" alt="Risol Sayur">
                </div>
                <div class="menu-info">
                    <span class="menu-number">MENU 09</span>
                    <h3>Risol Sayur</h3>
                    <p class="menu-price">Rp2.500</p>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image">
                    <img src="assets/images/risol-mayo.webp" alt="Risol Mayo">
                </div>
                <div class="menu-info">
                    <span class="menu-number">MENU 10</span>
                    <h3>Risol Mayo</h3>
                    <p class="menu-price">Rp2.500</p>
                </div>
            </article>

        </div>
    </section>

    <section class="pricelist-section" id="pricelist">
        <span class="eyebrow">DAFTAR HARGA</span>
        <h2>Pricelist Paket</h2>
        <p>
            Informasi harga paket berdasarkan jumlah potongan
            (pcs) akan segera tersedia.
        </p>
    </section>

    <section class="order-section" id="kontak">
        <div class="order-content">
            <span class="eyebrow">PESANAN ANDA</span>
            <h2>Kami Menerima Pesanan</h2>
            <p>
                Siapkan momen istimewa Anda bersama hidangan
                dari Dapoer Warisan Ibu.
            </p>
            <p class="order-status">MENERIMA PESANAN</p>
            <a
                href="https://wa.me/6289681745510?text=Halo%20Dapoer%20Warisan%20Ibu,%20saya%20ingin%20bertanya%20dan%20memesan."
                class="whatsapp-button"
                target="_blank"
                rel="noopener noreferrer"
            >
                <span>Hubungi Kami via WhatsApp</span>
                <span class="whatsapp-number">0896 8174 5510</span>
            </a>
        </div>
    </section>
</main>

<footer>
    <h3>Dapoer Warisan Ibu</h3>
    <p>BY ERMI N.</p>
    <p>Cita Rasa Tradisi, Kehangatan dari Hati.</p>
    <small>&copy; <?= date('Y') ?> Dapoer Warisan Ibu. All Rights Reserved.</small>
</footer>

</body>
</html>
