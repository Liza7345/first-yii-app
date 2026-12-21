<?php
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use app\models\Booking;
/** @var yii\web\View $this */
/** @var app\models\BookingForm $model */
/** @var array $rooms */
$this->title='Создание заявки';

?>

<div class="registration-index">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>Создание заявки</p>

    <?php $form = ActiveForm::begin(['id' => 'booking-form']); ?>

    <?= $form->errorSummary($model) ?>

    <?= $form->field($model, 'room_id')->dropDownList($rooms,[
        'prompt'=>'Выберите помещение'
    ])->hint('Выберите помещение') ?>
    <?= $form->field($model, 'starts_at')->input('datetime-local',[
        'step'=>60,
    ])->hint('Выберите время и дату') ?>

    <?= $form->field($model, 'payment_method')->dropDownList(
        Booking::paymentMethodLabels(), [
            'prompt'=> 'Выберите способ оплаты',
        ]
    ) ?>
<?= Html::submitButton('Создать заявку', ['class' => 'btn btn-primary']) ?>

    <?php ActiveForm::end(); ?>

    <p class="mt-3">
        <?= Html::a('Создали заявку? Ваши заявки', ['/booking/index']) ?>
    </p>
</div>
