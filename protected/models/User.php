<?php

class User extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'users';
    }

    public function rules()
    {
        return array(
            array('username, password', 'required'),
            array('username', 'length', 'max' => 255),
            array('username', 'unique'),
            array('password', 'length', 'max' => 255),
            array('role', 'in', 'range' => array('admin', 'user')),
            array('username, role', 'safe', 'on' => 'search'),
        );
    }

    public function relations()
    {
        return array();
    }

    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'username' => 'Логин',
            'password' => 'Пароль',
            'role' => 'Роль',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлён',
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

    public function validatePassword($password)
    {
        return password_verify($password, $this->password);
    }

    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }
}
