<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$activeMenu = 'event';
$adminName  = $adminName ?? (session()->get('nama') ?? 'Az-Zahra');
$isEdit       = ! empty($event['id']);
$kategoriOnly = ! empty($kategoriOnly);
$eventData  = $event ?? [
    'id'            => 0,
    'nama'          => '',
    'status'        => 'dibuka',
    'penyelenggara' => '',
    'lokasi'        => '',
    'tanggal_event' => '',
    'batas_daftar'  => '',
    'deskripsi'     => '',
    'poster'        => '',
];

$eventId             = (int) ($eventData['id'] ?? 0);
$defaultTanggalEvent = ! empty($eventData['tanggal_event']) ? date('Y-m-d\TH:i', strtotime((string) $eventData['tanggal_event'])) : '';
$defaultBatasDaftar  = ! empty($eventData['batas_daftar']) ? date('Y-m-d\TH:i', strtotime((string) $eventData['batas_daftar'])) : '';
$formAction    = $isEdit ? site_url('admin/event/update/' . $eventId) : site_url('admin/event/simpan');
$daftarStatus  = $daftarStatus ?? ['draft', 'dibuka', 'ditutup', 'selesai'];
if (isset($kategori) && is_array($kategori)) {
    $kategoriList = $kategori;
} elseif ($isEdit && $eventId > 0) {
    $kategoriList = (new \App\Models\KategoriLariModel())->withSisaKuota($eventId);
} else {
    $kategoriList = [];
}
$totalKuotaKat = array_sum(array_map(static fn ($k) => (int) ($k['kuota'] ?? 0), $kategoriList));
?>

<!-- Top Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1"><?= $kategoriOnly ? 'Kelola Kategori Lari' : 'Form Event &amp; Kategori' ?></h1>
        <p class="text-secondary small mb-0">
            <?php if ($kategoriOnly): ?>
                Atur kategori jarak, kuota peserta, dan nomor BIB untuk event <strong><?= esc($eventData['nama'] ?? '') ?></strong>
            <?php else: ?>
                Atur detail acara lari beserta kategori jarak, kuota, dan nomor BIB
            <?php endif; ?>
        </p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="lk-admin-pill"><?= esc($adminName) ?> &middot; Panitia</span>
        <a href="<?= site_url('admin/event') ?>" class="btn btn-outline-secondary btn-sm fw-semibold">
            &larr; Kembali ke Daftar Event
        </a>
    </div>
</div>

