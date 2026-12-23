<?php

namespace App\Models;

use CodeIgniter\Model;

class UserRole_m extends Model
{
    // Tabel utama, assignment, item, child
    protected $user = 'user';
    protected $tableAssignment = 'auth_assignment';
    protected $tableItem = 'auth_item';
    protected $tableChild = 'auth_item_child';
    protected $tableProfile = 'profile';

    /**
     * Dapatkan semua roles/akses user (termasuk child)
     */
    public function getUserAccessRoles($user_id)
    {
        // 1. Ambil nama dari profile (JOIN user ke profile)
        $profileBuilder = $this->db->table($this->user);
        $profileBuilder
            ->select('user.id, profile.first_name, profile.last_name')
            ->join($this->tableProfile, 'profile.user_id = user.id', 'left')
            ->where('user.id', $user_id);

        $profile = $profileBuilder->get()->getRowArray();

        // 2. Ambil parent role utama user
        $builder = $this->db->table($this->tableAssignment);
        $builder
            ->select('auth_item.name')
            ->join($this->tableItem, 'auth_assignment.item_name = auth_item.name')
            ->where('auth_assignment.user_id', $user_id);

        $result = $builder->get()->getResultArray();

        $parents = [];
        foreach ($result as $row) {
            $parents[] = $row['name'];
        }

        // 3. Ambil semua child dari masing-masing parent
        $children = [];
        if (!empty($parents)) {
            $childBuilder = $this->db->table($this->tableChild);
            $childBuilder
                ->select('child')
                ->whereIn('parent', $parents);
            $childResults = $childBuilder->get()->getResultArray();

            foreach ($childResults as $row) {
                $children[] = $row['child'];
            }
        }

        $children = array_unique($children);

        // 4. Gabungkan output dengan nama profile
        return [
            'user_id' => $user_id,
            'name' => trim(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? '')),
            'roles' => [
                'parent' => count($parents) == 1 ? $parents[0] : $parents,
                'child' => $children
            ]
        ];
    }

    // Insert multi level untuk 1 user
    // public function addUserLevels($id_pengguna, $levels)
    // {
    //     $data = [];
    //     foreach ($levels as $level) {
    //         $data[] = [
    //             'iduserlevel' => uniqid(),
    //             'id_pengguna' => $id_pengguna,
    //             'id_level' => $level
    //         ];
    //     }
    //     return $this->insertBatch($data) !== false;
    // }
}
