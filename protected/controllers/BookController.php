<?php

class BookController extends CController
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
        $model = new Book('search');
        $model->unsetAttributes();
        if (isset($_GET['Book'])) {
            $model->attributes = $_GET['Book'];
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
        $model = new Book;

        if (isset($_POST['Book'])) {
            $model->attributes = $_POST['Book'];
            if (isset($_POST['Book']['author_ids'])) {
                $model->author_ids = $_POST['Book']['author_ids'];
            }
            if ($model->save()) {
                $this->notifySubscribers($model);
                Yii::app()->user->setFlash('success', 'Книга успешно добавлена');
                $this->redirect(array('view', 'id' => $model->id));
            }
        }

        $this->render('form', array('model' => $model));
    }

    public function actionUpdate($id)
    {
        $model = $this->loadModel($id);

        if (isset($_POST['Book'])) {
            $model->attributes = $_POST['Book'];
            if (isset($_POST['Book']['author_ids'])) {
                $model->author_ids = $_POST['Book']['author_ids'];
            }
            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Книга успешно обновлена');
                $this->redirect(array('view', 'id' => $model->id));
            }
        } else {
            $model->author_ids = CHtml::listData($model->authors, 'id', 'id');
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
        $model = Book::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'Книга не найдена');
        }
        return $model;
    }

    private function notifySubscribers(Book $book)
    {
        try {
            $authors = $book->authors;
            foreach ($authors as $author) {
                $subscriptions = Subscription::model()->findAllByAttributes(array('author_id' => $author->id));
                foreach ($subscriptions as $sub) {
                    $message = "Новая книга \"{$book->title}\" от автора {$author->fullName}!";
                    Yii::app()->sms->send($sub->phone, $message);
                }
            }
        } catch (Exception $e) {
            Yii::log('SMS notification error: ' . $e->getMessage(), CLogger::LEVEL_ERROR);
        }
    }
}
