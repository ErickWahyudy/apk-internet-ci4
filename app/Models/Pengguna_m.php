<?php

namespace App\Models;

use CodeIgniter\Model;

class Pengguna_m extends Model
{
    // Nama tabel utama & relasi
    protected $table = 'user';
    protected $profile = 'profile';
    protected $gender = 'gender';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'username', 'email', 'auth_key', 'auth_sso', 'status_id', 'password_hash', 'profile_picture', 'updated_by',
        'gender_id', 'nik', 'no_ktp', 'agama', 'first_name', 'last_name', 'gelar_depan', 'gelar_belakang', 't4_lahir',
        'birtdate', 'telp', 'alamat', 'p_akhir', 'create_at', 'update_at', 'pic', 'status_pegawai',
        'satuan_kerja', 'ibu'
    ];

    protected $validationRules = [
        'username' => 'required',
        'no_ktp' => 'required|is_unique[profile.no_ktp]',
        'email' => 'required|valid_email|is_unique[user.email]',
        'nik' => 'required|is_unique[profile.nik]',
    ];

    // koneksi database utama ke adm_modul
    protected $dbAdm;

    public function __construct()
    {
        parent::__construct();
        $this->dbAdm = \Config\Database::connect('adm_modul');
    }

    public function setValidationRulesForUpdate($id)
    {
        $this->validationRules = [
            'username' => "required|is_unique[user.username,id,{$id}]",
            'no_ktp' => "required|is_unique[profile.no_ktp,id,{$id}]",
            'email' => "required|valid_email|is_unique[user.email,id,{$id}]",
            'nik' => "required|is_unique[profile.nik,id,{$id}]",
        ];
    }

    public function getDataUserForResetPassword()
    {
        $builder = $this->dbAdm->table($this->table);
        $builder->select("{$this->table}.email, {$this->table}.password_hash, {$this->profile}.first_name, {$this->profile}.last_name");
        $builder->join($this->profile, "{$this->profile}.user_id = {$this->table}.id", 'left');
        return $builder->get()->getResultArray();
    }

    public function getUserByEmailForReset($email)
    {
        $builder = $this->dbAdm->table($this->table);
        $builder->select("{$this->table}.email, {$this->table}.password_hash, {$this->profile}.first_name, {$this->profile}.last_name, {$this->profile}.nik");
        $builder->join($this->profile, "{$this->profile}.user_id = {$this->table}.id", 'left');
        $builder->where("{$this->table}.email", $email);
        return $builder->get()->getRowArray();
    }

    public function view()
    {
        $builder = $this->dbAdm->table($this->table);
        $builder->select("
            {$this->table}.username, {$this->table}.email, {$this->table}.status_id,
            {$this->profile}.user_id, {$this->profile}.no_ktp, {$this->profile}.nik, {$this->profile}.first_name, {$this->profile}.last_name, {$this->profile}.telp, {$this->profile}.alamat, {$this->profile}.p_akhir, {$this->profile}.status_pegawai, {$this->profile}.satuan_kerja,
            {$this->profile}.ibu, {$this->profile}.pic,
            {$this->gender}.gender_name
        ");
        $builder->join($this->profile, "{$this->profile}.user_id = {$this->table}.id", 'left');
        $builder->join($this->gender, "{$this->gender}.id = {$this->profile}.gender_id", 'left');
        $builder->orderBy("{$this->table}.id", 'ASC');
        return $builder->get()->getResultArray();
    }

    public function view_id($id)
    {
        return $this
            ->dbAdm
            ->table($this->table)
            ->where('id_pengguna', $id)
            ->get()
            ->getRowArray();
    }

    public function view_email($email)
    {
        return $this
            ->dbAdm
            ->table($this->table)
            ->where('email', $email)
            ->get()
            ->getRowArray();
    }

    public function view_id_pengguna($id = '')
    {
        return $this
            ->dbAdm
            ->table($this->table)
            ->where('id_pengguna', $id)
            ->get()
            ->getResultArray();
    }

    public function id_urut()
    {
        return $this
            ->dbAdm
            ->table($this->table)
            ->select('id_pengguna')
            ->orderBy('id_pengguna', 'DESC')
            ->get()
            ->getRowArray();
    }

    public function add($data)
    {
        return $this
            ->dbAdm
            ->table($this->table)
            ->insert($data);
    }

    public function updatePengguna($id, $data)
    {
        $this->setValidationRulesForUpdate($id);
        try {
            return $this->dbAdm->table($this->table)->update($data, ['id' => $id]);
        } catch (\Exception $e) {
            log_message('error', 'Failed to update user: ' . $e->getMessage());
            return false;
        }
    }

    public function updatePasswordbyemail($email, $passwordHash)
    {
        return $this
            ->dbAdm
            ->table($this->table)
            ->set('password_hash', $passwordHash)
            ->where('email', $email)
            ->update();
    }

    public function deletePengguna($id)
    {
        return $this
            ->dbAdm
            ->table($this->table)
            ->delete(['id' => $id]);
    }
}
