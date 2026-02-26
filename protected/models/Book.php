<?php

class Book extends CActiveRecord
{
    public $author_ids = array();

    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'books';
    }

    public function rules()
    {
        return array(
            array('title', 'required'),
            array('title', 'length', 'max' => 255),
            array('isbn', 'length', 'max' => 20),
            array('year', 'numerical', 'integerOnly' => true),
            array('description', 'safe'),
            array('author_ids', 'safe'),
            array('title, isbn, year', 'safe', 'on' => 'search'),
        );
    }

    public function relations()
    {
        return array(
            'bookAuthors' => array(self::HAS_MANY, 'BookAuthor', 'book_id'),
            'authors' => array(self::MANY_MANY, 'Author', 'book_authors(book_id, author_id)'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'title' => 'Название',
            'isbn' => 'ISBN',
            'year' => 'Год',
            'description' => 'Описание',
            'author_ids' => 'Авторы',
            'created_at' => 'Создана',
            'updated_at' => 'Обновлена',
        );
    }

    protected function beforeSave()
    {
        if ($this->isNewRecord) {
            $this->created_at = date('Y-m-d H:i:s');
        }
        $this->updated_at = date('Y-m-d H:i:s');
        return parent::beforeSave();
    }

    protected function afterSave()
    {
        parent::afterSave();
        $this->saveAuthors();
    }

    private function saveAuthors()
    {
        BookAuthor::model()->deleteAllByAttributes(array('book_id' => $this->id));

        if (!empty($this->author_ids)) {
            foreach ($this->author_ids as $authorId) {
                $ba = new BookAuthor;
                $ba->book_id = $this->id;
                $ba->author_id = (int)$authorId;
                $ba->save();
            }
        }
    }

    public function getAuthorNames()
    {
        $names = array();
        foreach ($this->authors as $author) {
            $names[] = $author->fullName;
        }
        return implode(', ', $names);
    }

    public function search()
    {
        $criteria = new CDbCriteria;
        $criteria->compare('title', $this->title, true);
        $criteria->compare('isbn', $this->isbn, true);
        $criteria->compare('year', $this->year);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'id DESC',
            ),
        ));
    }
}