<?php if (! $kategoriOnly): ?>
<!-- Card 1: Detail Event -->
<div class="card lk-admin-card mb-4 shadow-sm">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
            <h2 class="h6 fw-bold text-dark mb-0">Detail Event</h2>
            <span class="text-dark fw-bold" style="font-size: 0.78rem;">Kolom bertanda * wajib diisi</span>
        </div>

        <form action="<?= $formAction ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label for="nama" class="form-label small fw-semibold">Nama Event *</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-control"
                        value="<?= old('nama', $eventData['nama'] ?? '') ?>"
                        placeholder="Contoh: LariKuy Fun Run 2026"
                        required
                    >
                </div>

                <div class="col-12 col-md-6">
                    <label for="status" class="form-label small fw-semibold">Status Event *</label>
                    <select id="status" name="status" class="form-select" required>
                        <?php foreach ($daftarStatus as $st): ?>
                            <option value="<?= esc($st) ?>" <?= old('status', $eventData['status'] ?? 'dibuka') === $st ? 'selected' : '' ?>>
                                <?= esc(ucfirst($st)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label for="penyelenggara" class="form-label small fw-semibold">Penyelenggara *</label>
                    <input
                        type="text"
                        id="penyelenggara"
                        name="penyelenggara"
                        class="form-control"
                        value="<?= old('penyelenggara', $eventData['penyelenggara'] ?? '') ?>"
                        placeholder="Contoh: Komunitas LariKuy"
                        required
                    >
                </div>

                <div class="col-12 col-md-6">
                    <label for="lokasi" class="form-label small fw-semibold">Lokasi *</label>
                    <input
                        type="text"
                        id="lokasi"
                        name="lokasi"
                        class="form-control"
                        value="<?= old('lokasi', $eventData['lokasi'] ?? '') ?>"
                        placeholder="Contoh: Lapangan Gasibu, Bandung"
                        required
                    >
                </div>

                <div class="col-12 col-md-6">
                    <label for="tanggal_event" class="form-label small fw-semibold">Tanggal Event *</label>
                    <input
                        type="datetime-local"
                        id="tanggal_event"
                        name="tanggal_event"
                        class="form-control"
                        value="<?= old('tanggal_event', $defaultTanggalEvent) ?>"
                        required
                    >
                </div>

                <div class="col-12 col-md-6">
                    <label for="batas_daftar" class="form-label small fw-semibold">Batas Pendaftaran *</label>
                    <input
                        type="datetime-local"
                        id="batas_daftar"
                        name="batas_daftar"
                        class="form-control"
                        value="<?= old('batas_daftar', $defaultBatasDaftar) ?>"
                        required
                    >
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label small fw-semibold">Deskripsi Event (Opsional)</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control" placeholder="Tuliskan deskripsi singkat event, rute, atau info pengambilan race pack..."><?= old('deskripsi', $eventData['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="col-12 col-md-8">
                    <label for="poster" class="form-label small fw-semibold">Poster Event</label>
                    <input type="file" id="poster" name="poster" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <div class="form-text">Format JPG, PNG, atau WEBP &middot; Maksimal 2MB</div>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold">Preview Poster</label>
                    <?php
                    $posterVal    = trim((string) ($eventData['poster'] ?? ''));
                    $hasPosterImg = $isEdit && $posterVal !== '' && $posterVal !== 'poster-funrun-2026.webp';
                    $posterUrl    = $hasPosterImg ? base_url($posterVal) : '';
                    ?>
                    <div id="posterPreviewBox" class="lk-poster-preview p-2 text-center overflow-hidden">
                        <img
                            id="posterPreviewImg"
                            src="<?= esc($posterUrl) ?>"
                            alt="Preview poster event"
                            class="img-fluid rounded <?= $hasPosterImg ? '' : 'd-none' ?>"
                            style="max-height: 160px; object-fit: cover;"
                        >
                        <span id="posterPreviewEmpty" class="<?= $hasPosterImg ? 'd-none' : '' ?>">
                            <?= $posterVal !== '' ? esc($posterVal) : 'Belum ada poster dipilih' ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="<?= site_url('admin/event') ?>" class="btn btn-outline-secondary fw-semibold">Batal</a>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan Event</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if (! $isEdit): ?>
    <div class="alert alert-light border lk-admin-card mb-0 small text-secondary">
        Simpan <strong>Detail Event</strong> terlebih dahulu untuk menambahkan dan mengelola kategori lari.
    </div>
<?php else: ?>
<!-- Card 2: Tambah / Edit Kategori -->
<div class="card lk-admin-card mb-4 shadow-sm">
    <div class="card-body p-3 p-md-4">
        <h2 class="h6 fw-bold text-dark mb-3">Tambah / Edit Kategori</h2>

        <form action="<?= site_url('admin/event/' . $eventId . '/kategori/simpan') ?>" method="post">
            <?= csrf_field() ?>

            <div class="row g-3 mb-3">
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="kat_nama" class="form-label small fw-semibold">Nama Kategori *</label>
                    <input type="text" id="kat_nama" name="nama" class="form-control" value="5KM" required>
                </div>

                <div class="col-6 col-sm-6 col-lg-2">
                    <label for="jarak_km" class="form-label small fw-semibold">Jarak (KM) *</label>
                    <input type="number" step="0.1" id="jarak_km" name="jarak_km" class="form-control" value="5" required>
                </div>

                <div class="col-6 col-sm-4 col-lg-2">
                    <label for="kuota" class="form-label small fw-semibold">Kuota Peserta *</label>
                    <input type="number" id="kuota" name="kuota" class="form-control" value="300" required>
                </div>

                <div class="col-6 col-sm-4 col-lg-2">
                    <label for="usia_min" class="form-label small fw-semibold">Usia Minimal (Tahun) *</label>
                    <input type="number" id="usia_min" name="usia_min" class="form-control" value="12" required>
                </div>

                <div class="col-6 col-sm-4 col-lg-3">
                    <label for="bib_awal" class="form-label small fw-semibold">Nomor BIB Awal *</label>
                    <input type="number" id="bib_awal" name="bib_awal" class="form-control" value="1001" required>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="small text-secondary">
                    Rentang BIB otomatis: 1001 &ndash; 1300 (tidak boleh bentrok antar kategori)
                </span>
                <button type="submit" class="btn btn-primary fw-semibold">+ Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- Card 3: Kategori Terdaftar -->
<div class="card lk-admin-card shadow-sm">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h2 class="h6 fw-bold text-dark mb-0">Kategori Terdaftar</h2>
            <span class="small text-secondary fw-semibold">
                <?= count($kategoriList) ?> Kategori &middot; Total <?= esc($totalKuotaKat) ?> Kuota
            </span>
        </div>

        <div class="table-responsive border rounded-3">
            <table class="table table-hover mb-0 lk-admin-table">
                <thead>
                    <tr>
                        <th class="ps-3">Kategori</th>
                        <th>Jarak</th>
                        <th>Kuota (Terisi)</th>
                        <th>Min. Usia</th>
                        <th>Rentang BIB</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($kategoriList === []): ?>
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">
                                Belum ada kategori lari terdaftar untuk event ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($kategoriList as $kat): ?>
                            <?php
                            $bibAwal  = (int) ($kat['bib_awal'] ?? 1001);
                            $kuota    = (int) ($kat['kuota'] ?? 0);
                            $terisi   = (int) ($kat['terisi'] ?? 0);
                            $bibAkhir = $bibAwal + max(0, $kuota - 1);
                            ?>
                            <tr>
                                <td class="ps-3 fw-bold"><?= esc($kat['nama']) ?></td>
                                <td><?= esc((float) ($kat['jarak_km'] ?? 0)) ?> KM</td>
                                <td class="fw-semibold"><?= esc($terisi) ?> / <?= esc($kuota) ?></td>
                                <td><?= esc($kat['usia_min'] ?? 0) ?> thn</td>
                                <td class="font-monospace fw-semibold text-primary"><?= esc($bibAwal) ?> &ndash; <?= esc($bibAkhir) ?></td>
                                <td class="text-end pe-3">
                                    <a href="<?= site_url('admin/kategori/edit/' . ($kat['id'] ?? 1)) ?>" class="text-decoration-none fw-semibold small text-primary me-2">Edit</a>
                                    <button
                                        type="button"
                                        class="btn btn-link btn-sm p-0 text-danger text-decoration-none fw-semibold"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalAdminHapusKategori"
                                        data-hapus-url="<?= esc(site_url('admin/kategori/hapus/' . ($kat['id'] ?? 1))) ?>"
                                        data-kategori-nama="<?= esc($kat['nama']) ?>"
                                    >
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Konfirmasi Hapus Kategori (Bootstrap 5.3) -->
<div class="modal fade" id="modalAdminHapusKategori" tabindex="-1" aria-labelledby="modalAdminHapusKategoriLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h2 class="modal-title h5 fw-bold" id="modalAdminHapusKategoriLabel">Konfirmasi Hapus Kategori</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">
                    Anda akan menghapus kategori <strong id="modalAdminHapusKatNama">-</strong> dari event ini.
                </p>
                <p class="small text-secondary mb-0">
                    Aksi ini tidak dapat dibatalkan. Pastikan belum ada pendaftaran aktif pada kategori tersebut.
                </p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="formAdminHapusKategori" method="post" action="">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger fw-semibold">Ya, Hapus Kategori</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('modalAdminHapusKategori');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('formAdminHapusKategori').action = btn.getAttribute('data-hapus-url') || '';
            document.getElementById('modalAdminHapusKatNama').textContent = btn.getAttribute('data-kategori-nama') || '-';
        });
    }

    var posterInput = document.getElementById('poster');
    var previewImg = document.getElementById('posterPreviewImg');
    var previewEmpty = document.getElementById('posterPreviewEmpty');
    if (posterInput && previewImg && previewEmpty) {
        var initialSrc = previewImg.getAttribute('src') || '';
        posterInput.addEventListener('change', function () {
            var file = this.files && this.files[0];
            if (file && file.type && file.type.indexOf('image/') === 0) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('d-none');
                    previewEmpty.classList.add('d-none');
                };
                reader.readAsDataURL(file);
            } else if (initialSrc !== '') {
                previewImg.src = initialSrc;
                previewImg.classList.remove('d-none');
                previewEmpty.classList.add('d-none');
            } else {
                previewImg.src = '';
                previewImg.classList.add('d-none');
                previewEmpty.classList.remove('d-none');
            }
        });
    }
});
</script>

<?= $this->endSection() ?>
