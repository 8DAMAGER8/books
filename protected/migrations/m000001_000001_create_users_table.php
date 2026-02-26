<?php

class m000001_000001_create_users_table extends CDbMigration
{
    public function up()
    {
        $this->createTable('users', array(
            'id' => 'pk',
            'username' => 'VARCHAR(255) NOT NULL',
            'password' => 'VARCHAR(255) NOT NULL',
            'role' => "VARCHAR(50) NOT NULL DEFAULT 'user'",
            'created_at' => 'DATETIME NOT NULL',
            'updated_at' => 'DATETIME NOT NULL',
        ), 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

        $this->createIndex('idx_users_username', 'users', 'username', true);
    }

    public function down()
    {
        $this->dropTable('users');
    }
}
