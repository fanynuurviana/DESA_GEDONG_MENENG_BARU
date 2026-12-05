<?php
if (!isset($contactInfo)) {
    $contactInfo = require __DIR__ . '/../data/contact.php';
}
?>
<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-about">
            <a class="footer-brand" href="#beranda">Kelurahan Gedong Meneng Baru</a>
            <p>Situs profil untuk menyajikan informasi Kelurahan Gedong Meneng Baru, Kecamatan Rajabasa, Kota Bandar Lampung.</p>
        </div>
        <nav class="footer-navigation" aria-label="Navigasi footer">
            <h2>Navigasi</h2>
            <ul>
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#profil">Profil Kelurahan</a></li>
                <li><a href="#pemerintahan">Pemerintahan</a></li>
                <li><a href="#potensi">Potensi Kelurahan</a></li>
                <li><a href="#berita">Berita dan Kegiatan</a></li>
                <li><a href="#galeri">Galeri</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>
        <div class="footer-contact">
            <h2>Kontak</h2>
            <p>Alamat: <?= htmlspecialchars((string) ($contactInfo['address'] ?? 'Belum dikonfirmasi'), ENT_QUOTES, 'UTF-8') ?></p>
            <p>Telepon: <?= htmlspecialchars((string) ($contactInfo['phone'] ?? 'Belum tersedia'), ENT_QUOTES, 'UTF-8') ?></p>
            <p>WhatsApp: <?= htmlspecialchars((string) ($contactInfo['whatsapp'] ?? 'Belum tersedia'), ENT_QUOTES, 'UTF-8') ?></p>
            <p>Email: <?= htmlspecialchars((string) ($contactInfo['email'] ?? 'Belum tersedia'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Kelurahan Gedong Meneng Baru. Hak cipta dilindungi.</p>
    </div>
</footer>
