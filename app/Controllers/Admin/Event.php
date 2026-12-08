<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use App\Models\KategoriLariModel;

class Event extends AdminBaseController
{
    private const STATUS_VALID = ['draft', 'dibuka', 'ditutup', 'selesai'];
    private const POSTER_DIR   = 'uploads/poster';

    protected EventModel $eventModel;

    public function __construct()
    {
        $this->eventModel = new EventModel();
    }

    public function index()
    {
        $status = trim((string) ($this->request->getGet('status') ?? ''));
        $cari   = trim((string) ($this->request->getGet('cari') ?? ''));

        $builder = $this->db()->table('event e')
            ->select("
                e.*,
                COALESCE(k.jumlah_kategori, 0) AS jumlah_kategori,
                COALESCE(k.total_kuota, 0) AS total_kuota,
                COUNT(CASE WHEN p.status IN ('terdaftar', 'hadir') THEN 1 END) AS total_terisi
            ")
            ->join(
                '(SELECT event_id, COUNT(*) AS jumlah_kategori, SUM(kuota) AS total_kuota FROM kategori_lari GROUP BY event_id) k',
                'k.event_id = e.id',
                'left'
            )
            ->join('pendaftaran p', 'p.event_id = e.id', 'left')
            ->where('e.deleted_at', null);

        if ($status !== '' && in_array($status, self::STATUS_VALID, true)) {
            $builder->where('e.status', $status);
        }

        if ($cari !== '') {
            $builder->groupStart()
                ->like('e.nama', $cari)
                ->orLike('e.penyelenggara', $cari)
                ->orLike('e.lokasi', $cari)
                ->groupEnd();
        }

        $events = $builder->groupBy('e.id')
            ->orderBy('e.tanggal_event', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/event/index', [
            'events' => $events,
            'filter' => [
                'status' => $status,
                'cari'   => $cari,
            ],
            'daftarStatus' => self::STATUS_VALID,
        ]);
    }

    public function tambah()
    {
        return view('admin/event/tambah', [
            'daftarStatus' => self::STATUS_VALID,
        ]);
    }

    public function simpan()
    {
        $adminId = $this->currentAdminId();
        if ($adminId <= 0) {
            return redirect()->to('/login')->with('error', 'Sesi admin tidak valid. Silakan login kembali.');
        }

        $rules = $this->aturanValidasi();
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tanggal = $this->parseTanggalInput();
        if (! $tanggal['ok']) {
            return redirect()->back()->withInput()->with('error', $tanggal['pesan']);
        }

        $nama = trim((string) $this->request->getPost('nama'));
        if ($this->duplikatNamaTanggal($nama, $tanggal['tanggal_event'])) {
            return redirect()->back()->withInput()->with('error', 'Event dengan nama dan tanggal yang sama sudah terdaftar.');
        }

        $posterPath = $this->simpanPoster();
        if ($posterPath === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengunggah file poster.');
        }

        $eventId = $this->eventModel->insert([
            'nama'          => $nama,
            'penyelenggara' => trim((string) $this->request->getPost('penyelenggara')),
            'deskripsi'     => trim((string) $this->request->getPost('deskripsi')),
            'lokasi'        => trim((string) $this->request->getPost('lokasi')),
            'tanggal_event' => $tanggal['tanggal_event'],
            'batas_daftar'  => $tanggal['batas_daftar'],
            'poster'        => $posterPath,
            'status'        => (string) $this->request->getPost('status'),
            'created_by'    => $adminId,
        ]);

        if ($eventId === false) {
            $this->hapusFilePoster($posterPath);
            return redirect()->back()->withInput()->with('error', 'Event gagal disimpan.');
        }

        return redirect()->to('/admin/event/detail/' . $eventId)->with('success', 'Event berhasil ditambahkan.');
    }

    public function detail(int $id)
    {
        $event = $this->eventModel->find($id);
        if (! $event) {
            return redirect()->to('/admin/event')->with('error', 'Event tidak ditemukan.');
        }

        $kategori = (new KategoriLariModel())->withSisaKuota($id);

        return view('admin/event/detail', [
            'event'    => $event,
            'kategori' => $kategori,
        ]);
    }

    public function edit(int $id)
    {
        $event = $this->eventModel->find($id);
        if (! $event) {
            return redirect()->to('/admin/event')->with('error', 'Event tidak ditemukan.');
        }

        return view('admin/event/edit', [
            'event'        => $event,
            'daftarStatus' => self::STATUS_VALID,
        ]);
    }

