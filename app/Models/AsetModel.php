<?php

namespace App\Models;

use CodeIgniter\Model;

class AsetModel extends Model
{
    protected $table         = 'aset';
    protected $primaryKey    = 'id_aset';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode_aset', 'nama_aset', 'kategori', 'lokasi', 'kondisi'];
    protected $useTimestamps = true;

    /** Menerapkan pencarian dan filter dari halaman Data Aset. */
    public function filter(array $f): self
    {
        if (! empty($f['q'])) {
            $this->groupStart()
                ->like('kode_aset', $f['q'], 'both', null, true)
                ->orLike('nama_aset', $f['q'], 'both', null, true)
                ->groupEnd();
        }
        if (! empty($f['kategori'])) {
            $this->where('kategori', $f['kategori']);
        }
        if (! empty($f['kondisi'])) {
            $this->where('kondisi', $f['kondisi']);
        }

        return $this;
    }

    /** Kode aset berikutnya, misalnya AST-049. */
    public function kodeBerikutnya(): string
    {
        $row = $this->db->query("SELECT MAX(CAST(SUBSTRING(kode_aset FROM 5) AS INTEGER)) AS n FROM aset WHERE kode_aset ~ '^AST-[0-9]+$'")->getRowArray();

        return sprintf('AST-%03d', ((int) ($row['n'] ?? 0)) + 1);
    }

    /** Semua aset beserta jumlah kerusakannya, untuk pilihan di form dan riwayat. */
    public function denganJumlahKerusakan(): array
    {
        return $this->db->query(
            'SELECT a.*, COUNT(k.id_kerusakan) AS jumlah_kerusakan
             FROM aset a LEFT JOIN kerusakan_aset k ON k.id_aset = a.id_aset
             GROUP BY a.id_aset ORDER BY a.kode_aset'
        )->getResultArray();
    }
}
