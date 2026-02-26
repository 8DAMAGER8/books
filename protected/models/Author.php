<?php

class Author extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'authors';
    }

    public function rules()
    {
        return array(
            array('first_name, last_name', 'required'),
            array('first_name, last_name', 'length', 'max' => 255),
            array('first_name, last_name', 'safe', 'on' => 'search'),
        );
    }

    public function relations()
    {
        return array(
            'bookAuthors' => array(self::HAS_MANY, 'BookAuthor', 'author_id'),
            'books' => array(self::MANY_MANY, 'Book', 'book_authors(author_id, book_id)'),
            'subscriptions' => array(self::HAS_MANY, 'Subscription', 'author_id'),
            'bookCount' => array(self::STAT, 'BookAuthor', 'author_id'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлён',
        );
    }

    public function getFullName()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    protected function beforeSave()
    {
        if ($this->isNewRecord) {
            $this->created_at = date('Y-m-d H:i:s');
        }
        $this->updated_at = date('Y-m-d H:i:s');
        return parent::beforeSave();
    }

    public function search()
    {
        $criteria = new CDbCriteria;
        $criteria->compare('first_name', $this->first_name, true);
        $criteria->compare('last_name', $this->last_name, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'last_name ASC',
            ),
        ));
    }
}
