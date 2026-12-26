<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
class AkunAdmin_m extends Model
{
    protected $table = 'tb_pengguna';
    protected $primaryKey = 'id_pengguna';
    protected $returnType = 'array';
    protected $allowedFields = ['nama','username','password','level'];
    protected $useTimestamps = false;
    protected $db;
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->db = \Config\Database::connect('apk_internet');
    }
    public function daftarAdmin(): array
    {
        return $this->db->table($this->table)
            ->select('id_pengguna,nama,username,level')
            ->orderBy('id_pengguna','DESC')
            ->get()
            ->getResultArray();
    }
    public function detailAdmin(string $id): ?array
    {
        return $this->db->table($this->table)
            ->select('id_pengguna,nama,username,level')
            ->where('id_pengguna',$id)
            ->get()
            ->getRowArray();
    }
    public function adminAda(string $id): bool
    {
        return $this->db->table($this->table)
            ->where('id_pengguna',$id)
            ->countAllResults() > 0;
    }
    public function usernameAda(string $username, string $id = ''): bool
    {
        $builder = $this->db->table($this->table)
            ->where('username',$username);
        if ($id !== '') {
            $builder->where('id_pengguna !=',$id);
        }
        return $builder->countAllResults() > 0;
    }
    public function simpanAdmin(array $data): bool
    {
        return $this->db->table($this->table)->insert($data);
    }
    public function ubahAdmin(string $id, array $data): bool
    {
        return $this->db->table($this->table)
            ->where('id_pengguna',$id)
            ->update($data);
    }
    public function hapusAdmin(string $id): bool
    {
        return $this->db->table($this->table)
            ->where('id_pengguna',$id)
            ->delete();
    }
}
?>