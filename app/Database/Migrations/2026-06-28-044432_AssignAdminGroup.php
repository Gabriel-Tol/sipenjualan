<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AssignAdminGroup extends Migration
{
    public function up()
    {
        // Get the admin user ID
        $user = $this->db->table('users')->where('username', 'admin')->get()->getRowArray();

        if ($user) {
            // Assign admin group to the default admin user
            $this->db->table('auth_groups_users')->insert([
                'user_id'    => $user['id'],
                'group'      => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function down()
    {
        $user = $this->db->table('users')->where('username', 'admin')->get()->getRowArray();

        if ($user) {
            $this->db->table('auth_groups_users')
                ->where('user_id', $user['id'])
                ->where('group', 'admin')
                ->delete();
        }
    }
}
