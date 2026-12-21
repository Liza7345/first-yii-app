<?php
use app\models\Booking;
use yii\helpers\Html;
use yii\widgets\DetailView;
/** @var yii\web\View $this */
/** @var app\models\Booking $model */
$this->title = 'Заявка №' . $model->id;
?>

<div class="booking-view">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label'=>'Помещение',
                'value'=>function ($model) {
                    return $model->room !==null ? $model->room->title : 'Помещение недоступно';
                }
            ],
            [
                'label'=>'Начало конференции',
                'value'=> $model->starts_at
            ],
             [
                'label'=>'Способ оплаты',
                'value'=> $model->paymentMethodLabel
            ],
            [
                'label'=>'Статус',
                'value'=> $model->statusLabel
            ]
        ]
    ]) ?>

    <p>
        <?= Html::a('Назад', [
            '/booking/index'
        ], [
                'class'=>'btn btn-primary'
        ]) ?>
    </p>
</div>