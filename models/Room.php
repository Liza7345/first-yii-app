<?php 
namespace app\models;

use Override;
use yii\db\ActiveRecord;

class Room extends ActiveRecord {
    public static function tableName() {
        return "rooms";
    }
    public function rules()
    {
        return [
            ["title", "trim"],
            [["title", "capacity"], "required"],
            ["title", "string", "max" => 200],
            ["capacity", "intenger", "min" => 1]
        ];
    }
}
?>