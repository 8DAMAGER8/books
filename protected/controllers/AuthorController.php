<?php

class AuthorController extends CController
{
    public function filters()
    {
        return array(
            'accessControl',
        );
    }

    public function accessRules()
    {
        return array(
            array('allow', 'actions' => array('index', 'view'), 'users' => array('*')),
            array('allow', 'actions' => array('create', 'update', 'delete'), 'users' => array('@')),
            array('deny', 'users' => array('*')),
        );
    }

    public function actionIndex()
    {
        $model = new Author('search');
        $model->unsetAttributes();
        if (isset($_GET['Author'])) {
            $model->attributes = $_GET['Author'];
        }

        $this->render('index', array('model' => $model));
    }

    public function actionView($id)
    {
        $model = $this->loadModel($id);
        $this->render('view', array('model' => $model));
    }

    public function actionCreate()
    {
        $model = new Author;

        if (isset($_POST['Author'])) {
            $model->attributes = $_POST['Author'];
            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Автор успешно добавлен');
                $this->redirect(array('view', 'id' => $model->id));
            }
        }

        $this->render('form', array('model' => $model));
    }

    public function actionUpdate($id)
    {
        $model = $this->loadModel($id);

        if (isset($_POST['Author'])) {
            $model->attributes = $_POST['Author'];
            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Автор успешно обновлён');
                $this->redirect(array('view', 'id' => $model->id));
            }
        }

        $this->render('form', array('model' => $model));
    }

    public function actionDelete($id)
    {
        $this->loadModel($id)->delete();

        if (!isset($_GET['ajax'])) {
            $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('index'));
        }
    }

    protected function loadModel($id)
    {
        $model = Author::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'Автор не найден');
        }
        return $model;
    }
}
