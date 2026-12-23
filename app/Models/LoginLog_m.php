<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class LoginLog_m extends Model
{
    // default DB untuk model ini (tbl_login_log di sso_modul)
    protected $DBGroup = 'sso_modul';

    protected $table = 'tbl_login_log';

    protected $primaryKey = 'id_log';

    protected $allowedFields = [
        'id_user',
        'login_time',
        'logout_time',
        'ip_address',
        'user_agent',
        'last_menu',
        'last_menu_time'
    ];

    /**
     * @var \CodeIgniter\Database\BaseConnection
     */
    protected $admDb;

    public function __construct()
    {
        parent::__construct();

        // koneksi kedua untuk ambil user/profile dari adm_modul
        $this->admDb = Database::connect('adm_modul');
    }

    /**
     * Ambil map user info dari DB adm_modul untuk sekumpulan user_id
     * return: [user_id => ['first_name'=>..., 'last_name'=>..., ...], ...]
     */
    protected function getAdmProfilesByUserIds(array $userIds): array
    {
        $userIds = array_values(array_unique(array_filter($userIds, fn($v) => $v !== null && $v !== '')));

        if (!$userIds) {
            return [];
        }

        $rows = $this
            ->admDb
            ->table('user u')
            ->select('u.id, p.first_name, p.last_name, p.gelar_depan, p.gelar_belakang')
            ->join('profile p', 'p.user_id = u.id', 'left')
            ->whereIn('u.id', $userIds)
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id']] = $r;
        }
        return $map;
    }

    // ====== VIEW ALL (log dari sso_modul, user/profile dari adm_modul) ======
    public function view()
    {
        date_default_timezone_set('Asia/Jakarta');
        $year = date('Y');

        // 1) Ambil login log dari sso_modul
        $logs = $this
            ->db
            ->table($this->table)
            ->select('id_user, login_time, logout_time, ip_address, user_agent, last_menu, last_menu_time')
            ->where('YEAR(login_time)', $year)
            ->whereNotIn('id_user', [597])
            ->orderBy('login_time', 'DESC')
            ->limit(10000)
            ->get()
            ->getResultArray();

        if (!$logs)
            return [];

        // 2) Ambil profile dari adm_modul untuk semua id_user yang muncul
        $userIds = array_column($logs, 'id_user');
        $profilesMap = $this->getAdmProfilesByUserIds($userIds);

        // 3) Merge hasil
        foreach ($logs as &$row) {
            $uid = (string) $row['id_user'];
            $p = $profilesMap[$uid] ?? [];

            // supaya output mirip query join lama Anda
            $row['id'] = $row['id_user'];  // kompatibilitas: dulu select user.id
            $row['first_name'] = $p['first_name'] ?? null;
            $row['last_name'] = $p['last_name'] ?? null;
            $row['gelar_depan'] = $p['gelar_depan'] ?? null;
            $row['gelar_belakang'] = $p['gelar_belakang'] ?? null;
        }
        unset($row);

        return $logs;
    }

    // ====== VIEW BY USER ======
    public function viewByUserId($user_id)
    {
        date_default_timezone_set('Asia/Jakarta');
        $year = date('Y');

        // log dari sso_modul
        $logs = $this
            ->db
            ->table($this->table)
            ->select('id_user, login_time, logout_time, ip_address, user_agent, last_menu, last_menu_time')
            ->where('YEAR(login_time)', $year)
            ->where('id_user', $user_id)
            ->orderBy('login_time', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        if (!$logs)
            return [];

        // profile dari adm_modul (hanya 1 user id)
        $profilesMap = $this->getAdmProfilesByUserIds([(string) $user_id]);
        $p = $profilesMap[(string) $user_id] ?? [];

        foreach ($logs as &$row) {
            $row['id'] = $row['id_user'];
            $row['first_name'] = $p['first_name'] ?? null;
            $row['last_name'] = $p['last_name'] ?? null;
            $row['gelar_depan'] = $p['gelar_depan'] ?? null;
            $row['gelar_belakang'] = $p['gelar_belakang'] ?? null;
        }
        unset($row);

        return $logs;
    }

    // ====== UPDATE LOGOUT TIME (tetap di sso_modul) ======
    public function updateLogoutTime($id_user, $logout_time)
    {
        $data = ['logout_time' => $logout_time];

        $this
            ->db
            ->table($this->table)
            ->where('id_user', $id_user)
            ->groupStart()
            ->where('logout_time', null)
            ->orWhere('logout_time', '0000-00-00 00:00:00')
            ->groupEnd()
            ->orderBy('login_time', 'DESC')
            ->limit(1)
            ->update($data);

        return $this->db->affectedRows() > 0;
    }

    // ====== STATS (tetap di sso_modul) ======
    public function countLoginByMonthCurrentYear()
    {
        date_default_timezone_set('Asia/Jakarta');
        $currentYear = date('Y');

        return $this
            ->db
            ->table($this->table)
            ->select("DATE_FORMAT(login_time, '%b') as month, COUNT(*) as total_login")
            ->where('YEAR(login_time)', $currentYear)
            ->groupBy('MONTH(login_time)')
            ->orderBy('MONTH(login_time)', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function countLoginByWeekCurrentYear()
    {
        date_default_timezone_set('Asia/Jakarta');
        $currentYear = date('Y');
        $currentMonth = date('m');

        return $this
            ->db
            ->table($this->table)
            ->select("
                YEAR(login_time) as year,
                MONTH(login_time) as month,
                WEEK(login_time, 1) - WEEK(DATE_SUB(login_time, INTERVAL DAYOFMONTH(login_time)-1 DAY), 1) + 1 as week_in_month,
                CONCAT('Minggu ke-', WEEK(login_time, 1) - WEEK(DATE_SUB(login_time, INTERVAL DAYOFMONTH(login_time)-1 DAY), 1) + 1) as week_label,
                COUNT(*) as total_login
            ")
            ->where('YEAR(login_time)', $currentYear)
            ->where('MONTH(login_time)', $currentMonth)
            ->groupBy(['week_in_month'])
            ->orderBy('week_in_month', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function countLoginByDayCurrentMonth()
    {
        date_default_timezone_set('Asia/Jakarta');
        $currentYear = date('Y');
        $currentMonth = date('m');

        return $this
            ->db
            ->table($this->table)
            ->select('DATE(login_time) as day, COUNT(*) as total_login')
            ->where('YEAR(login_time)', $currentYear)
            ->where('MONTH(login_time)', $currentMonth)
            ->groupBy('DATE(login_time)')
            ->orderBy('DATE(login_time)', 'ASC')
            ->get()
            ->getResultArray();
    }
}
