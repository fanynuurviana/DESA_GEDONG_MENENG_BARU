<?php
declare(strict_types=1);

require_once __DIR__ . '/components/header.php';
?>
<body>
    <?php require __DIR__ . '/components/navbar.php'; ?>

    <main id="main-content" class="site-main">
        <section class="page-section" id="beranda" aria-labelledby="beranda-title">
            <div class="home-content">
                <div class="home-hero">
                    <div class="home-hero-copy">
                        <p class="section-kicker">Kecamatan Rajabasa · Kota Bandar Lampung</p>
                        <h1 id="beranda-title">Kelurahan Gedong Meneng Baru</h1>
                        <p class="home-lead">Selamat datang. Kenali wilayah dan informasi Kelurahan Gedong Meneng Baru melalui situs profil ini.</p>
                        <div class="hero-actions">
                            <a class="button-primary" href="#profil">Lihat Profil</a>
                            <a class="button-secondary" href="#pengenalan-kelurahan">Tentang Kelurahan</a>
                        </div>
                    </div>
                    <figure class="home-hero-art">
                        <img src="assets/images/home-banner.svg" alt="Placeholder foto lingkungan Kelurahan Gedong Meneng Baru; foto terverifikasi belum tersedia." width="720" height="520">
                        <figcaption>Foto lingkungan Kelurahan akan ditampilkan setelah dokumentasi resmi tersedia.</figcaption>
                    </figure>
                </div>

                <div class="home-intro" id="pengenalan-kelurahan" aria-labelledby="home-intro-title">
                    <div>
                        <p class="section-kicker">Pengenalan</p>
                        <h2 id="home-intro-title">Tentang Kelurahan</h2>
                    </div>
                    <p>Kelurahan Gedong Meneng Baru berada di Kecamatan Rajabasa, Kota Bandar Lampung, Provinsi Lampung. Gambaran umum dan karakteristik wilayah akan dilengkapi setelah informasi resmi tersedia.</p>
                </div>
            </div>
        </section>
        <section class="page-section page-section--cream profile-section" id="profil" aria-labelledby="profil-title">
            <div class="section-inner profile-content">
                <header class="profile-heading">
                    <p class="section-kicker">Mengenal wilayah</p>
                    <h2 id="profil-title">Profil Kelurahan</h2>
                    <p>Informasi profil Kelurahan Gedong Meneng Baru. Data yang belum tersedia ditandai agar dapat dilengkapi berdasarkan sumber resmi.</p>
                </header>

                <nav class="profile-subnav" aria-label="Subnavigasi profil">
                    <a href="#profil-sejarah">Sejarah</a>
                    <a href="#profil-visi-misi">Visi dan Misi</a>
                    <a href="#profil-geografis">Geografis</a>
                    <a href="#profil-batas">Batas Wilayah</a>
                </nav>

                <div class="profile-grid">
                    <article class="profile-card" id="profil-sejarah" aria-labelledby="sejarah-title">
                        <p class="section-kicker">01 · Sejarah</p>
                        <h3 id="sejarah-title">Sejarah Singkat</h3>
                        <p class="data-placeholder">Informasi sejarah resmi Kelurahan Gedong Meneng Baru akan ditambahkan setelah sumber dan naskah terverifikasi tersedia.</p>
                    </article>

                    <article class="profile-card" id="profil-visi-misi" aria-labelledby="visi-misi-title">
                        <p class="section-kicker">02 · Arah pembangunan</p>
                        <h3 id="visi-misi-title">Visi dan Misi</h3>
                        <div class="placeholder-pair">
                            <div><h4>Visi</h4><p class="data-placeholder">Visi resmi kelurahan belum tersedia.</p></div>
                            <div><h4>Misi</h4><p class="data-placeholder">Misi resmi kelurahan belum tersedia.</p></div>
                        </div>
                    </article>

                    <article class="profile-card" id="profil-geografis" aria-labelledby="geografis-title">
                        <p class="section-kicker">03 · Kondisi wilayah</p>
                        <h3 id="geografis-title">Kondisi Geografis</h3>
                        <dl class="profile-facts">
                            <div><dt>Kelurahan</dt><dd>Gedong Meneng Baru</dd></div>
                            <div><dt>Kecamatan</dt><dd>Rajabasa</dd></div>
                            <div><dt>Kota</dt><dd>Bandar Lampung</dd></div>
                            <div><dt>Provinsi</dt><dd>Lampung</dd></div>
                            <div><dt>Luas dan koordinat</dt><dd class="data-placeholder">Data resmi belum tersedia.</dd></div>
                        </dl>
                    </article>

                    <article class="profile-card" id="profil-batas" aria-labelledby="batas-title">
                        <p class="section-kicker">04 · Administrasi wilayah</p>
                        <h3 id="batas-title">Letak dan Batas Wilayah</h3>
                        <p>Kelurahan Gedong Meneng Baru berada di Kecamatan Rajabasa, Kota Bandar Lampung, Provinsi Lampung.</p>
                        <dl class="profile-facts boundary-facts">
                            <div><dt>Utara</dt><dd class="data-placeholder">Batas resmi belum tersedia.</dd></div>
                            <div><dt>Timur</dt><dd class="data-placeholder">Batas resmi belum tersedia.</dd></div>
                            <div><dt>Selatan</dt><dd class="data-placeholder">Batas resmi belum tersedia.</dd></div>
                            <div><dt>Barat</dt><dd class="data-placeholder">Batas resmi belum tersedia.</dd></div>
                        </dl>
                    </article>

                    <article class="profile-card profile-card--overview" aria-labelledby="gambaran-title">
                        <p class="section-kicker">Gambaran umum</p>
                        <h3 id="gambaran-title">Tentang Kelurahan Gedong Meneng Baru</h3>
                        <p>Kelurahan Gedong Meneng Baru merupakan bagian dari Kecamatan Rajabasa di Kota Bandar Lampung. Gambaran umum mengenai karakteristik wilayah dan warganya akan dilengkapi setelah informasi resmi tersedia.</p>
                    </article>
                </div>
            </div>
        </section>
        <section class="page-section governance-section" id="pemerintahan" aria-labelledby="pemerintahan-title">
            <div class="section-inner governance-content">
                <header class="governance-heading">
                    <p class="section-kicker">Organisasi wilayah</p>
                    <h2 id="pemerintahan-title">Pemerintahan Kelurahan</h2>
                    <p>Bagian ini akan mengenalkan susunan pemerintahan dan perangkat Kelurahan Gedong Meneng Baru setelah bagan organisasi resmi tersedia.</p>
                </header>

                <div class="org-chart-panel" aria-labelledby="org-chart-title">
                    <div class="org-chart-heading">
                        <div>
                            <h3 id="org-chart-title">Struktur Organisasi</h3>
                            <p class="org-chart-note">Kartu berikut adalah placeholder jabatan. Susunan dan hubungan antarjabatan belum ditetapkan karena bagan resmi belum tersedia.</p>
                        </div>
                        <span class="data-status">Menunggu data resmi</span>
                    </div>

                    <div class="official-role-grid">
                        <article class="official-role-card">
                            <div class="official-photo-placeholder" aria-label="Placeholder foto Lurah">Foto belum tersedia</div>
                            <div><p class="role-label">Jabatan</p><h4>Lurah</h4><p class="official-name">Nama belum tersedia</p></div>
                        </article>
                        <article class="official-role-card">
                            <div class="official-photo-placeholder" aria-label="Placeholder foto Sekretaris Kelurahan">Foto belum tersedia</div>
                            <div><p class="role-label">Jabatan</p><h4>Sekretaris Kelurahan</h4><p class="official-name">Nama belum tersedia</p></div>
                        </article>
                        <article class="official-role-card">
                            <div class="official-photo-placeholder" aria-label="Placeholder foto perangkat Kelurahan">Foto belum tersedia</div>
                            <div><p class="role-label">Jabatan</p><h4>Perangkat Kelurahan</h4><p class="official-name">Daftar jabatan dan nama akan mengikuti struktur resmi.</p></div>
                        </article>
                    </div>
                </div>
            </div>
        </section>
        <section class="page-section page-section--cream potential-section" id="potensi" aria-labelledby="potensi-title">
            <div class="section-inner potential-content">
                <header class="potential-heading">
                    <p class="section-kicker">Jelajahi kategori</p>
                    <h2 id="potensi-title">Potensi Kelurahan</h2>
                    <p>Kategori berikut merupakan kerangka awal untuk pendataan, bukan pernyataan bahwa seluruh potensi tersebut tersedia di Kelurahan Gedong Meneng Baru. Isi akan dilengkapi dan diverifikasi bersama pihak kelurahan berdasarkan data lapangan.</p>
                </header>

                <div class="potential-grid">
                    <article class="potential-card">
                        <div class="potential-photo-placeholder" role="img" aria-label="Foto pertanian belum tersedia">Foto belum tersedia</div>
                        <div class="potential-card-body"><p class="section-kicker">Kategori awal</p><h3>Pertanian</h3><p class="potential-summary">Informasi potensi pertanian akan ditambahkan setelah data lapangan tersedia.</p><details class="potential-details"><summary>Selengkapnya</summary><p>Rincian dan dokumentasi kategori ini menunggu verifikasi data dari pihak kelurahan.</p></details></div>
                    </article>
                    <article class="potential-card">
                        <div class="potential-photo-placeholder" role="img" aria-label="Foto UMKM belum tersedia">Foto belum tersedia</div>
                        <div class="potential-card-body"><p class="section-kicker">Kategori awal</p><h3>UMKM</h3><p class="potential-summary">Informasi UMKM akan ditambahkan setelah data pelaku usaha terverifikasi.</p><details class="potential-details"><summary>Selengkapnya</summary><p>Rincian dan dokumentasi kategori ini menunggu verifikasi data dari pihak kelurahan.</p></details></div>
                    </article>
                    <article class="potential-card">
                        <div class="potential-photo-placeholder" role="img" aria-label="Foto produk lokal belum tersedia">Foto belum tersedia</div>
                        <div class="potential-card-body"><p class="section-kicker">Kategori awal</p><h3>Produk Lokal</h3><p class="potential-summary">Informasi produk lokal akan ditambahkan setelah pendataan tersedia.</p><details class="potential-details"><summary>Selengkapnya</summary><p>Rincian dan dokumentasi kategori ini menunggu verifikasi data dari pihak kelurahan.</p></details></div>
                    </article>
                    <article class="potential-card">
                        <div class="potential-photo-placeholder" role="img" aria-label="Foto pariwisata belum tersedia">Foto belum tersedia</div>
                        <div class="potential-card-body"><p class="section-kicker">Kategori awal</p><h3>Pariwisata</h3><p class="potential-summary">Informasi kategori pariwisata akan ditambahkan setelah data lapangan tersedia.</p><details class="potential-details"><summary>Selengkapnya</summary><p>Rincian dan dokumentasi kategori ini menunggu verifikasi data dari pihak kelurahan.</p></details></div>
                    </article>
                    <article class="potential-card">
                        <div class="potential-photo-placeholder" role="img" aria-label="Foto potensi ekonomi masyarakat belum tersedia">Foto belum tersedia</div>
                        <div class="potential-card-body"><p class="section-kicker">Kategori awal</p><h3>Potensi Ekonomi Masyarakat</h3><p class="potential-summary">Gambaran potensi ekonomi masyarakat menunggu pendataan dan verifikasi.</p><details class="potential-details"><summary>Selengkapnya</summary><p>Rincian dan dokumentasi kategori ini menunggu verifikasi data dari pihak kelurahan.</p></details></div>
                    </article>
                    <article class="potential-card">
                        <div class="potential-photo-placeholder" role="img" aria-label="Foto potensi lainnya belum tersedia">Foto belum tersedia</div>
                        <div class="potential-card-body"><p class="section-kicker">Kategori awal</p><h3>Potensi Lainnya</h3><p class="potential-summary">Kategori terbuka untuk potensi lain yang ditemukan melalui data lapangan.</p><details class="potential-details"><summary>Selengkapnya</summary><p>Kategori dan rinciannya akan ditambahkan setelah potensi lain teridentifikasi dan diverifikasi.</p></details></div>
                    </article>
                </div>
            </div>
        </section>
        <?php
        $newsItems = require __DIR__ . '/data/news.php';
        usort($newsItems, static function (array $left, array $right): int {
            $leftDate = strtotime((string) ($left['date'] ?? '')) ?: 0;
            $rightDate = strtotime((string) ($right['date'] ?? '')) ?: 0;
            return $rightDate <=> $leftDate;
        });
        ?>
        <section class="page-section page-section--cream news-section" id="berita" aria-labelledby="berita-title">
            <div class="section-inner news-content">
                <header class="news-heading">
                    <p class="section-kicker">Kabar wilayah</p>
                    <h2 id="berita-title">Berita dan Kegiatan</h2>
                    <p>Informasi berita dan kegiatan akan ditampilkan setelah konten resmi tersedia.</p>
                </header>
                <div class="news-grid">
                    <?php foreach ($newsItems as $item): ?>
                        <article class="news-card">
                            <?php if (!empty($item['image'])): ?>
                                <img class="news-image" src="<?= htmlspecialchars((string) $item['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) ($item['image_alt'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            <?php else: ?>
                                <div class="news-image-placeholder" role="img" aria-label="Foto berita belum tersedia">Foto belum tersedia</div>
                            <?php endif; ?>
                            <div class="news-card-body">
                                <?php if (!empty($item['date']) && strtotime((string) $item['date'])): ?>
                                    <time class="news-date" datetime="<?= htmlspecialchars((string) $item['date'], ENT_QUOTES, 'UTF-8') ?>"><?= date('d-m-Y', strtotime((string) $item['date'])) ?></time>
                                <?php else: ?>
                                    <p class="news-date">Tanggal belum tersedia</p>
                                <?php endif; ?>
                                <h3><?= htmlspecialchars((string) $item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p class="news-summary"><?= htmlspecialchars((string) $item['summary'], ENT_QUOTES, 'UTF-8') ?></p>
                                <a class="news-more" href="pages/berita.php?slug=<?= rawurlencode((string) $item['slug']) ?>">Selengkapnya</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
        $galleryItems = [
            ['title' => 'Lingkungan Kelurahan', 'caption' => 'Dokumentasi lingkungan menunggu foto resmi.', 'image' => null],
            ['title' => 'Kegiatan Masyarakat', 'caption' => 'Dokumentasi kegiatan masyarakat menunggu foto resmi.', 'image' => null],
            ['title' => 'Kegiatan Pemerintahan', 'caption' => 'Dokumentasi kegiatan pemerintahan menunggu foto resmi.', 'image' => null],
            ['title' => 'Kegiatan Sosial', 'caption' => 'Dokumentasi kegiatan sosial menunggu foto resmi.', 'image' => null],
            ['title' => 'Dokumentasi Lainnya', 'caption' => 'Dokumentasi lain yang relevan dapat ditambahkan setelah tersedia.', 'image' => null],
        ];
        ?>
        <section class="page-section page-section--cream gallery-section" id="galeri" aria-labelledby="galeri-title">
            <div class="section-inner gallery-content">
                <header class="gallery-heading">
                    <p class="section-kicker">Dokumentasi</p>
                    <h2 id="galeri-title">Galeri Kelurahan</h2>
                    <p>Foto kegiatan dan lingkungan akan ditambahkan setelah dokumentasi resmi tersedia.</p>
                </header>
                <div class="gallery-grid">
                    <?php foreach ($galleryItems as $index => $item): ?>
                        <button
                            class="gallery-item"
                            type="button"
                            data-gallery-index="<?= $index ?>"
                            data-gallery-src="<?= htmlspecialchars((string) ($item['image'] ?: 'assets/images/gallery-placeholder.svg'), ENT_QUOTES, 'UTF-8') ?>"
                            data-gallery-alt="<?= htmlspecialchars($item['image'] ? $item['title'] : 'Placeholder dokumentasi: ' . $item['title'] . '. Foto asli belum tersedia.', ENT_QUOTES, 'UTF-8') ?>"
                            data-gallery-caption="<?= htmlspecialchars($item['title'] . ' — ' . $item['caption'], ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <img src="<?= htmlspecialchars((string) ($item['image'] ?: 'assets/images/gallery-placeholder.svg'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['image'] ? $item['title'] : 'Placeholder dokumentasi; foto asli belum tersedia.', ENT_QUOTES, 'UTF-8') ?>" loading="lazy" width="640" height="480">
                            <span class="gallery-item-caption"><strong><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></strong><span><?= htmlspecialchars($item['caption'], ENT_QUOTES, 'UTF-8') ?></span></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <dialog class="gallery-lightbox" id="gallery-lightbox" aria-labelledby="gallery-lightbox-title">
            <div class="lightbox-content">
                <div class="lightbox-toolbar">
                    <h3 id="gallery-lightbox-title">Foto galeri</h3>
                    <button class="lightbox-close" type="button" aria-label="Tutup galeri">Tutup</button>
                </div>
                <figure class="lightbox-figure">
                    <img class="lightbox-image" src="assets/images/gallery-placeholder.svg" alt="">
                    <figcaption class="lightbox-caption"></figcaption>
                </figure>
                <div class="lightbox-navigation" aria-label="Navigasi foto">
                    <button class="lightbox-previous" type="button">Foto sebelumnya</button>
                    <span class="lightbox-position" aria-live="polite"></span>
                    <button class="lightbox-next" type="button">Foto berikutnya</button>
                </div>
            </div>
        </dialog>
        <?php $contactInfo = require __DIR__ . '/data/contact.php'; ?>
        <?php
        $mapEmbedUrl = $contactInfo['google_maps_embed_url'] ?? null;
        $mapEmbedHost = is_string($mapEmbedUrl) ? parse_url($mapEmbedUrl, PHP_URL_HOST) : null;
        $hasTrustedMapEmbed = is_string($mapEmbedUrl)
            && filter_var($mapEmbedUrl, FILTER_VALIDATE_URL)
            && parse_url($mapEmbedUrl, PHP_URL_SCHEME) === 'https'
            && in_array($mapEmbedHost, ['www.google.com', 'maps.google.com'], true);
        ?>
        <section class="page-section contact-section" id="kontak" aria-labelledby="kontak-title">
            <div class="section-inner contact-content">
                <header class="contact-heading">
                    <p class="section-kicker">Hubungi kami</p>
                    <h2 id="kontak-title">Kontak dan Lokasi</h2>
                    <p>Informasi kontak dan lokasi kantor akan diperbarui setelah dikonfirmasi oleh Kelurahan Gedong Meneng Baru.</p>
                </header>
                <div class="contact-grid">
                    <div class="contact-card">
                        <h3>Informasi Kontak</h3>
                        <dl class="contact-list">
                            <div><dt>Alamat kantor</dt><dd><?= htmlspecialchars((string) ($contactInfo['address'] ?? 'Belum dikonfirmasi'), ENT_QUOTES, 'UTF-8') ?></dd></div>
                            <div><dt>Telepon resmi</dt><dd><?= htmlspecialchars((string) ($contactInfo['phone'] ?? 'Belum tersedia'), ENT_QUOTES, 'UTF-8') ?></dd></div>
                            <div><dt>WhatsApp resmi</dt><dd><?= htmlspecialchars((string) ($contactInfo['whatsapp'] ?? 'Belum tersedia'), ENT_QUOTES, 'UTF-8') ?></dd></div>
                            <div><dt>Email resmi</dt><dd><?= htmlspecialchars((string) ($contactInfo['email'] ?? 'Belum tersedia'), ENT_QUOTES, 'UTF-8') ?></dd></div>
                        </dl>
                    </div>
                    <div class="location-card">
                        <h3>Peta Lokasi</h3>
                        <?php if ($hasTrustedMapEmbed): ?>
                            <iframe class="location-map" src="<?= htmlspecialchars($mapEmbedUrl, ENT_QUOTES, 'UTF-8') ?>" title="Peta lokasi resmi Kelurahan Gedong Meneng Baru" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                        <?php else: ?>
                            <div class="location-map-placeholder" role="img" aria-label="Placeholder peta. Titik kantor resmi belum dikonfirmasi.">
                                <span class="map-placeholder-pin" aria-hidden="true">⌖</span>
                                <strong>Peta menunggu konfirmasi</strong>
                                <span>Titik kantor resmi belum tersedia.</span>
                            </div>
                        <?php endif; ?>
                        <p class="map-note">Tombol ini membuka pencarian wilayah di Google Maps. Lokasi kantor yang tepat masih menunggu konfirmasi.</p>
                        <a class="maps-link" href="https://www.google.com/maps/search/?api=1&amp;query=Kelurahan%20Gedong%20Meneng%20Baru%2C%20Kecamatan%20Rajabasa%2C%20Kota%20Bandar%20Lampung" target="_blank" rel="noopener noreferrer">Cari wilayah di Google Maps</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/components/footer.php'; ?>
</body>
</html>
