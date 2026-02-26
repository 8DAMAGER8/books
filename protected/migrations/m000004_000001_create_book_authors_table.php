<?php

class m000004_000001_create_book_authors_table extends CDbMigration
{
    public function up()
    {
        $this->createTable('book_authors', array(
            'id' => 'pk',
            'book_id' => 'INT NOT NULL',
            'author_id' => 'INT NOT NULL',
        ), 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

        $this->addForeignKey('fk_book_authors_book', 'book_authors', 'book_id', 'books', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_book_authors_author', 'book_authors', 'author_id', 'authors', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx_book_authors_unique', 'book_authors', 'book_id,author_id', true);
    }

    public function down()
    {
        $this->dropTable('book_authors');
    }
}
