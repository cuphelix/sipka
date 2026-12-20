<?php

namespace App\Models;

use CodeIgniter\Model;

class FotoKerusakanModel extends Model
{
    protected $table         = 'foto_kerusakan';
    protected $primaryKey    = 'id_foto';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_kerusakan', 'nama_file'];
    protected $useTimestamps = true;
    protected $updatedField  = '';

    /** Foto dikelompokkan per id_kerusakan: [id_kerusakan => [foto, ...]]. */
    public function perKerusakan(array $idKerusakan): array
    {
        if ($idKerusakan === []) {
            return [];
        }
        $hasil = [];
        foreach ($this->whereIn('id_kerusakan', $idKerusakan)->orderBy('id_foto')->findAll() as $f) {
            $hasil[$f['id_kerusakan']][] = $f;
        }

        return $hasil;
    }
}
