<?php

namespace App\Models;

use CodeIgniter\Model;

class KerusakanModel extends Model
{
    protected $table         = 'kerusakan_aset';
    protected $primaryKey    = 'id_kerusakan';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_aset', 'id_user', 'jenis_kerusakan', 'deskripsi', 'tanggal_kerusakan'];
    protected $useTimestamps = true;

    /** Query dasar: kerusakan + data aset + nama admin pencatat. */
    public function lengkap(): self
    {
        return $this->select('kerusakan_aset.*, aset.kode_aset, aset.nama_aset, aset.kategori, aset.lokasi, users.nama AS nama_user')
            ->join('aset', 'aset.id_aset = kerusakan_aset.id_aset')
            ->join('users', 'users.id_user = kerusakan_aset.id_user');
    }

    /** Pencarian dan filter untuk halaman Data Kerusakan dan Laporan. */
    public function filter(array $f): self
    {
        if (! empty($f['q'])) {
            $this->groupStart()
                ->like('aset.nama_aset', $f['q'], 'both', null, true)
                ->orLike('aset.kode_aset', $f['q'], 'both', null, true)
                ->orLike('kerusakan_aset.jenis_kerusakan', $f['q'], 'both', null, true)
                ->orLike('kerusakan_aset.deskripsi', $f['q'], 'both', null, true)
                ->groupEnd();
        }
        if (! empty($f['jenis'])) {
            $this->where('kerusakan_aset.jenis_kerusakan', $f['jenis']);
        }
        if (! empty($f['bulan']) && preg_match('/^\d{4}-\d{2}$/', $f['bulan'])) {
            $awal = $f['bulan'] . '-01';
            $this->where('kerusakan_aset.tanggal_kerusakan >=', $awal)
                ->where('kerusakan_aset.tanggal_kerusakan <=', date('Y-m-t', strtotime($awal)));
        }
        if (! empty($f['dari'])) {
            $this->where('kerusakan_aset.tanggal_kerusakan >=', $f['dari']);
        }
        if (! empty($f['sampai'])) {
            $this->where('kerusakan_aset.tanggal_kerusakan <=', $f['sampai']);
        }
        if (! empty($f['kategori'])) {
            $this->where('aset.kategori', $f['kategori']);
        }

        return $this;
    }
}
