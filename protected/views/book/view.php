<?php
/** @var BookController $this */
/** @var Book $model */
$this->pageTitle = CHtml::encode($model->title) . ' — ' . Yii::app()->name;
?>

<div class="mb-3">
    <a href="<?php echo Yii::app()->createUrl('/book/index'); ?>" class="text-decoration-none">&larr; Все книги</a>
</div>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-start">
        <h2><?php echo CHtml::encode($model->title); ?></h2>
        <?php if (!Yii::app()->user->isGuest): ?>
            <div>
                <a href="<?php echo Yii::app()->createUrl('/book/update', array('id' => $model->id)); ?>"
                   class="btn btn-sm btn-outline-secondary">Редактировать</a>
                <a href="<?php echo Yii::app()->createUrl('/book/delete', array('id' => $model->id)); ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Удалить книгу?');">Удалить</a>
            </div>
        <?php endif; ?>
    </div>

    <table class="table mt-3">
        <tr>
            <th style="width:150px">Авторы</th>
            <td>
                <?php foreach ($model->authors as $author): ?>
                    <a href="<?php echo Yii::app()->createUrl('/author/view', array('id' => $author->id)); ?>">
                        <?php echo CHtml::encode($author->fullName); ?>
                    </a><br>
                <?php endforeach; ?>
                <?php if (empty($model->authors)): ?>
                    <span class="text-muted">Не указаны</span>
                <?php endif; ?>
            </td>
        </tr>
        <tr><th>Год</th><td><?php echo CHtml::encode($model->year ?: '—'); ?></td></tr>
        <tr><th>ISBN</th><td><?php echo CHtml::encode($model->isbn ?: '—'); ?></td></tr>
        <tr><th>Описание</th><td><?php echo nl2br(CHtml::encode($model->description ?: '—')); ?></td></tr>
        <tr><th>Добавлена</th><td><?php echo CHtml::encode($model->created_at); ?></td></tr>
    </table>
</div>
