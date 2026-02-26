<?php

class m000005_000001_create_subscriptions_table extends CDbMigration
{
    public function up()
    {
        $this->createTable('subscriptions', array(
            'id' => 'pk',
            'author_id' => 'INT NOT NULL',
            'phone' => 'VARCHAR(20) NOT NULL',
            'created_at' => 'DATETIME NOT NULL',
        ), 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

        $this->addForeignKey('fk_subscriptions_author', 'subscriptions', 'author_id', 'authors', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx_subscriptions_author_phone', 'subscriptions', 'author_id,phone', true);
    }

    public function down()
    {
        $this->dropTable('subscriptions');
    }
}
