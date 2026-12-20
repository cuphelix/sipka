<?php

namespace App\Controllers;

use App\Models\AsetModel;
use App\Models\KerusakanModel;

class Aset extends BaseController
{
    private AsetModel $aset;

    public function __construct()
    {
        $this->aset = new AsetModel();
    }

    public function index()
    {
        $f = [
            'q'        => trim((string) $this->request->getGet('q')),
            'kategori' => (string) $this->request->getGet('kategori'),
            'kondisi'  => (string) $this->request->getGet('kondisi'),
        ];

        return view('aset/index', [
            'menu'   => 'aset',
            'title'  => 'Data Aset',
            'crumb'  => 'Data Master / Data Aset',
            'f'      => $f,
            'aset'   => $this->aset->filter($f)->orderBy('kode_aset')->paginate(10),
            'pager'  => $this->aset->pager,
        ]);
    }

    public function create()
    {
        return view('aset/form', [
            'menu'  => 'aset',
            'title' => 'Tambah Aset',
            'crumb' => 'Data Master / Data Aset / Tambah',
            'aset'  => ['kode_aset' => $this->aset->kodeBerikutnya(), 'kondisi' => 'Baik'],
            'aksi'  => site_url('aset/simpan'),
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->aset->insert($this->ambilInput());

        return redirect()->to('/aset')->with('success', 'Data aset berhasil disimpan.');
    }

    public function edit(int $id)
    {
        $aset = $this->aset->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException('Aset tidak ditemukan.');

        return view('aset/form', [
            'menu'  => 'aset',
            'title' => 'Ubah Aset',
            'crumb' => 'Data Master / Data Aset / Ubah',
            'aset'  => $aset,
            'aksi'  => site_url('aset/perbarui/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $this->aset->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException('Aset tidak ditemukan.');
        if (! $this->validate($this->rules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->aset->update($id, $this->ambilInput());

        return redirect()->to('/aset')->with('success', 'Data aset berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $aset = $this->aset->find($id);
        if (! $aset) {
            return redirect()->to('/aset')->with('error', 'Aset tidak ditemukan.');
        }
        $jumlah = (new KerusakanModel())->where('id_aset', $id)->countAllResults();
        if ($jumlah > 0) {
            return redirect()->to('/aset')->with('error', 'Aset ' . $aset['kode_aset'] . ' tidak dapat dihapus karena sudah memiliki ' . $jumlah . ' catatan kerusakan. Ubah kondisinya saja jika aset sudah tidak dipakai.');
        }
        $this->aset->delete($id);

        return redirect()->to('/aset')->with('success', 'Aset ' . $aset['kode_aset'] . ' berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        $unik = 'is_unique[aset.kode_aset' . ($id ? ',id_aset,' . $id : '') . ']';

        return [
            'kode_aset' => ['label' => 'Kode aset', 'rules' => 'required|max_length[30]|' . $unik],
            'nama_aset' => ['label' => 'Nama aset', 'rules' => 'required|max_length[100]'],
            'kategori'  => ['label' => 'Kategori', 'rules' => 'required|in_list[' . implode(',', daftar_kategori()) . ']'],
            'lokasi'    => ['label' => 'Lokasi', 'rules' => 'required|max_length[100]'],
            'kondisi'   => ['label' => 'Kondisi', 'rules' => 'required|in_list[' . implode(',', daftar_kondisi()) . ']'],
        ];
    }

    private function ambilInput(): array
    {
        return [
            'kode_aset' => strtoupper(trim((string) $this->request->getPost('kode_aset'))),
            'nama_aset' => trim((string) $this->request->getPost('nama_aset')),
            'kategori'  => $this->request->getPost('kategori'),
            'lokasi'    => trim((string) $this->request->getPost('lokasi')),
            'kondisi'   => $this->request->getPost('kondisi'),
        ];
    }
}
