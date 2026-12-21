<?php
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\grid\GridView;
/** @var yii\web\View $this */
/** @var yii\data\ArrayDataProvider $dataProvider */

$this->title='Мои заявки';
?>

<div class="table-responsive">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('Новая заявка', [
            '/booking/create'
        ], [
            'class'=>'btn btn-primary'
        ]) ?>
    </p>
    <?= GridView::widget([
        'dataProvider'=>$dataProvider,
        'columns'=>[
            'id',
            [
                'label'=>'Помещение',
                'value'=>function ($model) {
                    return $model->room !==null ? $model->room->title : 'Помещение недоступно';
                }
            ],
            [
                'label'=>'Начало конференции',
                'value'=>'starts_at'
            ],
             [
                'label'=>'Способ оплаты',
                'value'=>'paymentMethodLabel'
            ],
            [
                'label'=>'Статус',
                'value'=>'statusLabel'
            ],
            [
                'label'=>'',
                'format'=>'raw',
                'value'=>function ($model) {
                    return Html::a('Открыть', [
                        '/booking/view', 'id'=>$model->id
                    ]);
                }
            ]
        ]
    ]) ?>
</div>