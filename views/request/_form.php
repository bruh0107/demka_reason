<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Request $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="request-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'course_name')->dropDownList([
        'oaip' => 'Основы алгоритмизации и программирования',
        'owd' => 'Основы веб-дизайна',
        'opbd' => 'Основы проектирования баз данных', ], ['prompt' => 'Выберите курс']) ?>

    <?= $form->field($model, 'start_date')->input('date', [
        'min' => date('Y-m-d'),
        'max' => date('2030-12-31'),
    ]) ?>

    <?= $form->field($model, 'payment_method')->dropDownList([
        'cash' => 'Наличными',
        'transaction' => 'Переводом по номеру телефона', ], ['prompt' => 'Выберите способ оплаты']) ?>

    <div class="form-group">
        <?= Html::submitButton('Отправить заявку', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
