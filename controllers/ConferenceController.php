<?php 

namespace app\controllers;

use yii\web\Controller;
use app\models\Room;

class ConferenceController extends Controller {
    public function actionIndex() {
        $rooms = Room::find()->all();
        return $this->render('index', [
            'rooms' => $rooms
        ]);        
    }
    public function actionAbout() {
        return $this->render('about');
    }
}