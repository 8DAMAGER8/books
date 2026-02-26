<?php
/** @var CController $this */
/** @var string $content */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo CHtml::encode($this->pageTitle ?? Yii::app()->name); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .flash-success { margin-bottom: 1rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?php echo Yii::app()->createUrl('/book/index'); ?>">
            <?php echo CHtml::encode(Yii::app()->name); ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo Yii::app()->createUrl('/book/index'); ?>">Книги</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo Yii::app()->createUrl('/author/index'); ?>">Авторы</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo Yii::app()->createUrl('/report/top-authors'); ?>">Отчёт</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <?php if (Yii::app()->user->isGuest): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo Yii::app()->createUrl('/site/login'); ?>">Войти</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <span class="nav-link text-light">
                            <?php echo CHtml::encode(Yii::app()->user->name); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo Yii::app()->createUrl('/site/logout'); ?>">Выйти</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <?php if (Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success flash-success">
            <?php echo Yii::app()->user->getFlash('success'); ?>
        </div>
    <?php endif; ?>

    <?php echo $content; ?>
</div>

<footer class="text-center text-muted py-4 mt-5">
    <small>&copy; <?php echo date('Y'); ?> Каталог книг</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
