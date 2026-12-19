<?php
namespace app\models;
use yii\base\Model;
use yii;
use yii\db\IntegrityException;
class BookingForm extends Model {
    public $room_id;
    public $payment_method;
    public $starts_at;

    public function rules () {

    return [
        ['payment_method', 'in', 'range' => array_keys(Booking::paymentMethodLabels()), 'message' => 'Неверный способ оплаты'],
        ['room_id', 'exist', 'targetClass' => Room::class, 'targetAttribute' => ['room_id' => 'id'], 'message' => 'Выбран не существующее помещение'],
    ];
    }
     public function submit ($user_id) {
        if (!$this->validate()) {
            return null;
        }
        $booking = new Booking();
        $booking->room_id = $this->room_id;
        $booking->payment_method = $this->payment_method;
        $booking->starts_at = $this->starts_at;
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
        return null;
           
        
    }
}
?>