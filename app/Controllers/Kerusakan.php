<?php

namespace App\Controllers;

use App\Models\AsetModel;
use App\Models\FotoKerusakanModel;
use App\Models\KerusakanModel;

class Kerusakan extends BaseController
{
    private const FOLDER_FOTO = 'uploads/kerusakan/';
    private const MAKS_FOTO   = 5;

    private KerusakanModel $kerusakan;
    private FotoKerusakanModel $foto;

    public function __construct()
    {
        $this->kerusakan = new KerusakanModel();
        $this->foto      = new FotoKerusakanModel();
    }

    public function index()
    {
        $f = [
            'q'     => trim((string) $this->request->getGet('q')),
            'jenis' => (string) $this->request->getGet('jenis'),
            'bulan' => (string) $this->request->getGet('bulan'),
        ];
        $data = $this->kerusakan->lengkap()->filter($f)
            ->orderBy('tanggal_kerusakan', 'DESC')->orderBy('id_kerusakan', 'DESC')
            ->paginate(10);

        return view('kerusakan/index', [
            'menu'      => 'kerusakan',
            'title'     => 'Data Kerusakan',
            'crumb'     => 'Kerusakan Aset / Data Kerusakan',
            'f'         => $f,
            'kerusakan' => $data,
            'foto'      => $this->foto->perKerusakan(array_column($data, 'id_kerusakan')),
            'pager'     => $this->kerusakan->pager,
            'daftarBulan' => array_column(db_connect()->query(
                "SELECT DISTINCT TO_CHAR(tanggal_kerusakan, 'YYYY-MM') AS bulan FROM kerusakan_aset ORDER BY bulan DESC"
            )->getResultArray(), 'bulan'),
        ]);
    }

    public function create()
    {
        return view('kerusakan/form', [
            'menu'      => 'kerusakan',
            'title'     => 'Tambah Data Kerusakan',
            'crumb'     => 'Kerusakan Aset / Data Kerusakan / Tambah',
            'kerusakan' => [
                'id_aset'           => $this->request->getGet('aset'),
                'tanggal_kerusakan' => date('Y-m-d'),
            ],
            'fotoLama'  => [],
            'daftarAset' => (new AsetModel())->denganJumlahKerusakan(),
            'aksi'      => site_url('kerusakan/simpan'),
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $files = $this->fotoTerunggah();
        if (count($files) > self::MAKS_FOTO) {
            return redirect()->back()->withInput()->with('errors', ['foto' => 'Foto kerusakan paling banyak ' . self::MAKS_FOTO . ' berkas.']);
        }

        $db = db_connect();
        $db->transStart();
        $id = $this->kerusakan->insert($this->ambilInput() + ['id_user' => session('id_user')]);
        $this->simpanFoto((int) $id, $files);
        $db->transComplete();

        return redirect()->to('/kerusakan')->with('success', 'Data kerusakan berhasil disimpan.');
    }

    public function edit(int $id)
    {
        $data = $this->kerusakan->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException('Data kerusakan tidak ditemukan.');

        return view('kerusakan/form', [
            'menu'       => 'kerusakan',
            'title'      => 'Ubah Data Kerusakan',
            'crumb'      => 'Kerusakan Aset / Data Kerusakan / Ubah',
            'kerusakan'  => $data,
            'fotoLama'   => $this->foto->where('id_kerusakan', $id)->orderBy('id_foto')->findAll(),
            'daftarAset' => (new AsetModel())->denganJumlahKerusakan(),
            'aksi'       => site_url('kerusakan/perbarui/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $this->kerusakan->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException('Data kerusakan tidak ditemukan.');
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $files      = $this->fotoTerunggah();
        $jumlahLama = $this->foto->where('id_kerusakan', $id)->countAllResults();
        if ($jumlahLama + count($files) > self::MAKS_FOTO) {
            return redirect()->back()->withInput()->with('errors', ['foto' => 'Foto kerusakan paling banyak ' . self::MAKS_FOTO . ' berkas. Saat ini sudah ada ' . $jumlahLama . ' foto.']);
        }

        $db = db_connect();
        $db->transStart();
        $this->kerusakan->update($id, $this->ambilInput());
        $this->simpanFoto($id, $files);
        $db->transComplete();

        return redirect()->to('/kerusakan')->with('success', 'Data kerusakan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $data = $this->kerusakan->find($id);
        if (! $data) {
            return redirect()->to('/kerusakan')->with('error', 'Data kerusakan tidak ditemukan.');
        }
        $daftarFoto = $this->foto->where('id_kerusakan', $id)->findAll();
        $this->kerusakan->delete($id); // foto di database ikut terhapus (ON DELETE CASCADE)
        foreach ($daftarFoto as $f) {
            $this->hapusBerkas($f['nama_file']);
        }

        return redirect()->to('/kerusakan')->with('success', 'Data kerusakan berhasil dihapus.');
    }

    public function deleteFoto(int $idFoto)
    {
        $f = $this->foto->find($idFoto);
        if (! $f) {
            return redirect()->back()->with('error', 'Foto tidak ditemukan.');
        }
        $this->foto->delete($idFoto);
        $this->hapusBerkas($f['nama_file']);

        return redirect()->to('/kerusakan/ubah/' . $f['id_kerusakan'])->with('success', 'Foto berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'id_aset'           => ['label' => 'Aset', 'rules' => 'required|is_not_unique[aset.id_aset]'],
            'jenis_kerusakan'   => ['label' => 'Jenis kerusakan', 'rules' => 'required|in_list[' . implode(',', daftar_jenis_kerusakan()) . ']'],
            'tanggal_kerusakan' => ['label' => 'Tanggal kerusakan', 'rules' => 'required|valid_date[Y-m-d]|tidak_melewati_hari_ini'],
            'deskripsi'         => ['label' => 'Deskripsi kerusakan', 'rules' => 'required|min_length[5]'],
            'foto'              => ['label' => 'Foto kerusakan', 'rules' => 'max_size[foto,2048]|is_image[foto]|ext_in[foto,jpg,jpeg,png]'],
        ];
    }

    private function ambilInput(): array
    {
        return [
            'id_aset'           => (int) $this->request->getPost('id_aset'),
            'jenis_kerusakan'   => $this->request->getPost('jenis_kerusakan'),
            'tanggal_kerusakan' => $this->request->getPost('tanggal_kerusakan'),
            'deskripsi'         => trim((string) $this->request->getPost('deskripsi')),
        ];
    }

    /** @return \CodeIgniter\HTTP\Files\UploadedFile[] */
    private function fotoTerunggah(): array
    {
        $files = $this->request->getFileMultiple('foto') ?? [];

        return array_values(array_filter($files, static fn ($f) => $f->isValid() && ! $f->hasMoved()));
    }

    private function simpanFoto(int $idKerusakan, array $files): void
    {
        foreach ($files as $file) {
            $nama = $file->getRandomName();
            $file->move(FCPATH . self::FOLDER_FOTO, $nama);
            $this->foto->insert(['id_kerusakan' => $idKerusakan, 'nama_file' => $nama]);
        }
    }

    private function hapusBerkas(string $nama): void
    {
        $path = FCPATH . self::FOLDER_FOTO . basename($nama);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
