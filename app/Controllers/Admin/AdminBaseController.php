<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Database\BaseConnection;
use DateTime;

abstract class AdminBaseController extends BaseController
{
    /**
     * Ambil ID admin yang sedang login dari session (kompatibel dengan key `id` atau `user_id`).
     */
    protected function currentAdminId(): int
    {
        return (int) (session()->get('id') ?? session()->get('user_id') ?? 0);
    }

    protected function db(): BaseConnection
    {
        return db_connect();
    }

    /**
     * Hitung usia peserta pada tanggal event.
     */
    protected function hitungUsia(?string $tanggalLahir, ?string $tanggalEvent): ?int
    {
        if (empty($tanggalLahir) || empty($tanggalEvent)) {
            return null;
        }

        try {
            return (new DateTime($tanggalLahir))->diff(new DateTime($tanggalEvent))->y;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Normalisasi input tanggal/datetime dari form HTML (termasuk format datetime-local).
     */
    protected function normalisasiDatetime(?string $nilai, bool $akhirHariJikaTanggal = false): ?string
    {
        $nilai = trim((string) $nilai);
        if ($nilai === '') {
            return null;
        }

        $nilai = str_replace('T', ' ', $nilai);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) {
            return $nilai . ($akhirHariJikaTanggal ? ' 23:59:59' : ' 00:00:00');
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $nilai)) {
            return $nilai . ':00';
        }

        $dt = DateTime::createFromFormat('Y-m-d H:i:s', $nilai);
        if ($dt !== false && $dt->format('Y-m-d H:i:s') === $nilai) {
            return $nilai;
        }

        return null;
    }

    /**
     * Parse integer filter dari query string secara aman.
     */
    protected function queryInt(string $key): ?int
    {
        $val = $this->request->getGet($key);
        if ($val === null || $val === '') {
            return null;
        }

        $int = filter_var($val, FILTER_VALIDATE_INT);

        return ($int !== false && $int > 0) ? $int : null;
    }
}
