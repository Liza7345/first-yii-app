<?php 
namespace app\controllers;

use app\models\BookingForm;
use yii\web\Controller;
use app\models\Room;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use app\models\Booking;
use yii\web\NotFoundHttpException;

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

    public function actionIndex () {
        $dataProvider = new ActiveDataProvider([
            'query'=>Booking::find()->where(['user_id'=>Yii::$app->user->id])->with('room'),
            'pagination'=>['pageSize'=>10]
        ]);
        return $this->render('index', ['dataProvider'=>$dataProvider]);
    }

    public function actionView ($id) {
        $model = Booking::find()->where([
            'id'=>$id,
            'user_id'=> Yii::$app->user->id
        ])->with('room')->one();

        if ($model == null) {
            throw new NotFoundHttpException('Заявка не найдена');
        }

        return $this->render('view', ['model'=>$model]);
    }
}
?>