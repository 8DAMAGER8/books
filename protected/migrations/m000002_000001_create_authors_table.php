<?php

class m000002_000001_create_authors_table extends CDbMigration
{
    public function up()
    {
        $this->createTable('authors', array(
            'id' => 'pk',
            'first_name' => 'VARCHAR(255) NOT NULL',
            'last_name' => 'VARCHAR(255) NOT NULL',
            'created_at' => 'DATETIME NOT NULL',
            'updated_at' => 'DATETIME NOT NULL',
        ), 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }

    public function down()
    {
        $this->dropTable('authors');
    }
}
