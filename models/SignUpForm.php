<?php
namespace app\models;

use Override;
use Yii;
use yii\base\Model;
use yii\db\IntegrityException;
class SignUpForm extends Model {
    
    public string $username = '';
    public string $full_name = '';
    public string $phone = '';
    public string $email = '';

    public string $password = '';

    public function rules () {
        return [
            [['username', 'full_name', 'phone', 'email', 'password'], 'required', 'message'=> 'Заполните поле {attribute}'],
            [['username', 'full_name', 'phone', 'email'], 'trim'],
            ['username', 'match', 'pattern'=>'/^[a-zA-Z0-9]{6,}$/', 'message' => 'Логин должен состоять только из латинских букв и цифр и  содержать минимум 6 символов'],
            ['username', 'unique', 'targetClass' => User::class,
                'targetAttribute' => 'username', 'message' => 'Этот логин уже занят.'],
            ['email', 'email', 'message' => 'Введите корректный email'],
            ['phone', 'match', 'pattern' => '/^8\([0-9]{3}\)[0-9]{3}-[0-9]{2}-[0-9]{2}$/D',
                'message' => 'Введите телефон в формате 8(900)123-45-67.'],

            ['full_name', 'match', 'pattern'=> '/^[А-Яа-яЁё ]+$/uD', 'message'=> 'ФИО должно содержать только кириллицу и пробелы'],
            ['password', 'string', 'min' => 8, 'message'=>'Пароль должен содержать минимум 8 символов']

        ];
    }

    #[Override]
    public function attributeLabels()
    {
        return [
            'username'=>'Логин',
            'full_name'=>'ФИО',
            'email'=>'Почта',
            'password'=>'Пароль',
            'phone'=>'Телефон'
        ];
    }

    public function signUp () {
        if (!$this->validate()) {
            return null;
        }
        $user = new User();
        $user->username = $this->username;
        $user->full_name = $this->full_name;
        $user->phone = $this->phone;
        $user->email = $this->email;
        $user->role = User::ROLE_USER;
        $user->authKey = Yii::$app->security->generateRandomString(32);
        try {
            $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
        }catch (\yii\base\InvalidArgumentException | \ValueError $exception) {
            $this->addError('password', 'Ошибка при шифровании, попробуйте другой пароль');
        }

        try {
            if ($user->save()) {
                return $user;
            }
        } catch (IntegrityException $exception) {
            if (User::findByUsername($this->username) !==null) {
                $this->addError('username', 'Данный логин уже занят');
                return null;
            }
            throw $exception;
        }
        $this->addErrors($user->getErrors());
        return null;
           
        
    }
}
?>