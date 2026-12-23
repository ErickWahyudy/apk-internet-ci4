<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
class Informasi_m extends Model
{
    protected $table = 'tb_informasi';
    protected $primaryKey = 'id_informasi';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['id_informasi', 'informasi', 'berkas'];
    protected $protectFields = true;
    protected $useTimestamps = false;

    public function getAll(): array
    {
        return $this->orderBy('id_informasi', 'ASC')->findAll();
    }

    public function getMaxId(): ?string
    {
        $row = $this->selectMax('id_informasi')->first();
        return $row['id_informasi'] ?? null;
    }
}