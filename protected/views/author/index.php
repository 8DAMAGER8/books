<?php
/** @var AuthorController $this */
/** @var Author $model */
$this->pageTitle = 'Авторы — ' . Yii::app()->name;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Авторы</h2>
    <?php if (!Yii::app()->user->isGuest): ?>
        <a href="<?php echo Yii::app()->createUrl('/author/create'); ?>" class="btn btn-primary">Добавить автора</a>
    <?php endif; ?>
</div>

<?php $dataProvider = $model->search(); ?>
<?php $authors = $dataProvider->getData(); ?>

<?php if (empty($authors)): ?>
    <div class="alert alert-info">Авторы не найдены.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover bg-white">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Фамилия</th>
                    <th>Книг</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($authors as $author): ?>
                    <tr>
                        <td><?php echo $author->id; ?></td>
                        <td><?php echo CHtml::encode($author->first_name); ?></td>
                        <td>
                            <a href="<?php echo Yii::app()->createUrl('/author/view', array('id' => $author->id)); ?>">
                                <?php echo CHtml::encode($author->last_name); ?>
                            </a>
                        </td>
                        <td><?php echo $author->bookCount; ?></td>
                        <td class="text-end">
                            <?php if (!Yii::app()->user->isGuest): ?>
                                <a href="<?php echo Yii::app()->createUrl('/author/update', array('id' => $author->id)); ?>"
                                   class="btn btn-sm btn-outline-secondary">Ред.</a>
                                <a href="<?php echo Yii::app()->createUrl('/author/delete', array('id' => $author->id)); ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Удалить автора?');">Удалить</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
