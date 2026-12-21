<?php
namespace app\models;
use yii\db\ActiveRecord;
class Review extends ActiveRecord {

    public function rules () {
    
        return [
            [["description", "user_id", "booking_id"], "required"],
            ['user_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            ['booking_id', 'exist', 'targetClass' => Booking::class, 'targetAttribute' => ['booking_id' => 'id']],
            ["description", "string", "max" => 500],
        ];
    
    }
}
?>