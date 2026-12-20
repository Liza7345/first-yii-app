<?php 
namespace app\controllers;

use app\models\BookingForm;
use yii\web\Controller;
use app\models\Room;
use yii\helpers\ArrayHelper;

use Yii;

class BookingController extends Controller {
    public function actionCreate () {
        $model = new BookingForm();
        if ($model->load(Yii::$app->request->post())) {
            $booking = $model->submit(Yii::$app->user->id);
            if ($booking !==null) {
                Yii::$app->session->setFlash("success", 'Заявка на рассмотрении');
            }
        }
        $rooms = ArrayHelper::map(Room::find()->orderBy(['title'=>SORT_ASC])->all(), 'id', 'title');
        
        return $this->render('create', ['model'=>$model, 'rooms'=>$rooms]);
    }
}
?>