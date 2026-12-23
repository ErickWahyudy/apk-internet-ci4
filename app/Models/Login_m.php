<?php
namespace App\Models;
use CodeIgniter\Model;
class Login_m extends Model
{
    protected $DBGroup = 'apk_internet';
    protected $table = 'tb_pengguna';
    protected $primaryKey = 'id_pengguna';
    protected $returnType = 'array';
    public function admin(string $username, string $password): ?array
    {
        return $this->db->table('tb_pengguna')
            ->where('username', $username)
            ->where('password', $password)
            ->where('level', 'Administrator')
            ->limit(1)
            ->get()
            ->getRowArray();
    }
    public function teknisi(string $username, string $password): ?array
    {
        return $this->db->table('tb_pengguna')
            ->where('username', $username)
            ->where('password', $password)
            ->where('level', 'Teknisi')
            ->limit(1)
            ->get()
            ->getRowArray();
    }
    public function pelanggan(string $identity, string $password): ?array
    {
        return $this->db->table('tb_pelanggan')
            ->where('status_plg', 'Aktif')
            ->groupStart()
                ->where('nama', $identity)
                ->orWhere('email', $identity)
                ->orWhere('no_hp', $identity)
            ->groupEnd()
            ->where('password', $password)
            ->limit(1)
            ->get()
            ->getRowArray();
    }
    public function identityExists(string $identity): bool
    {
        $pelanggan = $this->db->table('tb_pelanggan')
            ->groupStart()
                ->where('nama', $identity)
                ->orWhere('email', $identity)
                ->orWhere('no_hp', $identity)
            ->groupEnd()
            ->limit(1)
            ->countAllResults();
        if ($pelanggan > 0) {
            return true;
        }
        return $this->db->table('tb_pengguna')
            ->where('username', $identity)
            ->limit(1)
            ->countAllResults() > 0;
    }
}