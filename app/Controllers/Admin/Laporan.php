<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use App\Models\KategoriLariModel;
use App\Models\PendaftaranModel;
use CodeIgniter\HTTP\ResponseInterface;

class Laporan extends AdminBaseController
{
    private const STATUS_VALID = ['terdaftar', 'hadir', 'dibatalkan'];

    public function index()
    {
        $filter = $this->ambilFilter();

        $eventModel       = new EventModel();
        $kategoriModel    = new KategoriLariModel();
        $pendaftaranModel = new PendaftaranModel();

        $events   = $eventModel->semuaTerbaru();
        $kategori = $filter['event_id'] !== null ? $kategoriModel->byEvent($filter['event_id']) : [];

        return view('admin/laporan/index', [
            'events'        => $events,
            'kategori'      => $kategori,
            'daftarStatus'  => self::STATUS_VALID,
            'filter'        => $filter,
            'rekapEvent'    => $eventModel->daftarDenganRingkasan($filter['event_id']),
            'rekapKategori' => $kategoriModel->rekapLaporan($filter['event_id'], $filter['kategori_id']),
            'rekapJersey'   => $pendaftaranModel->rekapJersey($filter['event_id'], $filter['kategori_id']),
            'detailPeserta' => $pendaftaranModel->filterAdmin(
                $filter['event_id'],
                $filter['kategori_id'],
                $filter['status'] !== '' ? $filter['status'] : null,
                $filter['cari'] !== '' ? $filter['cari'] : null
            ),
        ]);
    }

    public function exportCsv(): ResponseInterface
    {
        $filter = $this->ambilFilter();
        $rows   = (new PendaftaranModel())->filterAdmin(
            $filter['event_id'],
            $filter['kategori_id'],
            $filter['status'] !== '' ? $filter['status'] : null,
            $filter['cari'] !== '' ? $filter['cari'] : null
        );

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
