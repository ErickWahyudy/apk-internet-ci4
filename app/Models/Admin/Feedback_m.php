<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
class Feedback_m extends Model
{
    protected $table = 'tb_feedback';
    protected $primaryKey = 'id_feedback';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $allowedFields = [
        'id_feedback',
        'nama',
        'no_hp',
        'nilai',
        'feedback',
        'tanggal'
    ];
    public function view()
    {
        return $this->orderBy('tanggal', 'DESC')
                    ->orderBy('id_feedback', 'DESC')
                    ->findAll();
    }
    public function view_id(string $id)
    {
        return $this->where('id_feedback', $id)->first();
    }
    public function id_urut()
    {
        return $this->selectMax('id_feedback', 'id_feedback')->first();
    }
    public function add(array $data)
    {
        return $this->insert($data);
    }
    public function update_data(string $id, array $data)
    {
        return $this->where('id_feedback', $id)->set($data)->update();
    }
    public function delete_data(string $id)
    {
        return $this->where('id_feedback', $id)->delete();
    }
}