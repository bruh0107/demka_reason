<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "request".
 *
 * @property int $id
 * @property int $user_id
 * @property int $status_id
 * @property string $course_name
 * @property string $start_date
 * @property string $payment_method
 * @property string $reason
 *
 * @property Status $status
 * @property User $user
 */
class Request extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const COURSE_NAME_OAIP = 'oaip';
    const COURSE_NAME_OWD = 'owd';
    const COURSE_NAME_OPBD = 'opbd';
    const PAYMENT_METHOD_CASH = 'cash';
    const PAYMENT_METHOD_TRANSACTION = 'transaction';

    const STATUS_NEW = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'request';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status_id'], 'default', 'value' => 1],
            [['course_name', 'start_date', 'payment_method'], 'required'],
            [['user_id', 'status_id'], 'integer'],
            [['course_name', 'payment_method', 'reason'], 'string'],
            [['start_date'], 'safe'],
            ['course_name', 'in', 'range' => array_keys(self::optsCourseName())],
            ['payment_method', 'in', 'range' => array_keys(self::optsPaymentMethod())],
            ['user_id', 'default', 'value' => Yii::$app->user->identity->id],
            ['reason', 'default', 'value' => ''],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'status_id' => 'Статус',
            'course_name' => 'Наименование курса',
            'start_date' => 'Дата начала',
            'payment_method' => 'Способ оплаты',
            'reason' => 'Причина',
        ];
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(Status::class, ['id' => 'status_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }


    /**
     * column course_name ENUM value labels
     * @return string[]
     */
    public static function optsCourseName()
    {
        return [
            self::COURSE_NAME_OAIP => 'Основы алгоритмизации и программирования',
            self::COURSE_NAME_OWD => 'Основы веб-дизайна',
            self::COURSE_NAME_OPBD => 'Основы проектирования баз данных',
        ];
    }

    /**
     * column payment_method ENUM value labels
     * @return string[]
     */
    public static function optsPaymentMethod()
    {
        return [
            self::PAYMENT_METHOD_CASH => 'Наличными',
            self::PAYMENT_METHOD_TRANSACTION => 'Переводом по номеру телефона',
        ];
    }

    /**
     * @return string
     */
    public function displayCourseName()
    {
        return self::optsCourseName()[$this->course_name];
    }

    /**
     * @return bool
     */
    public function isCourseNameOaip()
    {
        return $this->course_name === self::COURSE_NAME_OAIP;
    }

    public function setCourseNameToOaip()
    {
        $this->course_name = self::COURSE_NAME_OAIP;
    }

    /**
     * @return bool
     */
    public function isCourseNameOwd()
    {
        return $this->course_name === self::COURSE_NAME_OWD;
    }

    public function setCourseNameToOwd()
    {
        $this->course_name = self::COURSE_NAME_OWD;
    }

    /**
     * @return bool
     */
    public function isCourseNameOpbd()
    {
        return $this->course_name === self::COURSE_NAME_OPBD;
    }

    public function setCourseNameToOpbd()
    {
        $this->course_name = self::COURSE_NAME_OPBD;
    }

    /**
     * @return string
     */
    public function displayPaymentMethod()
    {
        return self::optsPaymentMethod()[$this->payment_method];
    }

    /**
     * @return bool
     */
    public function isPaymentMethodCash()
    {
        return $this->payment_method === self::PAYMENT_METHOD_CASH;
    }

    public function setPaymentMethodToCash()
    {
        $this->payment_method = self::PAYMENT_METHOD_CASH;
    }

    /**
     * @return bool
     */
    public function isPaymentMethodTransaction()
    {
        return $this->payment_method === self::PAYMENT_METHOD_TRANSACTION;
    }

    public function setPaymentMethodToTransaction()
    {
        $this->payment_method = self::PAYMENT_METHOD_TRANSACTION;
    }

    public function canAdminChangeStatus()
    {
        return $this->status_id === self::STATUS_NEW;
    }
}
