<?php
$assetPrefix = $assetPrefix ?? '';
$pageTitle = $pageTitle ?? 'Kelurahan Gedong Meneng Baru';
$pageDescription = $pageDescription ?? 'Situs profil Kelurahan Gedong Meneng Baru, Kecamatan Rajabasa, Kota Bandar Lampung.';
$safeAssetPrefix = htmlspecialchars($assetPrefix, ENT_QUOTES, 'UTF-8');
$safePageTitle = htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8');
$safePageDescription = htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= $safePageDescription ?>">
    <meta name="theme-color" content="#183153">
    <title><?= $safePageTitle ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $safeAssetPrefix ?>assets/css/main.css">
    <script src="<?= $safeAssetPrefix ?>assets/js/main.js" defer></script>
</head>
