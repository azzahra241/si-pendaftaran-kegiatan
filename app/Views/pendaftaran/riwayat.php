<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Riwayat Pendaftaran - LariKuy<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$pendaftaran = is_array($pendaftaran ?? null) ? $pendaftaran : [];

$formatTanggal = static function (?string $tgl, bool $denganWaktu = false): string {
    if (empty($tgl)) {
        return '-';
    }
    $ts = strtotime($tgl);
    if ($ts === false) {
        return $tgl;
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    $hasil = date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    if ($denganWaktu) {
        $hasil .= ', ' . date('H:i', $ts) . ' WIB';
    }
    return $hasil;
};

$totalSemua      = count($pendaftaran);
$totalAktif      = 0;
$totalHadir      = 0;
$totalDibatalkan = 0;

foreach ($pendaftaran as $item) {
    $st = (string) ($item['status'] ?? '');
    if ($st === 'terdaftar') {
        $totalAktif++;
    } elseif ($st === 'hadir') {
        $totalHadir++;
    } elseif ($st === 'dibatalkan') {
        $totalDibatalkan++;
    }
}

$statusMap = [
    'terdaftar'  => ['label' => 'Terdaftar', 'class' => 'badge-terdaftar'],
    'hadir'      => ['label' => 'Hadir (Race Pack)', 'class' => 'badge-hadir'],
    'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'badge-dibatalkan'],
];
?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold mb-1">Riwayat Pendaftaran</h1>
                <p class="text-body-secondary mb-0 lk-prose">
                    Pantau status pendaftaran, akses nomor BIB, atau batalkan kursi sebelum batas waktu pendaftaran berakhir.
                </p>
            </div>
            <div class="d-grid d-md-block">
                <a href="<?= site_url('/') . '#daftar-event' ?>" class="btn btn-primary px-4">
                    Cari Event Lain
                </a>
            </div>
        </div>

        <?= view('partials/alerts') ?>

        <?php if (empty($pendaftaran)): ?>
            <div class="card p-4 p-md-5 text-center">
                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle bg-mint-soft border border-sage-soft" style="width: 56px; height: 56px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#466E64" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                </div>
                <h2 class="h5 fw-semibold mb-2">Belum ada riwayat pendaftaran</h2>
                <p class="text-body-secondary mx-auto mb-4 lk-prose">
                    Anda belum terdaftar pada kegiatan lari mana pun. Pilih event yang sedang dibuka untuk mendapatkan nomor BIB pertama Anda.
                </p>
                <div>
                    <a href="<?= site_url('/') . '#daftar-event' ?>" class="btn btn-primary px-4">
                        Jelajahi Event Dibuka
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="lk-stat-strip mb-4">
                <div class="row g-0">
                    <div class="col-6 col-md-3 lk-stat-cell p-3 px-md-4">
                        <div class="small text-body-secondary">Total pendaftaran</div>
                        <div class="fs-4 fw-bold lk-tabular mt-1"><?= $totalSemua ?></div>
                    </div>
                    <div class="col-6 col-md-3 lk-stat-cell p-3 px-md-4">
                        <div class="small text-body-secondary">Terdaftar aktif</div>
                        <div class="fs-4 fw-bold lk-tabular mt-1" style="color: var(--lk-sage-700);"><?= $totalAktif ?></div>
                    </div>
                    <div class="col-6 col-md-3 lk-stat-cell p-3 px-md-4">
                        <div class="small text-body-secondary">Sudah ambil race pack</div>
                        <div class="fs-4 fw-bold lk-tabular mt-1" style="color: var(--lk-success-text);"><?= $totalHadir ?></div>
                    </div>
                    <div class="col-6 col-md-3 lk-stat-cell p-3 px-md-4">
                        <div class="small text-body-secondary">Dibatalkan</div>
                        <div class="fs-4 fw-bold lk-tabular mt-1 text-body-secondary"><?= $totalDibatalkan ?></div>
                    </div>
                </div>
            </div>

            <!-- Tampilan kartu khusus layar HP: semua informasi, Nomor BIB, dan tombol aksi langsung terlihat tanpa geser samping -->
            <div class="d-md-none d-grid gap-3">
                <?php foreach ($pendaftaran as $row): ?>
                    <?php
                    $status       = (string) ($row['status'] ?? 'terdaftar');
                    $badge        = $statusMap[$status] ?? ['label' => ucfirst($status), 'class' => 'badge-dibatalkan'];
                    $sebelumBatas = empty($row['batas_daftar']) || strtotime((string) $row['batas_daftar']) >= time();
                    $bisaBatal    = ($status === 'terdaftar') && $sebelumBatas;
                    $bisaDaftarUl = ($status === 'dibatalkan') && $sebelumBatas;
                    ?>
                    <article class="card p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="min-w-0">
                                <h2 class="h6 fw-bold mb-1 text-break">
                                    <a href="<?= site_url('event/' . (int) $row['event_id']) ?>" class="text-decoration-none text-body">
                                        <?= esc((string) ($row['event_nama'] ?? 'Event Lari')) ?>
                                    </a>
                                </h2>
                                <div class="small text-body-secondary text-break">
                                    <?= esc((string) ($row['lokasi'] ?? '-')) ?>
                                </div>
                            </div>
                            <span class="lk-badge <?= esc($badge['class']) ?> flex-shrink-0">
                                <?= esc($badge['label']) ?>
                            </span>
                        </div>

                        <?php if (! empty($row['nama_wali'])): ?>
                            <div class="mt-2">
                                <span class="lk-badge badge-izin-wali">Perlu Surat Izin Wali</span>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between align-items-center border-top border-bottom border-sage-soft py-2 my-3">
                            <div>
                                <div class="small text-body-secondary">Nomor BIB</div>
                                <div class="font-bib fs-4 lh-1 mt-1"><?= esc((string) ($row['no_bib'] ?? '-')) ?></div>
                            </div>
                            <div class="text-end small">
                                <div class="fw-semibold"><?= esc((string) ($row['kategori_nama'] ?? '-')) ?></div>
                                <div class="text-body-secondary">Jersey <?= esc((string) ($row['ukuran_jersey'] ?? '-')) ?></div>
                            </div>
                        </div>

                        <div class="small mb-3">
                            <div class="fw-medium">Tanggal: <?= esc($formatTanggal($row['tanggal_event'] ?? null)) ?></div>
                            <div class="text-body-secondary">Batas daftar: <?= esc($formatTanggal($row['batas_daftar'] ?? null, true)) ?></div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="<?= site_url('tiket/' . (int) $row['id']) ?>" class="btn btn-primary py-2">
                                Lihat Tiket &amp; BIB
                            </a>

                            <?php if ($bisaBatal): ?>
                                <button
                                    type="button"
                                    class="btn btn-outline-danger py-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalBatalPendaftaran"
                                    data-batal-url="<?= esc(site_url('pendaftaran/batal/' . (int) $row['id'])) ?>"
                                    data-event-nama="<?= esc((string) ($row['event_nama'] ?? 'event ini')) ?>"
                                    data-no-bib="<?= esc((string) ($row['no_bib'] ?? '-')) ?>"
                                >
                                    Batalkan Pendaftaran
                                </button>
                            <?php elseif ($bisaDaftarUl): ?>
                                <a href="<?= site_url('event/' . (int) $row['event_id']) ?>" class="btn btn-secondary py-2">
                                    Daftar Lagi
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Tampilan tabel khusus tablet & desktop -->
            <div class="card overflow-hidden d-none d-md-block">
                <div class="table-responsive">
                    <table class="table table-hover table-larikuy">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4">Event &amp; Lokasi</th>
                                <th scope="col">Jadwal</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">No. BIB</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendaftaran as $row): ?>
                                <?php
                                $status       = (string) ($row['status'] ?? 'terdaftar');
                                $badge        = $statusMap[$status] ?? ['label' => ucfirst($status), 'class' => 'badge-dibatalkan'];
                                $sebelumBatas = empty($row['batas_daftar']) || strtotime((string) $row['batas_daftar']) >= time();
                                $bisaBatal    = ($status === 'terdaftar') && $sebelumBatas;
                                $bisaDaftarUl = ($status === 'dibatalkan') && $sebelumBatas;
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold">
                                            <a href="<?= site_url('event/' . (int) $row['event_id']) ?>" class="text-decoration-none text-body">
                                                <?= esc((string) ($row['event_nama'] ?? 'Event Lari')) ?>
                                            </a>
                                        </div>
                                        <div class="small text-body-secondary">
                                            <?= esc((string) ($row['lokasi'] ?? '-')) ?>
                                        </div>
                                        <?php if (! empty($row['nama_wali'])): ?>
                                            <div class="mt-1">
                                                <span class="lk-badge badge-izin-wali">Izin Wali</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="small fw-medium"><?= esc($formatTanggal($row['tanggal_event'] ?? null)) ?></div>
                                        <div class="small text-body-secondary">
                                            Batas: <?= esc($formatTanggal($row['batas_daftar'] ?? null, true)) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold"><?= esc((string) ($row['kategori_nama'] ?? '-')) ?></div>
                                        <div class="small text-body-secondary">
                                            Jersey <?= esc((string) ($row['ukuran_jersey'] ?? '-')) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="font-bib fw-semibold">
                                            <?= esc((string) ($row['no_bib'] ?? '-')) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="lk-badge <?= esc($badge['class']) ?>">
                                            <?= esc($badge['label']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                            <a href="<?= site_url('tiket/' . (int) $row['id']) ?>" class="btn btn-sm btn-outline-primary">
                                                Lihat Tiket
                                            </a>

                                            <?php if ($bisaBatal): ?>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalBatalPendaftaran"
                                                    data-batal-url="<?= esc(site_url('pendaftaran/batal/' . (int) $row['id'])) ?>"
                                                    data-event-nama="<?= esc((string) ($row['event_nama'] ?? 'event ini')) ?>"
                                                    data-no-bib="<?= esc((string) ($row['no_bib'] ?? '-')) ?>"
                                                >
                                                    Batalkan
                                                </button>
                                            <?php elseif ($bisaDaftarUl): ?>
                                                <a href="<?= site_url('event/' . (int) $row['event_id']) ?>" class="btn btn-sm btn-secondary">
                                                    Daftar Lagi
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="small text-body-secondary mt-3 mb-0">
                Status Hadir berarti Anda sudah mengambil paket lomba (race pack). Pembatalan hanya dapat dilakukan sebelum batas waktu pendaftaran berakhir dan selama paket lomba belum diambil.
            </p>
        <?php endif; ?>
    </div>
</section>

<!-- Modal Konfirmasi Pembatalan (Bootstrap 5.3) -->
<div class="modal fade" id="modalBatalPendaftaran" tabindex="-1" aria-labelledby="modalBatalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom border-sage-soft">
                <h2 class="modal-title h5 fw-bold" id="modalBatalLabel">Konfirmasi Pembatalan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">
                    Anda akan membatalkan pendaftaran untuk <strong id="modalBatalEventNama">event ini</strong>
                    (Nomor BIB <span class="font-bib" id="modalBatalNoBib">-</span>).
                </p>
                <p class="small text-body-secondary mb-0">
                    Kursi Anda akan dikembalikan ke kuota kategori. Anda dapat mendaftar kembali selama batas waktu belum berakhir. Jika mendaftar ulang di kategori yang sama, nomor BIB lama Anda akan dipakai kembali; jika pindah kategori, Anda akan mendapat nomor BIB baru.
                </p>
            </div>
            <div class="modal-footer border-top border-sage-soft">
                <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">
                    Kembali
                </button>
                <form id="formBatalPendaftaran" method="post" action="" data-lk-submit-lock="Membatalkan...">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        Ya, Batalkan Pendaftaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('modalBatalPendaftaran');
    if (!modalEl) {
        return;
    }

    var formEl = document.getElementById('formBatalPendaftaran');
    var eventNamaEl = document.getElementById('modalBatalEventNama');
    var noBibEl = document.getElementById('modalBatalNoBib');

    modalEl.addEventListener('show.bs.modal', function (event) {
        var trigger = event.relatedTarget;
        if (!trigger) {
            return;
        }
        formEl.setAttribute('action', trigger.getAttribute('data-batal-url') || '');
        eventNamaEl.textContent = trigger.getAttribute('data-event-nama') || 'event ini';
        noBibEl.textContent = trigger.getAttribute('data-no-bib') || '-';
    });
});
</script>
<?= $this->endSection() ?>
