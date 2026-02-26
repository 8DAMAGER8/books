<?php
/** @var BookController $this */
/** @var Book $model */
$this->pageTitle = ($model->isNewRecord ? 'Добавить книгу' : 'Редактировать книгу') . ' — ' . Yii::app()->name;
?>

<div class="mb-3">
    <a href="<?php echo Yii::app()->createUrl('/book/index'); ?>" class="text-decoration-none">&larr; Все книги</a>
</div>

<div class="card p-4">
    <h3 class="mb-4"><?php echo $model->isNewRecord ? 'Добавить книгу' : 'Редактировать книгу'; ?></h3>

    <?php $form = $this->beginWidget('CActiveForm', array(
        'id' => 'book-form',
        'htmlOptions' => array('class' => 'needs-validation'),
    )); ?>

    <div class="mb-3">
        <?php echo $form->labelEx($model, 'title', array('class' => 'form-label')); ?>
        <?php echo $form->textField($model, 'title', array('class' => 'form-control', 'maxlength' => 255)); ?>
        <?php echo $form->error($model, 'title', array('class' => 'text-danger small mt-1')); ?>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <?php echo $form->labelEx($model, 'year', array('class' => 'form-label')); ?>
            <?php echo $form->textField($model, 'year', array('class' => 'form-control', 'placeholder' => date('Y'))); ?>
            <?php echo $form->error($model, 'year', array('class' => 'text-danger small mt-1')); ?>
        </div>
        <div class="col-md-6 mb-3">
            <?php echo $form->labelEx($model, 'isbn', array('class' => 'form-label')); ?>
            <?php echo $form->textField($model, 'isbn', array('class' => 'form-control', 'maxlength' => 20)); ?>
            <?php echo $form->error($model, 'isbn', array('class' => 'text-danger small mt-1')); ?>
        </div>
    </div>

    <div class="mb-3">
        <?php echo $form->labelEx($model, 'author_ids', array('class' => 'form-label')); ?>
        <?php
        $authors = CHtml::listData(Author::model()->findAll(array('order' => 'last_name, first_name')), 'id', 'fullName');
        echo $form->listBox($model, 'author_ids', $authors, array(
            'class' => 'form-select',
            'multiple' => 'multiple',
            'size' => 5,
        ));
        ?>
        <div class="form-text">Удерживайте Ctrl/Cmd для выбора нескольких авторов</div>
        <?php echo $form->error($model, 'author_ids', array('class' => 'text-danger small mt-1')); ?>
    </div>

    <div class="mb-3">
        <?php echo $form->labelEx($model, 'description', array('class' => 'form-label')); ?>
        <?php echo $form->textArea($model, 'description', array('class' => 'form-control', 'rows' => 4)); ?>
        <?php echo $form->error($model, 'description', array('class' => 'text-danger small mt-1')); ?>
    </div>

    <button type="submit" class="btn btn-primary">
        <?php echo $model->isNewRecord ? 'Добавить' : 'Сохранить'; ?>
    </button>
    <a href="<?php echo Yii::app()->createUrl('/book/index'); ?>" class="btn btn-link">Отмена</a>

    <?php $this->endWidget(); ?>
</div>
