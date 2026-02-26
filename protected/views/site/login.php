<?php
/** @var SiteController $this */
/** @var LoginForm $model */
$this->pageTitle = 'Вход — ' . Yii::app()->name;
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4">
            <h3 class="mb-4">Вход</h3>

            <?php $form = $this->beginWidget('CActiveForm', array(
                'id' => 'login-form',
                'htmlOptions' => array('class' => 'needs-validation'),
            )); ?>

            <div class="mb-3">
                <?php echo $form->labelEx($model, 'username', array('class' => 'form-label')); ?>
                <?php echo $form->textField($model, 'username', array('class' => 'form-control', 'autofocus' => true)); ?>
                <?php echo $form->error($model, 'username', array('class' => 'text-danger small mt-1')); ?>
            </div>

            <div class="mb-3">
                <?php echo $form->labelEx($model, 'password', array('class' => 'form-label')); ?>
                <?php echo $form->passwordField($model, 'password', array('class' => 'form-control')); ?>
                <?php echo $form->error($model, 'password', array('class' => 'text-danger small mt-1')); ?>
            </div>

            <div class="mb-3 form-check">
                <?php echo $form->checkBox($model, 'rememberMe', array('class' => 'form-check-input')); ?>
                <?php echo $form->label($model, 'rememberMe', array('class' => 'form-check-label')); ?>
            </div>

            <button type="submit" class="btn btn-primary w-100">Войти</button>

            <?php $this->endWidget(); ?>
        </div>
    </div>
</div>
