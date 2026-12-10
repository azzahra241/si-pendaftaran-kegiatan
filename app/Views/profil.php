<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Profil Saya - LariKuy<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$user   = is_array($user ?? null) ? $user : [];
$errors = session()->getFlashdata('errors');
$errors = is_array($errors) ? $errors : [];

$namaVal    = (string) old('nama', (string) ($user['nama'] ?? session()->get('nama') ?? ''));
$emailVal   = (string) old('email', (string) ($user['email'] ?? session()->get('email') ?? ''));
$noHpVal    = (string) old('no_hp', (string) ($user['no_hp'] ?? ''));
$genderVal  = (string) old('jenis_kelamin', (string) ($user['jenis_kelamin'] ?? ''));
$tglLahir   = (string) old('tanggal_lahir', (string) ($user['tanggal_lahir'] ?? ''));
$roleLabel  = ((string) ($user['role'] ?? session()->get('role') ?? 'peserta')) === 'admin' ? 'Admin' : 'Peserta';

$words    = preg_split('/\s+/', trim($namaVal !== '' ? $namaVal : 'Peserta')) ?: ['P'];
$initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
if ($initials === '') {
    $initials = 'P';
}

$usiaSekarang = null;
if ($tglLahir !== '') {
    try {
        $usiaSekarang = (new DateTime($tglLahir))->diff(new DateTime('today'))->y;
    } catch (Throwable $e) {
        $usiaSekarang = null;
    }
}
?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="mb-4">
            <h1 class="h2 fw-bold mb-1">Profil Peserta</h1>
            <p class="text-body-secondary mb-0 lk-prose">
                Pastikan identitas dan tanggal lahir terisi benar sebelum mendaftar kegiatan lari.
            </p>
        </div>

        <?= view('partials/alerts') ?>

        <div class="row g-4 align-items-start">
            <div class="col-lg-8 order-2 order-lg-1">
                <div class="card p-4 p-md-4">
                    <form method="post" action="<?= site_url('profil/simpan') ?>" data-lk-submit-lock="Menyimpan..." novalidate>
                        <?= csrf_field() ?>

                        <h2 class="h5 fw-semibold mb-3">Data Diri</h2>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input
                                    type="text"
                                    id="nama"
                                    name="nama"
                                    value="<?= esc($namaVal) ?>"
                                    class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                                    minlength="3"
                                    maxlength="100"
                                    autocomplete="name"
                                    required
                                >
                                <?php if (isset($errors['nama'])): ?>
                                    <div class="invalid-feedback"><?= esc((string) $errors['nama']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Akun</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="<?= esc($emailVal) ?>"
                                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                    readonly
                                    required
                                >
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= esc((string) $errors['email']) ?></div>
                                <?php else: ?>
                                    <div class="form-text">Email tidak dapat diubah karena dipakai untuk masuk ke akun Anda.</div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                                <input
                                    type="tel"
                                    inputmode="tel"
                                    id="no_hp"
                                    name="no_hp"
                                    value="<?= esc($noHpVal) ?>"
                                    class="form-control <?= isset($errors['no_hp']) ? 'is-invalid' : '' ?>"
                                    placeholder="Contoh: 081234567890"
                                    maxlength="20"
                                    autocomplete="tel"
                                    required
                                >
                                <?php if (isset($errors['no_hp'])): ?>
                                    <div class="invalid-feedback"><?= esc((string) $errors['no_hp']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select
                                    id="jenis_kelamin"
                                    name="jenis_kelamin"
                                    class="form-select <?= isset($errors['jenis_kelamin']) ? 'is-invalid' : '' ?>"
                                    required
                                >
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="Laki-laki" <?= $genderVal === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="Perempuan" <?= $genderVal === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                                <?php if (isset($errors['jenis_kelamin'])): ?>
                                    <div class="invalid-feedback"><?= esc((string) $errors['jenis_kelamin']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input
                                    type="date"
                                    id="tanggal_lahir"
                                    name="tanggal_lahir"
                                    value="<?= esc($tglLahir) ?>"
                                    max="<?= date('Y-m-d') ?>"
                                    class="form-control <?= isset($errors['tanggal_lahir']) ? 'is-invalid' : '' ?>"
                                    required
                                >
                                <?php if (isset($errors['tanggal_lahir'])): ?>
                                    <div class="invalid-feedback"><?= esc((string) $errors['tanggal_lahir']) ?></div>
                                <?php else: ?>
                                    <div class="form-text">
                                        Ketuk angka tahun di bagian atas kalender untuk mengganti tahun dengan cepat. Wajib diisi untuk cek usia kategori dan syarat wali (&lt; 17 tahun).
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <hr class="border-sage-soft my-4">

                        <h2 class="h5 fw-semibold mb-1">Ubah Password (Opsional)</h2>
                        <p class="small text-body-secondary mb-3">
                            Biarkan kosong apabila Anda tidak ingin mengganti password saat ini.
                        </p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password Baru</label>
                                <div class="input-group has-validation">
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                        placeholder="Minimal 6 karakter"
                                        minlength="6"
                                        autocomplete="new-password"
                                    >
                                    <button
                                        type="button"
                                        class="btn lk-pass-toggle"
                                        data-lk-toggle-password="password"
                                        aria-pressed="false"
                                    >
                                        Tampilkan
                                    </button>
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="invalid-feedback"><?= esc((string) $errors['password']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-sm-flex mt-4">
                            <button type="submit" class="btn btn-primary px-4 py-2">
                                Simpan Perubahan
                            </button>
                            <a href="<?= site_url('riwayat') ?>" class="btn btn-outline-primary px-4 py-2">
                                Lihat Riwayat Saya
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4 order-1 order-lg-2">
                <div class="card bg-mint-soft border-sage-soft p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="lk-avatar-circle" aria-hidden="true"><?= esc($initials) ?></div>
                        <div class="min-w-0">
                            <div class="fw-bold text-truncate"><?= esc($namaVal !== '' ? $namaVal : 'Peserta') ?></div>
                            <div class="small text-body-secondary text-truncate"><?= esc($emailVal !== '' ? $emailVal : '-') ?></div>
                            <span class="lk-badge badge-dibuka mt-1"><?= esc($roleLabel) ?></span>
                        </div>
                    </div>

                    <hr class="border-sage-soft my-3">

                    <h2 class="lk-section-label mb-2">Kelayakan usia</h2>
                    <?php if ($usiaSekarang === null): ?>
                        <div class="mb-3 small">
                            <div class="fw-semibold mb-1" style="color: var(--lk-warning-text);">Tanggal lahir belum diisi</div>
                            <p class="text-body-secondary mb-0">
                                Lengkapi tanggal lahir pada formulir Data Diri agar Anda dapat mendaftar pada kategori event lari.
                            </p>
                        </div>
                    <?php elseif ($usiaSekarang < 17): ?>
                        <div class="mb-3 small">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                <span class="fw-semibold">Usia saat ini: <?= (int) $usiaSekarang ?> tahun</span>
                                <span class="lk-badge badge-izin-wali">Perlu Wali</span>
                            </div>
                            <p class="text-body-secondary mb-0">
                                Peserta di bawah 17 tahun pada hari pelaksanaan wajib mengisi nama wali saat mendaftar dan membawa surat izin wali saat pengambilan paket lomba (race pack).
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="mb-3 small">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                <span class="fw-semibold">Usia saat ini: <?= (int) $usiaSekarang ?> tahun</span>
                                <span class="lk-badge badge-terdaftar">Mandiri</span>
                            </div>
                            <p class="text-body-secondary mb-0">
                                Data tanggal lahir Anda sudah tercatat. Batas usia tetap dihitung otomatis sesuai tanggal pelaksanaan masing-masing event.
                            </p>
                        </div>
                    <?php endif; ?>

                    <hr class="border-sage-soft my-3">

                    <div class="d-grid gap-2">
                        <a href="<?= site_url('/') . '#daftar-event' ?>" class="btn btn-primary">
                            Lihat Event Dibuka
                        </a>
                        <a href="<?= site_url('riwayat') ?>" class="btn btn-outline-primary">
                            Riwayat Pendaftaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
