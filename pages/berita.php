<?php
declare(strict_types=1);

$newsItems = require __DIR__ . '/../data/news.php';
$slug = $_GET['slug'] ?? '';
$news = null;

if (is_string($slug)) {
    foreach ($newsItems as $item) {
        if (isset($item['slug']) && hash_equals((string) $item['slug'], $slug)) {
            $news = $item;
            break;
        }
    }
}

if ($news === null) {
    http_response_code(404);
}

$pageTitle = $news !== null
    ? (string) $news['title'] . ' - Kelurahan Gedong Meneng Baru'
    : 'Berita tidak ditemukan - Kelurahan Gedong Meneng Baru';
$pageDescription = $news !== null
    ? (string) ($news['summary'] ?? 'Berita dan kegiatan Kelurahan Gedong Meneng Baru.')
    : 'Berita yang diminta tidak ditemukan pada situs Kelurahan Gedong Meneng Baru.';
$assetPrefix = '../';
require __DIR__ . '/../components/header.php';
?>
<body>
    <main class="news-detail-main">
        <article class="news-detail">
            <a class="news-back" href="../index.php#berita">&larr; Kembali ke halaman utama</a>
            <?php if ($news !== null): ?>
                <p class="section-kicker">Berita dan Kegiatan</p>
                <h1><?= htmlspecialchars((string) $news['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                <?php if (!empty($news['date']) && strtotime((string) $news['date'])): ?>
                    <time class="news-date" datetime="<?= htmlspecialchars((string) $news['date'], ENT_QUOTES, 'UTF-8') ?>"><?= date('d-m-Y', strtotime((string) $news['date'])) ?></time>
                <?php else: ?>
                    <p class="news-date">Tanggal belum tersedia</p>
                <?php endif; ?>
                <?php if (!empty($news['image'])): ?>
                    <img class="news-detail-image" src="../<?= htmlspecialchars((string) $news['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) ($news['image_alt'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <?php else: ?>
                    <div class="news-detail-image news-image-placeholder" role="img" aria-label="Foto berita belum tersedia">Foto belum tersedia</div>
                <?php endif; ?>
                <div class="news-detail-copy"><p><?= nl2br(htmlspecialchars((string) $news['content'], ENT_QUOTES, 'UTF-8')) ?></p></div>
            <?php else: ?>
                <p class="section-kicker">Berita dan Kegiatan</p>
                <h1>Berita tidak ditemukan</h1>
                <p>Berita yang diminta tidak tersedia.</p>
            <?php endif; ?>
        </article>
    </main>
</body>
</html>
