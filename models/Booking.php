<?php 
namespace app\models;

use yii\db\ActiveRecord;

class Booking extends ActiveRecord {

    public const STATUS_NEW = 'new';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_COMPLETED = 'completed';

    public const PAYMENT_ONSITE = 'onsite';
    public const PAYMENT_SBP = 'sbp';
    public static function tableName() {
        return "booking";
    }
    public function rules()
    {
        return [
            [["user_id", "room_id", "starts_at", "payment_method", "status"], "required"],
            ['user_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            ['room_id', 'exist', 'targetClass' => Room::class, 'targetAttribute' => ['room_id' => 'id']],
            ['payment_method', 'in', 'range' => array_keys(self::paymentMethodLabels())],
            ['status', 'in', 'range' => array_keys(self::statusLabels())],
        ];
    }

    public static function statusLabels () {
        return [
            self::STATUS_NEW => 'Новая заявка',
            self::STATUS_SCHEDULED => 'Назначено мероприятие',
            self::STATUS_COMPLETED => 'Завершено'
        ];
    }

    public static function paymentMethodLabels () {
        return [
            self::PAYMENT_ONSITE => 'Оплата Очно',
            self::PAYMENT_SBP => 'СБП'
        ];
    }
}
?>