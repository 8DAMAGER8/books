<?php

class m000003_000001_create_books_table extends CDbMigration
{
    public function up()
    {
        $this->createTable('books', array(
            'id' => 'pk',
            'title' => 'VARCHAR(255) NOT NULL',
            'isbn' => 'VARCHAR(20) NULL',
            'year' => 'INT NULL',
            'description' => 'TEXT NULL',
            'created_at' => 'DATETIME NOT NULL',
            'updated_at' => 'DATETIME NOT NULL',
        ), 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }

    public function down()
    {
        $this->dropTable('books');
    }
}
