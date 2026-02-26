<?php
/** @var SiteController $this */
/** @var int $code */
/** @var string $message */
$this->pageTitle = 'Ошибка ' . $code;
?>

<div class="text-center py-5">
    <h1 class="display-1 text-muted"><?php echo $code; ?></h1>
    <p class="lead"><?php echo CHtml::encode($message); ?></p>
    <a href="<?php echo Yii::app()->createUrl('/book/index'); ?>" class="btn btn-primary mt-3">На главную</a>
</div>
