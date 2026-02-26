<?php

class ReportController extends CController
{
    public function actionTopAuthors()
    {
        $year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

        $sql = "
            SELECT a.id, a.first_name, a.last_name, COUNT(ba.book_id) AS book_count
            FROM authors a
            INNER JOIN book_authors ba ON ba.author_id = a.id
            INNER JOIN books b ON b.id = ba.book_id
            WHERE b.year = :year
            GROUP BY a.id, a.first_name, a.last_name
            ORDER BY book_count DESC
            LIMIT 10
        ";

        $authors = Yii::app()->db->createCommand($sql)->queryAll(true, array(':year' => $year));

        $this->render('topAuthors', array(
            'authors' => $authors,
            'year' => $year,
        ));
    }
}
