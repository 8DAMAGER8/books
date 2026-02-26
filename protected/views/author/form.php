<?php
/** @var AuthorController $this */
/** @var Author $model */
$this->pageTitle = ($model->isNewRecord ? 'Добавить автора' : 'Редактировать автора') . ' — ' . Yii::app()->name;
?>

<div class="mb-3">
    <a href="<?php echo Yii::app()->createUrl('/author/index'); ?>" class="text-decoration-none">&larr; Все авторы</a>
</div>

<div class="card p-4">
    <h3 class="mb-4"><?php echo $model->isNewRecord ? 'Добавить автора' : 'Редактировать автора'; ?></h3>

    <?php $form = $this->beginWidget('CActiveForm', array(
        'id' => 'author-form',
    )); ?>

    <div class="mb-3">
        <?php echo $form->labelEx($model, 'first_name', array('class' => 'form-label')); ?>
        <?php echo $form->textField($model, 'first_name', array('class' => 'form-control', 'maxlength' => 255)); ?>
        <?php echo $form->error($model, 'first_name', array('class' => 'text-danger small mt-1')); ?>
    </div>

    <div class="mb-3">
        <?php echo $form->labelEx($model, 'last_name', array('class' => 'form-label')); ?>
        <?php echo $form->textField($model, 'last_name', array('class' => 'form-control', 'maxlength' => 255)); ?>
        <?php echo $form->error($model, 'last_name', array('class' => 'text-danger small mt-1')); ?>
    </div>

    <button type="submit" class="btn btn-primary">
        <?php echo $model->isNewRecord ? 'Добавить' : 'Сохранить'; ?>
    </button>
    <a href="<?php echo Yii::app()->createUrl('/author/index'); ?>" class="btn btn-link">Отмена</a>

    <?php $this->endWidget(); ?>
</div>
