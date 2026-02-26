<?php
/** @var ReportController $this */
/** @var array $authors */
/** @var int $year */
$this->pageTitle = "ТОП-10 авторов за {$year} — " . Yii::app()->name;
?>

<h2>ТОП-10 авторов по количеству книг</h2>

<form method="get" action="<?php echo Yii::app()->createUrl('/report/top-authors'); ?>" class="row g-2 align-items-end mb-4 mt-3">
    <div class="col-auto">
        <label for="year" class="form-label">Год:</label>
        <input type="number" name="year" id="year" class="form-control"
               value="<?php echo CHtml::encode($year); ?>" min="1900" max="2100">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Показать</button>
    </div>
</form>

<?php if (empty($authors)): ?>
    <div class="alert alert-info">За <?php echo CHtml::encode($year); ?> год авторы не найдены.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover bg-white">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Автор</th>
                    <th>Количество книг</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($authors as $i => $row): ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td>
                            <a href="<?php echo Yii::app()->createUrl('/author/view', array('id' => $row['id'])); ?>">
                                <?php echo CHtml::encode($row['first_name'] . ' ' . $row['last_name']); ?>
                            </a>
                        </td>
                        <td><span class="badge bg-primary"><?php echo $row['book_count']; ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
