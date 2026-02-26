<?php

class Subscription extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'subscriptions';
    }

    public function rules()
    {
        return array(
            array('author_id, phone', 'required'),
            array('author_id', 'numerical', 'integerOnly' => true),
            array('phone', 'length', 'max' => 20),
            array('phone', 'match', 'pattern' => '/^\+?[0-9\s\-\(\)]+$/', 'message' => 'Некорректный формат телефона'),
            array('phone', 'checkDuplicate'),
        );
    }

    public function checkDuplicate($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $exists = self::model()->findByAttributes(array(
                'author_id' => $this->author_id,
                'phone' => $this->phone,
            ));
            if ($exists) {
                $this->addError('phone', 'Вы уже подписаны на этого автора с данным номером');
            }
        }
    }

    public function relations()
    {
        return array(
            'author' => array(self::BELONGS_TO, 'Author', 'author_id'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'author_id' => 'Автор',
            'phone' => 'Телефон',
            'created_at' => 'Дата подписки',
        );
    }

    protected function beforeSave()
    {
        if ($this->isNewRecord) {
            $this->created_at = date('Y-m-d H:i:s');
        }
        return parent::beforeSave();
    }
}
