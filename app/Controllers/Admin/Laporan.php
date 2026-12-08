<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use App\Models\KategoriLariModel;
use CodeIgniter\HTTP\ResponseInterface;

class Laporan extends AdminBaseController
{
    private const STATUS_VALID = ['terdaftar', 'hadir', 'dibatalkan'];
    private const JERSEY_VALID = ['S', 'M', 'L', 'XL', 'XXL'];

    public function index()
    {
        $filter = $this->ambilFilter();

        $eventModel    = new EventModel();
        $kategoriModel = new KategoriLariModel();

        $events   = $eventModel->semuaTerbaru();
        $kategori = [];
        if ($filter['event_id'] !== null) {
            $kategori = $kategoriModel->where('event_id', $filter['event_id'])
                ->orderBy('jarak_km', 'ASC')
                ->findAll();
        }

        return view('admin/laporan/index', [
            'events'        => $events,
            'kategori'      => $kategori,
            'daftarStatus'  => self::STATUS_VALID,
            'filter'        => $filter,
            'rekapEvent'    => $this->queryRekapEvent($filter['event_id']),
            'rekapKategori' => $this->queryRekapKategori($filter['event_id'], $filter['kategori_id']),
            'rekapJersey'   => $this->queryRekapJersey($filter['event_id'], $filter['kategori_id']),
            'detailPeserta' => $this->queryDetailPeserta($filter),
        ]);
    }

