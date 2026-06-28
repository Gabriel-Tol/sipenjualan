<?php

use CodeIgniter\Database\Migration;

class ExtendUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'nama_lengkap' => ['type' => 'VARCHAR', 'constraint' => 100, 'after' => 'username'],
            'role'         => ['type' => "ENUM('admin','pemilik')", 'default' => 'admin', 'after' => 'nama_lengkap'],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1, 'after' => 'role'],
        ]);

        // Insert default admin user into users table
        $this->db->table('users')->insert([
            'username'     => 'admin',
            'nama_lengkap' => 'Administrator',
            'role'         => 'admin',
            'is_active'    => 1,
            'active'       => 1,
            'status'       => 'ok',
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        $userId = $this->db->insertID();

        // Insert password identity for admin user
        $this->db->table('auth_identities')->insert([
            'user_id'    => $userId,
            'type'       => 'email_password',
            'name'       => 'email_password',
            'secret'     => 'admin@sinarlaris.com',
            'secret2'    => password_hash('admin123', PASSWORD_BCRYPT),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function down()
    {
        // Delete admin identity
        $this->db->table('auth_identities')->where('name', 'admin@sinarlaris.com')->delete();

        // Delete admin user
        $this->db->table('users')->where('username', 'admin')->delete();

        $this->forge->dropColumn('users', ['nama_lengkap', 'role', 'is_active']);
    }
}
