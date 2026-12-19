<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public const ROLE_USER = 'user';

    public const ROLE_ADMIN = 'admin';

    // public int|string $id = '';
    // public string $username = '';
    // public string $full_name = '';
    // public string $phone = '';
    // public string $email = '';
    // public string $role = '';
    // public string $passwordHash = '';
    // public string $authKey = '';
    // public string $accessToken = '';
    
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }
    /**
     * {@inheritdoc}
     */
    public function getId(): int|string
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey(): string|null
    {
        return $this->authKey;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey): bool
    {
        return $this->authKey === $authKey;
    }

    public static function findByUsername(string $username)
    {
        return static::findOne(['username' => $username]);
    }

      public static function tableName() {
        return "users";
    }
    public function getPasswordHash()
    {
        return $this->password_hash;
    }
}
