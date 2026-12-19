<?php
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
/** @var yii\web\View $this */
/** @var app\models\SignupForm $model */
$this->title='Регистрация';

?>

<div class="registration-index">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>Заполните все поля, чтобы создать учётную запись.</p>

    <?php $form = ActiveForm::begin(['id' => 'registration-form']); ?>

    <?= $form->errorSummary($model) ?>

    <?= $form->field($model, 'username')->textInput([
        'maxlength' => 50,
        'autocomplete' => 'username',
    ])->hint('Латинские буквы и цифры, минимум 6 символов.') ?>

    
    <?= $form->field($model, 'password')->passwordInput([
        'autocomplete' => 'new-password',
    ])->hint('минимум 8 символов.') ?>

    
    <?= $form->field($model, 'full_name')->textInput([
        'maxlength' => 150,
        'autocomplete' => 'name',
    ])->hint('Только кириллица.') ?>

    
    <?= $form->field($model, 'email')->input('email', [
        'maxlength' => 250,
        'autocomplete' => 'email',
    ]) ?>

    <?= $form->field($model, 'phone')->textInput([
        'maxlength' => 15,
        'autocomplete' => 'tel',
        'type' => 'tel',
        'placeholder'=> '8(900)123-45-45'
    ])?>

<?= Html::submitButton('Создать пользователя', ['class' => 'btn btn-primary']) ?>

    <?php ActiveForm::end(); ?>

    <p class="mt-3">
        <?= Html::a('Уже зарегистрированы? Войти', ['/site/login']) ?>
    </p>
</div>