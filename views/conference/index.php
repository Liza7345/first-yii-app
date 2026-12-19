<?php 

use yii\helpers\Html;
use yii\web\View;

/** @var yii\web\View $this */
/** @var array $rooms */

$this->title = 'Конференции.РФ';

?>

<h1>Конференции.РФ</h1>

<div class="row">
    <?php foreach ($rooms as $room) :?>
    <div class="col-12 col-md-4 mb-3">
        <article class="card h-100">
        <div class="card-body">
                <h2 class="h4">
                    <?= Html::encode($room->title) ?>
                </h2>
                <p>Вместимость: <?= (int) $room->capacity ?> человек.</p>
            </div>
        </article>
    </div>
    <?php endforeach; ?>
</div>