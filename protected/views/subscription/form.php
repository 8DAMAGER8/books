<?php
/** @var SubscriptionController $this */
/** @var Subscription $model */
/** @var Author $author */
$this->pageTitle = 'Подписка на ' . CHtml::encode($author->fullName) . ' — ' . Yii::app()->name;
?>

<div class="mb-3">
    <a href="<?php echo Yii::app()->createUrl('/author/view', array('id' => $author->id)); ?>"
       class="text-decoration-none">&larr; <?php echo CHtml::encode($author->fullName); ?></a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h3 class="mb-4">Подписка на автора: <?php echo CHtml::encode($author->fullName); ?></h3>
            <p class="text-muted">Укажите ваш телефон, и мы уведомим вас о новых книгах этого автора.</p>

            <?php $form = $this->beginWidget('CActiveForm', array(
                'id' => 'subscription-form',
            )); ?>

            <?php echo $form->hiddenField($model, 'author_id'); ?>

            <div class="mb-3">
                <?php echo $form->labelEx($model, 'phone', array('class' => 'form-label')); ?>
                <?php echo $form->textField($model, 'phone', array(
                    'class' => 'form-control',
                    'placeholder' => '+7 (999) 123-45-67',
                    'maxlength' => 20,
                )); ?>
                <?php echo $form->error($model, 'phone', array('class' => 'text-danger small mt-1')); ?>
                <?php echo $form->error($model, 'author_id', array('class' => 'text-danger small mt-1')); ?>
            </div>

            <button type="submit" class="btn btn-primary">Подписаться</button>
            <a href="<?php echo Yii::app()->createUrl('/author/view', array('id' => $author->id)); ?>"
               class="btn btn-link">Отмена</a>

            <?php $this->endWidget(); ?>
        </div>
    </div>
</div>
