<?php
namespace app\models;
use yii\base\Model;
use yii;
use yii\db\IntegrityException;

class ReviewForm extends Model {
    public string $description = '';

    public function rules () {
    
        return [
            ["description", "required"],
            ["description", "string", "max" => 500],
        ];
    }

    public function submit ($user_id, $booking_id) {
        if (!$this->validate()) {
            return null;
        }
        $review = new Review();
        $review->user_id = $user_id;
        $review->booking_id = $booking_id;
        $review->description = $this->description;
        try {
            if ($review->save()) {
                return $review;
            }
        } catch (IntegrityException $exception) {
            if (!Booking::find()->where(['id' => $this->booking_id])->exists()) {
                $this->addError('booking_id', 'Не существует записи');
                return null;
            }
            throw $exception;
        }
        $this->addErrors($review->getErrors());
        
    }

}
?>