    public function update(int $id)
    {
        $event = $this->eventModel->find($id);
        if (! $event) {
            return redirect()->to('/admin/event')->with('error', 'Event tidak ditemukan.');
        }

        $rules = $this->aturanValidasi();
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tanggal = $this->parseTanggalInput();
        if (! $tanggal['ok']) {
            return redirect()->back()->withInput()->with('error', $tanggal['pesan']);
        }

        $nama = trim((string) $this->request->getPost('nama'));
        if ($this->duplikatNamaTanggal($nama, $tanggal['tanggal_event'], $id)) {
            return redirect()->back()->withInput()->with('error', 'Event lain dengan nama dan tanggal yang sama sudah ada.');
        }

        $posterPath = $event['poster'] ?? null;
        $posterBaru = $this->simpanPoster();
        if ($posterBaru === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengunggah file poster.');
        }

        if ($posterBaru !== null) {
            $this->hapusFilePoster($posterPath);
            $posterPath = $posterBaru;
        } elseif ($this->request->getPost('hapus_poster') === '1') {
            $this->hapusFilePoster($posterPath);
            $posterPath = null;
        }

        $berhasil = $this->eventModel->update($id, [
            'nama'          => trim((string) $this->request->getPost('nama')),
            'penyelenggara' => trim((string) $this->request->getPost('penyelenggara')),
            'deskripsi'     => trim((string) $this->request->getPost('deskripsi')),
            'lokasi'        => trim((string) $this->request->getPost('lokasi')),
            'tanggal_event' => $tanggal['tanggal_event'],
            'batas_daftar'  => $tanggal['batas_daftar'],
            'poster'        => $posterPath,
            'status'        => (string) $this->request->getPost('status'),
        ]);

        if (! $berhasil) {
            return redirect()->back()->withInput()->with('error', 'Event gagal diperbarui.');
        }

        return redirect()->to('/admin/event/detail/' . $id)->with('success', 'Data event berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $event = $this->eventModel->find($id);
        if (! $event) {
            return redirect()->to('/admin/event')->with('error', 'Event tidak ditemukan.');
        }

        $this->eventModel->delete($id);

        return redirect()->to('/admin/event')->with('success', 'Event berhasil dihapus.');
    }

    private function aturanValidasi(): array
    {
        $rules = [
            'nama'          => 'required|min_length[3]|max_length[150]',
            'penyelenggara' => 'required|max_length[100]',
            'deskripsi'     => 'permit_empty',
            'lokasi'        => 'required|max_length[150]',
            'tanggal_event' => 'required',
            'batas_daftar'  => 'required',
            'status'        => 'required|in_list[' . implode(',', self::STATUS_VALID) . ']',
        ];

        $file = $this->request->getFile('poster');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['poster'] = 'uploaded[poster]|is_image[poster]|max_size[poster,2048]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]';
        }

        return $rules;
    }

    /**
     * Validasi dan normalisasi tanggal_event & batas_daftar.
     *
     * @return array{ok: bool, pesan?: string, tanggal_event?: string, batas_daftar?: string}
     */
    private function parseTanggalInput(): array
    {
        $rawEvent = trim((string) $this->request->getPost('tanggal_event'));
        $rawBatas = trim((string) $this->request->getPost('batas_daftar'));

        $tanggalEventNorm = $this->normalisasiDatetime($rawEvent, false);
        $batasDaftarNorm  = $this->normalisasiDatetime($rawBatas, true);

        if ($tanggalEventNorm === null || $batasDaftarNorm === null) {
            return ['ok' => false, 'pesan' => 'Format tanggal event atau batas pendaftaran tidak valid.'];
        }

        // Jika input tanggal_event hanya berupa YYYY-MM-DD, izinkan batas daftar hingga akhir hari tersebut dan simpan sebagai DATETIME.
        $isDateOnlyEvent = (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawEvent);
        $batasPembanding = $isDateOnlyEvent ? $rawEvent . ' 23:59:59' : $tanggalEventNorm;

        if (strtotime($batasDaftarNorm) > strtotime($batasPembanding)) {
            return ['ok' => false, 'pesan' => 'Batas pendaftaran tidak boleh melebihi tanggal event.'];
        }

        return [
            'ok'            => true,
            'tanggal_event' => $tanggalEventNorm,
            'batas_daftar'  => $batasDaftarNorm,
        ];
    }

    private function duplikatNamaTanggal(string $nama, string $tanggalEvent, ?int $kecualiId = null): bool
    {
        $builder = $this->db()->table('event')
            ->where('nama', $nama)
            ->where('tanggal_event', $tanggalEvent);

        if ($kecualiId !== null) {
            $builder->where('id !=', $kecualiId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Simpan file poster ke public/uploads/poster. Mengembalikan null jika tidak ada file, false jika gagal.
     */
    private function simpanPoster(): string|false|null
    {
        $file = $this->request->getFile('poster');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (! $file->isValid() || $file->hasMoved()) {
            return false;
        }

        $targetDir = FCPATH . self::POSTER_DIR;
        if (! is_dir($targetDir) && ! mkdir($targetDir, 0755, true) && ! is_dir($targetDir)) {
            return false;
        }

        $namaBaru = $file->getRandomName();
        $file->move($targetDir, $namaBaru);

        return self::POSTER_DIR . '/' . $namaBaru;
    }

    private function hapusFilePoster(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $baseDir  = realpath(FCPATH . self::POSTER_DIR);
        $fullPath = realpath(FCPATH . ltrim($relativePath, '/\\'));

        if ($baseDir !== false && $fullPath !== false && str_starts_with($fullPath, $baseDir) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
