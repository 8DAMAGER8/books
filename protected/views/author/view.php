<?php
/** @var AuthorController $this */
/** @var Author $model */
$this->pageTitle = CHtml::encode($model->fullName) . ' — ' . Yii::app()->name;
?>

<div class="mb-3">
    <a href="<?php echo Yii::app()->createUrl('/author/index'); ?>" class="text-decoration-none">&larr; Все авторы</a>
</div>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-start">
        <h2><?php echo CHtml::encode($model->fullName); ?></h2>
        <div>
            <?php if (!Yii::app()->user->isGuest): ?>
                <a href="<?php echo Yii::app()->createUrl('/author/update', array('id' => $model->id)); ?>"
                   class="btn btn-sm btn-outline-secondary">Редактировать</a>
                <a href="<?php echo Yii::app()->createUrl('/author/delete', array('id' => $model->id)); ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Удалить автора?');">Удалить</a>
            <?php endif; ?>
            <a href="<?php echo Yii::app()->createUrl('/subscription/create', array('author_id' => $model->id)); ?>"
               class="btn btn-sm btn-outline-primary">Подписаться</a>
        </div>
    </div>

    <table class="table mt-3">
        <tr><th style="width:150px">Имя</th><td><?php echo CHtml::encode($model->first_name); ?></td></tr>
        <tr><th>Фамилия</th><td><?php echo CHtml::encode($model->last_name); ?></td></tr>
        <tr><th>Добавлен</th><td><?php echo CHtml::encode($model->created_at); ?></td></tr>
    </table>

    <?php if (!empty($model->books)): ?>
        <h4 class="mt-4">Книги автора</h4>
        <ul class="list-group">
            <?php foreach ($model->books as $book): ?>
                <li class="list-group-item">
                    <a href="<?php echo Yii::app()->createUrl('/book/view', array('id' => $book->id)); ?>">
                        <?php echo CHtml::encode($book->title); ?>
                    </a>
                    <?php if ($book->year): ?>
                        <span class="text-muted">(<?php echo $book->year; ?>)</span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
