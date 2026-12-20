<?php

namespace App\Controllers;

use App\Models\KerusakanModel;
use App\Models\UserModel;

/**
 * Kelola akun admin. Hanya dapat diakses oleh Super Admin.
 */
class Pengguna extends BaseController
{
    private UserModel $user;

    public function __construct()
    {
        $this->user = new UserModel();
    }

    public function index()
    {
        $db = db_connect();

        return view('pengguna/index', [
            'menu'     => 'pengguna',
            'title'    => 'Kelola Akun',
            'crumb'    => 'Akun / Kelola Akun',
            'pengguna' => $db->query(
                'SELECT u.id_user, u.nama, u.username, u.role, u.created_at, COUNT(k.id_kerusakan) AS jumlah_catatan
                 FROM users u LEFT JOIN kerusakan_aset k ON k.id_user = u.id_user
                 GROUP BY u.id_user ORDER BY u.role DESC, u.nama'
            )->getResultArray(),
        ]);
    }

    public function create()
    {
        return view('pengguna/form', [
            'menu'     => 'pengguna',
            'title'    => 'Tambah Akun Admin',
            'crumb'    => 'Akun / Kelola Akun / Tambah',
            'pengguna' => [],
            'aksi'     => site_url('pengguna/simpan'),
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules(null, true))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->user->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'username' => strtolower(trim((string) $this->request->getPost('username'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'admin',
        ]);

        return redirect()->to('/pengguna')->with('success', 'Akun admin berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $pengguna = $this->user->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException('Akun tidak ditemukan.');

        return view('pengguna/form', [
            'menu'     => 'pengguna',
            'title'    => 'Ubah Akun',
            'crumb'    => 'Akun / Kelola Akun / Ubah',
            'pengguna' => $pengguna,
            'aksi'     => site_url('pengguna/perbarui/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $this->user->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException('Akun tidak ditemukan.');
        $gantiSandi = (string) $this->request->getPost('password') !== '';
        if (! $this->validate($this->rules($id, $gantiSandi))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'nama'     => trim((string) $this->request->getPost('nama')),
            'username' => strtolower(trim((string) $this->request->getPost('username'))),
        ];
        if ($gantiSandi) {
            $data['password'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        $this->user->update($id, $data);
        if ($id === (int) session('id_user')) {
            session()->set('nama', $data['nama']);
        }

        return redirect()->to('/pengguna')->with('success', 'Akun berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $pengguna = $this->user->find($id);
        if (! $pengguna) {
            return redirect()->to('/pengguna')->with('error', 'Akun tidak ditemukan.');
        }
        if ($pengguna['role'] === 'superadmin') {
            return redirect()->to('/pengguna')->with('error', 'Akun Super Admin tidak dapat dihapus.');
        }
        $jumlah = (new KerusakanModel())->where('id_user', $id)->countAllResults();
        if ($jumlah > 0) {
            return redirect()->to('/pengguna')->with('error', 'Akun ' . $pengguna['username'] . ' tidak dapat dihapus karena sudah mencatat ' . $jumlah . ' data kerusakan.');
        }
        $this->user->delete($id);

        return redirect()->to('/pengguna')->with('success', 'Akun ' . $pengguna['username'] . ' berhasil dihapus.');
    }

    private function rules(?int $id, bool $denganSandi): array
    {
        $rules = [
            'nama'     => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'username' => ['label' => 'Username', 'rules' => 'required|min_length[4]|max_length[50]|alpha_dash|is_unique[users.username' . ($id ? ',id_user,' . $id : '') . ']'],
        ];
        if ($denganSandi) {
            $rules['password']         = ['label' => 'Kata sandi', 'rules' => 'required|min_length[8]'];
            $rules['password_ulangi'] = ['label' => 'Ulangi kata sandi', 'rules' => 'required|matches[password]'];
        }

        return $rules;
    }
}
