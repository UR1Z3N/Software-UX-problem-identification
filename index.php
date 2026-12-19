<?php
declare(strict_types=1);

$files = [
    [
        'name' => 'A-23-356_Imaduddin-Abdul-Hasib_Worksheet8_UXRequirements_Draft.docx',
        'type' => 'DOC',
        'modified' => '18 Des 2026',
        'sortDate' => '2026-12-18',
        'size' => '84 KB',
        'owner' => 'Saya',
        'color' => 'blue',
        'summary' => 'Draf awal kebutuhan UX untuk masalah keterbacaan nama file panjang.',
    ],
    [
        'name' => 'A-23-356_Imaduddin-Abdul-Hasib_Worksheet8_UXRequirements_Revisi-01.pdf',
        'type' => 'PDF',
        'modified' => '18 Des 2026',
        'sortDate' => '2026-12-18',
        'size' => '1,2 MB',
        'owner' => 'Saya',
        'color' => 'red',
        'summary' => 'Revisi pertama worksheet kebutuhan UX.',
    ],
    [
        'name' => 'A-23-356_Imaduddin-Abdul-Hasib_Worksheet8_UXRequirements_Revisi-02.pdf',
        'type' => 'PDF',
        'modified' => '19 Des 2026',
        'sortDate' => '2026-12-19',
        'size' => '1,4 MB',
        'owner' => 'Saya',
        'color' => 'red',
        'summary' => 'Versi revisi kedua worksheet kebutuhan UX.',
    ],
    [
        'name' => 'A-23-356_Imaduddin-Abdul-Hasib_Worksheet8_UXRequirements_Final.pdf',
        'type' => 'PDF',
        'modified' => '17 Des 2026',
        'sortDate' => '2026-12-17',
        'size' => '1,3 MB',
        'owner' => 'Saya',
        'color' => 'red',
        'summary' => 'Versi final sebelumnya; tanggalnya lebih lama dari revisi kedua.',
    ],
    [
        'name' => 'A-23-356_Imaduddin-Abdul-Hasib_Worksheet7_UserJourney_Final.docx',
        'type' => 'DOC',
        'modified' => '15 Des 2026',
        'sortDate' => '2026-12-15',
        'size' => '76 KB',
        'owner' => 'Saya',
        'color' => 'blue',
        'summary' => 'User journey Nara saat mencari versi tugas di Google Drive.',
    ],
    [
        'name' => 'A-23-356_Imaduddin-Abdul-Hasib_Worksheet6_Persona_Final.pdf',
        'type' => 'PDF',
        'modified' => '12 Des 2026',
        'sortDate' => '2026-12-12',
        'size' => '990 KB',
        'owner' => 'Saya',
        'color' => 'red',
        'summary' => 'Persona contoh Nara dan empathy map.',
    ],
    [
        'name' => 'A-23-356_Imaduddin-Abdul-Hasib_InteractionDesign_Notes.txt',
        'type' => 'TXT',
        'modified' => '10 Des 2026',
        'sortDate' => '2026-12-10',
        'size' => '18 KB',
        'owner' => 'Saya',
        'color' => 'gray',
        'summary' => 'Catatan perancangan dan referensi.',
    ],
];

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8fafd">
    <title>Drive — Temukan versi file</title>
    <link rel="stylesheet" href="assets/app.css">
    <script src="assets/app.js" defer></script>
