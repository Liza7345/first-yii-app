<?php
namespace app\controllers;

use yii\web\Controller;
use app\models\SignUpForm;
use Yii;

class RegistrationController extends Controller {
    public function actionIndex() {
       if (!Yii::$app->user->isGuest) {
            return $this->goHome();
       }
       $model = new SignUpForm();
       if ($model->load(Yii::$app->request->post()) && $model->signUp() !==null) {
            Yii::$app->session->setFlash("success", 'Регистрация завершена войдите в систему');
            return $this->redirect(['/site/login']);
       }
       $model->password='';
       return  $this->render('index',['model'=>$model]);
    }
}