    public function exportCsv(): ResponseInterface
    {
        $filter = $this->ambilFilter();
        $rows   = $this->queryDetailPeserta($filter);

        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'No',
            'Event',
            'Tanggal Event',
            'Kategori',
            'Jarak (km)',
            'No BIB',
            'Nama Peserta',
            'Email',
            'No HP',
            'Jenis Kelamin',
            'Tanggal Lahir',
            'Usia',
            'Ukuran Jersey',
            'Kontak Darurat',
            'Telp Darurat',
            'Nama Wali',
            'Status',
            'Waktu Daftar',
            'Waktu Check-in',
        ]);

        foreach ($rows as $index => $row) {
            fputcsv($handle, [
                $index + 1,
                $this->amanCsv($row['event_nama'] ?? ''),
                $this->amanCsv($row['tanggal_event'] ?? ''),
                $this->amanCsv($row['kategori_nama'] ?? ''),
                $row['jarak_km'] ?? '',
                $this->amanCsv((string) ($row['no_bib'] ?? '')),
                $this->amanCsv($row['peserta_nama'] ?? ''),
                $this->amanCsv($row['email'] ?? ''),
                $this->amanCsv($row['no_hp'] ?? ''),
                $this->amanCsv($row['jenis_kelamin'] ?? ''),
                $this->amanCsv($row['tanggal_lahir'] ?? ''),
                $row['usia'] ?? '',
                $this->amanCsv($row['ukuran_jersey'] ?? ''),
                $this->amanCsv($row['kontak_darurat_nama'] ?? ''),
                $this->amanCsv($row['kontak_darurat_telp'] ?? ''),
                $this->amanCsv($row['nama_wali'] ?? ''),
                $this->amanCsv($row['status'] ?? ''),
                $this->amanCsv($row['waktu_daftar'] ?? ''),
                $this->amanCsv($row['waktu_checkin'] ?? ''),
            ]);
        }

        rewind($handle);
        $csvContent = (string) stream_get_contents($handle);
        fclose($handle);

        $suffix   = $filter['event_id'] !== null ? 'event-' . $filter['event_id'] : 'semua-event';
        $filename = sprintf('laporan-peserta-%s-%s.csv', $suffix, date('Ymd-His'));

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate')
            ->setBody($csvContent);
    }

    /**
     * @return array{event_id: ?int, kategori_id: ?int, status: string, cari: string}
     */
    private function ambilFilter(): array
    {
        $status = trim((string) ($this->request->getGet('status') ?? ''));
        if ($status !== '' && ! in_array($status, self::STATUS_VALID, true)) {
            $status = '';
        }

        return [
            'event_id'    => $this->queryInt('event_id'),
            'kategori_id' => $this->queryInt('kategori_id'),
            'status'      => $status,
            'cari'        => trim((string) ($this->request->getGet('cari') ?? '')),
        ];
    }

    private function queryRekapEvent(?int $eventId): array
    {
        $builder = $this->db()->table('event e')
            ->select("
                e.id,
                e.nama,
                e.tanggal_event,
                e.status,
                COALESCE(k.total_kuota, 0) AS total_kuota,
                COUNT(CASE WHEN p.status IN ('terdaftar', 'hadir') THEN 1 END) AS total_aktif,
                COUNT(CASE WHEN p.status = 'terdaftar' THEN 1 END) AS total_terdaftar,
                COUNT(CASE WHEN p.status = 'hadir' THEN 1 END) AS total_hadir,
                COUNT(CASE WHEN p.status = 'dibatalkan' THEN 1 END) AS total_dibatalkan
            ")
            ->join('(SELECT event_id, SUM(kuota) AS total_kuota FROM kategori_lari GROUP BY event_id) k', 'k.event_id = e.id', 'left')
            ->join('pendaftaran p', 'p.event_id = e.id', 'left')
            ->where('e.deleted_at', null);

        if ($eventId !== null) {
            $builder->where('e.id', $eventId);
        }

        $rows = $builder->groupBy('e.id')
            ->orderBy('e.tanggal_event', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$row) {
            $kuota = (int) $row['total_kuota'];
            $aktif = (int) $row['total_aktif'];
            $hadir = (int) $row['total_hadir'];

            $row['total_kuota']      = $kuota;
            $row['total_aktif']      = $aktif;
            $row['total_terdaftar']  = (int) $row['total_terdaftar'];
            $row['total_hadir']      = $hadir;
            $row['total_dibatalkan'] = (int) $row['total_dibatalkan'];
            $row['sisa_kuota']       = max(0, $kuota - $aktif);
            $row['persentase_hadir'] = $aktif > 0 ? round(($hadir / $aktif) * 100, 1) : 0.0;
        }
        unset($row);

        return $rows;
    }

    private function queryRekapKategori(?int $eventId, ?int $kategoriId): array
    {
        $builder = $this->db()->table('kategori_lari kl')
            ->select("
                kl.id,
                kl.event_id,
                e.nama AS event_nama,
                kl.nama AS kategori_nama,
                kl.jarak_km,
                kl.kuota,
                COUNT(CASE WHEN p.status IN ('terdaftar', 'hadir') THEN 1 END) AS terisi,
                COUNT(CASE WHEN p.status = 'terdaftar' THEN 1 END) AS terdaftar,
                COUNT(CASE WHEN p.status = 'hadir' THEN 1 END) AS hadir,
                COUNT(CASE WHEN p.status = 'dibatalkan' THEN 1 END) AS dibatalkan
            ")
            ->join('event e', 'e.id = kl.event_id')
            ->join('pendaftaran p', 'p.kategori_id = kl.id', 'left')
            ->where('e.deleted_at', null);

        if ($eventId !== null) {
            $builder->where('kl.event_id', $eventId);
        }
        if ($kategoriId !== null) {
            $builder->where('kl.id', $kategoriId);
        }

        $rows = $builder->groupBy('kl.id')
            ->orderBy('e.tanggal_event', 'DESC')
            ->orderBy('kl.jarak_km', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$row) {
            $kuota  = (int) $row['kuota'];
            $terisi = (int) $row['terisi'];
            $hadir  = (int) $row['hadir'];

            $row['kuota']            = $kuota;
            $row['terisi']           = $terisi;
            $row['terdaftar']        = (int) $row['terdaftar'];
            $row['hadir']            = $hadir;
            $row['dibatalkan']       = (int) $row['dibatalkan'];
            $row['sisa_kuota']       = max(0, $kuota - $terisi);
            $row['persentase_hadir'] = $terisi > 0 ? round(($hadir / $terisi) * 100, 1) : 0.0;
        }
        unset($row);

        return $rows;
    }

    private function queryRekapJersey(?int $eventId, ?int $kategoriId): array
    {
        $builder = $this->db()->table('pendaftaran p')
            ->select('p.ukuran_jersey, COUNT(*) AS jumlah')
            ->join('event e', 'e.id = p.event_id')
            ->where('e.deleted_at', null)
            ->whereIn('p.status', ['terdaftar', 'hadir']);

        if ($eventId !== null) {
            $builder->where('p.event_id', $eventId);
        }
        if ($kategoriId !== null) {
            $builder->where('p.kategori_id', $kategoriId);
        }

        $hasil = array_fill_keys(self::JERSEY_VALID, 0);
        foreach ($builder->groupBy('p.ukuran_jersey')->get()->getResultArray() as $row) {
            $ukuran = (string) ($row['ukuran_jersey'] ?? '');
            if (array_key_exists($ukuran, $hasil)) {
                $hasil[$ukuran] = (int) $row['jumlah'];
            }
        }

        return $hasil;
    }

    /**
     * @param array{event_id: ?int, kategori_id: ?int, status: string, cari: string} $filter
     */
    private function queryDetailPeserta(array $filter): array
    {
        $builder = $this->db()->table('pendaftaran p')
            ->select(
                'p.*, u.nama AS peserta_nama, u.email, u.no_hp, u.tanggal_lahir, u.jenis_kelamin, '
                . 'e.nama AS event_nama, e.tanggal_event, kl.nama AS kategori_nama, kl.jarak_km'
            )
            ->join('users u', 'u.id = p.user_id')
            ->join('event e', 'e.id = p.event_id')
            ->join('kategori_lari kl', 'kl.id = p.kategori_id')
            ->where('e.deleted_at', null);

        if ($filter['event_id'] !== null) {
            $builder->where('p.event_id', $filter['event_id']);
        }
        if ($filter['kategori_id'] !== null) {
            $builder->where('p.kategori_id', $filter['kategori_id']);
        }
        if ($filter['status'] !== '') {
            $builder->where('p.status', $filter['status']);
        }
        if ($filter['cari'] !== '') {
            $builder->groupStart()
                ->like('u.nama', $filter['cari'])
                ->orLike('u.email', $filter['cari'])
                ->orLike('p.no_bib', $filter['cari'])
                ->groupEnd();
        }

        $rows = $builder->orderBy('e.tanggal_event', 'DESC')
            ->orderBy('kl.jarak_km', 'ASC')
            ->orderBy('p.no_bib', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$row) {
            $row['usia'] = $this->hitungUsia($row['tanggal_lahir'] ?? null, $row['tanggal_event'] ?? null);
        }
        unset($row);

        return $rows;
    }

    /**
     * Lindungi sel CSV dari formula injection di spreadsheet (Excel/LibreOffice).
     */
    private function amanCsv(string $nilai): string
    {
        if ($nilai !== '' && in_array($nilai[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $nilai;
        }

        return $nilai;
    }
}
