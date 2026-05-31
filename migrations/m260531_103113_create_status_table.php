<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%status}}`.
 */
class m260531_103113_create_status_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%status}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(100)->notNull(),
        ]);

        $this->insert('{{%status}}', [
            'name' => 'Новая',
        ]);

        $this->insert('{{%status}}', [
            'name' => 'Идет обучение',
        ]);

        $this->insert('{{%status}}', [
            'name' => 'Обучение завершено',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%status}}');
    }
}
