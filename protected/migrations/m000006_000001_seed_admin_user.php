<?php

class m000006_000001_seed_admin_user extends CDbMigration
{
    public function up()
    {
        $now = date('Y-m-d H:i:s');
        $this->insert('users', array(
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'admin',
            'created_at' => $now,
            'updated_at' => $now,
        ));
    }

    public function down()
    {
        $this->delete('users', "username='admin'");
    }
}
