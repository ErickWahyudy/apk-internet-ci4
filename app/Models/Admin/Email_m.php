<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
class Email_m extends Model
{
    protected $table = 'tb_email';
    protected $primaryKey = 'id_email';
    protected $returnType = 'array';
    protected $allowedFields = ['id_email','nama_pengirim','email_pengirim','subject','isi_pesan','tanda_tangan'];
    public function view()
    {
        return $this->orderBy('id_email','DESC')->findAll();
    }
    public function view_id($id = '')
    {
        return $this->where('id_email',$id)->first();
    }
    public function id_urut()
    {
        return $this->selectMax('id_email','id_email')->first();
    }
    public function add($data)
    {
        return $this->insert($data);
    }
    public function update_data($id = '',$data = [])
    {
        return $this->where('id_email',$id)->set($data)->update();
    }
    public function delete_data($id = '')
    {
        return $this->where('id_email',$id)->delete();
    }
    public function pelangganAktif()
    {
        return $this->db->table('tb_pelanggan')
            ->select('email')
            ->where('status_plg','Aktif')
            ->where('email IS NOT NULL',null,false)
            ->where('email !=','')
            ->get()
            ->getResultArray();
    }
    public function simpanTemplate($id,$data)
    {
        $template = $this->view_id($id);
        if ($template) {
            return $this->update_data($id,$data);
        }
        $data['id_email'] = $id;
        return $this->add($data);
    }
}