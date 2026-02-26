<?php

class SubscriptionController extends CController
{
    public function actionCreate($author_id)
    {
        $author = Author::model()->findByPk($author_id);
        if ($author === null) {
            throw new CHttpException(404, 'Автор не найден');
        }

        $model = new Subscription;
        $model->author_id = $author->id;

        if (isset($_POST['Subscription'])) {
            $model->attributes = $_POST['Subscription'];
            $model->author_id = $author->id;
            if ($model->save()) {
                Yii::app()->user->setFlash('success', "Вы подписались на автора {$author->fullName}");
                $this->redirect(array('/author/view', 'id' => $author->id));
            }
        }

        $this->render('form', array('model' => $model, 'author' => $author));
    }
}