</head>
<body>
    <div class="app-shell">
        <header class="topbar">
            <a class="brand" href="#" aria-label="Drive, beranda">
                <span class="drive-mark" aria-hidden="true"><i></i><b></b><em></em></span>
                <span>Drive</span>
            </a>
            <form class="search" role="search" id="search-form">
                <label class="sr-only" for="file-search">Cari di Drive</label>
                <span class="search-icon" aria-hidden="true"></span>
                <input id="file-search" type="search" placeholder="Cari di Drive" autocomplete="off">
                <button class="search-clear" id="clear-search" type="button" aria-label="Hapus pencarian" hidden>&times;</button>
                <button class="search-submit" type="submit" aria-label="Cari">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg>
                </button>
            </form>
            <div class="top-actions">
                <button class="icon-button help-button" type="button" aria-label="Bantuan" title="Bantuan">?</button>
                <button class="avatar" type="button" aria-label="Akun Imaduddin">I</button>
            </div>
        </header>

        <div class="workspace">
            <aside class="sidebar" aria-label="Navigasi utama">
                <button class="new-button" type="button"><span aria-hidden="true">＋</span> Baru</button>
                <nav>
                    <a href="#" class="nav-link"><span class="nav-icon">⌂</span> Beranda</a>
                    <a href="#" class="nav-link active" aria-current="page"><span class="nav-icon">▱</span> Drive saya</a>
                    <a href="#" class="nav-link"><span class="nav-icon">♧</span> Dibagikan kepada saya</a>
                    <a href="#" class="nav-link"><span class="nav-icon">◷</span> Terbaru</a>
                    <a href="#" class="nav-link"><span class="nav-icon">☆</span> Berbintang</a>
                    <a href="#" class="nav-link"><span class="nav-icon">▤</span> Sampah</a>
                </nav>
                <div class="storage">
                    <div class="storage-label"><span>Penyimpanan</span><span>62%</span></div>
                    <div class="storage-track"><span></span></div>
                    <small>9,3 GB dari 15 GB digunakan</small>
                </div>
            </aside>

            <main class="main-content">
                <div class="breadcrumbs" aria-label="Lokasi folder">
                    <a href="#">Drive saya</a><span aria-hidden="true">›</span>
                    <a href="#">Tugas Kuliah</a><span aria-hidden="true">›</span>
                    <span aria-current="location">Rekayasa Interaksi</span>
                </div>

                <section class="task-card" aria-labelledby="task-title">
                    <div class="task-icon" aria-hidden="true">⌕</div>
                    <div>
                        <p class="eyebrow">SIMULASI PENCARIAN</p>
                        <h1 id="task-title">Temukan versi yang tepat</h1>
                        <p>Cari <strong>Worksheet 8</strong> dengan penanda <strong>Revisi-02</strong>, lalu buka pratinjaunya. Nama lengkap dan akhiran versi tersedia tanpa membuka kandidat satu per satu.</p>
                    </div>
                    <button class="task-dismiss" id="dismiss-task" type="button" aria-label="Tutup petunjuk">×</button>
                </section>

                <div class="folder-heading">
                    <div>
                        <h2>Rekayasa Interaksi</h2>
                        <p class="folder-subtitle">7 file <span class="dot">·</span> Diurutkan berdasarkan nama</p>
                    </div>
                    <div class="view-controls" aria-label="Tampilan file">
                        <button class="view-button selected" type="button" data-view="list" aria-label="Tampilan daftar" aria-pressed="true" title="Tampilan daftar">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h2M9 6h11M4 12h2m3 0h11M4 18h2m3 0h11"></path></svg>
                        </button>
                        <button class="view-button" type="button" data-view="grid" aria-label="Tampilan kisi" aria-pressed="false" title="Tampilan kisi">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1"></rect><rect x="14" y="4" width="6" height="6" rx="1"></rect><rect x="4" y="14" width="6" height="6" rx="1"></rect><rect x="14" y="14" width="6" height="6" rx="1"></rect></svg>
                        </button>
                    </div>
                </div>

                <div class="toolbar">
                    <div class="filter-group" role="group" aria-label="Filter jenis file">
                        <button class="filter-chip active" type="button" data-filter="all" aria-pressed="true">Semua</button>
                        <button class="filter-chip" type="button" data-filter="PDF" aria-pressed="false">PDF</button>
                        <button class="filter-chip" type="button" data-filter="DOC" aria-pressed="false">Dokumen</button>
                        <button class="filter-chip" type="button" data-filter="TXT" aria-pressed="false">Lainnya</button>
                    </div>
                    <label class="sort-control" for="sort-files"><span>Urutkan:</span>
                        <select id="sort-files" aria-label="Urutkan file">
                            <option value="name">Nama</option>
                            <option value="modified">Terakhir diubah</option>
                        </select>
                    </label>
                </div>

                <div class="file-list list-view" id="file-list" role="list" aria-label="Daftar file">
                    <?php foreach ($files as $index => $file): ?>
                        <article class="file-row" role="listitem"
                            data-name="<?= escapeHtml(mb_strtolower($file['name'], 'UTF-8')) ?>"
                            data-type="<?= escapeHtml($file['type']) ?>"
                            data-modified="<?= escapeHtml($file['sortDate']) ?>">
                            <span class="file-type <?= escapeHtml($file['color']) ?>" aria-hidden="true"><?= escapeHtml($file['type']) ?></span>
                            <button class="file-main" type="button" data-open-file="<?= $index ?>" aria-label="Pratinjau <?= escapeHtml($file['name']) ?>">
                                <span class="file-name"><?= escapeHtml($file['name']) ?></span>
                                <span class="file-meta"><?= escapeHtml($file['owner']) ?> <span class="dot">·</span> <?= escapeHtml($file['modified']) ?></span>
                            </button>
                            <span class="file-size"><?= escapeHtml($file['size']) ?></span>
                            <button class="row-menu" type="button" data-open-file="<?= $index ?>" aria-label="Lihat detail <?= escapeHtml($file['name']) ?>">•••</button>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="empty-state" id="empty-state" hidden>
                    <span aria-hidden="true">⌕</span>
                    <h3>File tidak ditemukan</h3>
                    <p>Coba kata kunci atau filter lain.</p>
                    <button class="text-button" id="reset-search" type="button">Hapus pencarian dan filter</button>
                </div>
                <p class="prototype-note"><span class="info-dot" aria-hidden="true">i</span> Prototype lokal dengan data contoh. Tidak terhubung ke akun atau layanan Google Drive.</p>
            </main>
        </div>
    </div>

    <dialog class="preview-dialog" id="file-dialog" aria-labelledby="preview-title">
        <div class="dialog-top">
            <span class="dialog-label" id="dialog-location">Pratinjau file</span>
            <button class="icon-button dialog-close" id="close-dialog" type="button" aria-label="Tutup pratinjau">×</button>
        </div>
        <section id="preview-screen">
            <div class="preview-heading">
                <span class="file-type preview-file-type" id="preview-type" aria-hidden="true"></span>
                <div>
                    <p class="eyebrow">NAMA FILE LENGKAP</p>
                    <h2 id="preview-title"></h2>
                </div>
            </div>
            <div class="version-callout"><span class="check-mark" aria-hidden="true">✓</span><span id="version-hint"></span></div>
            <p class="preview-summary" id="preview-summary"></p>
            <dl class="file-details">
                <div><dt>Dimiliki oleh</dt><dd id="preview-owner"></dd></div>
                <div><dt>Terakhir diubah</dt><dd id="preview-modified"></dd></div>
                <div><dt>Ukuran file</dt><dd id="preview-size"></dd></div>
                <div><dt>Lokasi</dt><dd>Drive saya / Tugas Kuliah / Rekayasa Interaksi</dd></div>
            </dl>
            <div class="dialog-actions">
                <button class="secondary-button" id="close-preview" type="button">Kembali ke daftar</button>
                <button class="primary-button" id="open-document" type="button">Buka file <span aria-hidden="true">↗</span></button>
            </div>
        </section>
        <section id="document-screen" hidden>
            <button class="back-link" id="back-to-preview" type="button">‹ Kembali ke detail file</button>
            <div class="document-placeholder">
                <span class="document-icon" id="document-type"></span>
                <p class="eyebrow">PRATINJAU SIMULASI</p>
                <h2 id="document-title"></h2>
                <p>Konten file tidak dimuat dalam prototype ini. Layar ini menunjukkan tujuan setelah pengguna yakin memilih versi yang benar.</p>
                <span class="document-status"><span aria-hidden="true">✓</span> Versi file teridentifikasi</span>
            </div>
            <div class="dialog-actions">
                <button class="secondary-button" id="return-to-list" type="button">Kembali ke hasil pencarian</button>
            </div>
        </section>
    </dialog>

    <script>
        window.prototypeFiles = <?= json_encode($files, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    </script>
</body>
</html>
