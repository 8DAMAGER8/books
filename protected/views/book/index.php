<?php
/** @var BookController $this */
/** @var Book $model */
$this->pageTitle = 'Книги — ' . Yii::app()->name;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Книги</h2>
    <?php if (!Yii::app()->user->isGuest): ?>
        <a href="<?php echo Yii::app()->createUrl('/book/create'); ?>" class="btn btn-primary">Добавить книгу</a>
    <?php endif; ?>
</div>

<?php $dataProvider = $model->search(); ?>
<?php $books = $dataProvider->getData(); ?>

<?php if (empty($books)): ?>
    <div class="alert alert-info">Книги не найдены.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover bg-white">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Авторы</th>
                    <th>Год</th>
                    <th>ISBN</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?php echo $book->id; ?></td>
                        <td>
                            <a href="<?php echo Yii::app()->createUrl('/book/view', array('id' => $book->id)); ?>">
                                <?php echo CHtml::encode($book->title); ?>
                            </a>
                        </td>
                        <td><?php echo CHtml::encode($book->authorNames); ?></td>
                        <td><?php echo CHtml::encode($book->year); ?></td>
                        <td><?php echo CHtml::encode($book->isbn); ?></td>
                        <td class="text-end">
                            <?php if (!Yii::app()->user->isGuest): ?>
                                <a href="<?php echo Yii::app()->createUrl('/book/update', array('id' => $book->id)); ?>"
                                   class="btn btn-sm btn-outline-secondary">Ред.</a>
                                <a href="<?php echo Yii::app()->createUrl('/book/delete', array('id' => $book->id)); ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Удалить книгу?');">Удалить</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php $this->widget('CLinkPager', array(
        'pages' => $dataProvider->getPagination(),
        'htmlOptions' => array('class' => 'pagination justify-content-center'),
        'header' => '',
        'selectedPageCssClass' => 'active',
    )); ?>
<?php endif; ?>
