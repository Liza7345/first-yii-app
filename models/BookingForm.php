<?php
namespace app\models;
use yii\base\Model;
use yii;
use yii\db\IntegrityException;
class BookingForm extends Model {
    public $room_id;
    public $payment_method;
    public $starts_at;

    private $starts_at_db;

    public function rules () {

    return [
        ['payment_method', 'in', 'range' => array_keys(Booking::paymentMethodLabels()), 'message' => 'Неверный способ оплаты'],
        ['room_id', 'exist', 'targetClass' => Room::class, 'targetAttribute' => ['room_id' => 'id'], 'message' => 'Выбран не существующее помещение'],
        ['starts_at', 'string', 'length'=>16],
        ['starts_at', 'validateStartsAt'],
    ];
    }
     public function submit ($user_id) {
        if (!$this->validate()) {
            return null;
        }
        $booking = new Booking();
        $booking->user_id = $user_id;
        $booking->room_id = $this->room_id;
        $booking->payment_method = $this->payment_method;
        $booking->starts_at = $this->starts_at_db;
        $booking->status = Booking::STATUS_NEW;
        try {
            if ($booking->save()) {
                return $booking;
            }
        } catch (IntegrityException $exception) {
            if (!Room::find()->where(['id' => $this->room_id])->exists()) {
                $this->addError('room_id', 'Помещение недоступно');
                return null;
            }
            throw $exception;
        }
        $this->addErrors($booking->getErrors());
        
    }

    public function attributeLabels()
    {
        return [
            'room_id'=>'Помещения',
            'payment_method'=>'Способ оплаты',
            'starts_at'=>'Время',
        ];
    }

   public function validateStartsAt($attribute, $params)
    {
        $timezone = new \DateTimeZone(Yii::$app->timeZone);
        try {
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $this->starts_at, $timezone);
        } catch (\ValueError $exception) {
            $this->addError($attribute, 'Укажите корректные дату и время.');
            return;
        }
        $errors = \DateTimeImmutable::getLastErrors();

        if ($date === false
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date->format('Y-m-d\TH:i') !== $this->starts_at) {
            $this->addError($attribute, 'Укажите корректные дату и время.');
            return;
        }

        if ($date <= new \DateTimeImmutable('now', $timezone)) {
            $this->addError($attribute, 'Выберите дату и время в будущем.');
            return;
        }

        $this->starts_at_db = $date->format('Y-m-d H:i:s');
    }

}
?>