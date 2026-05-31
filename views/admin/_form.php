<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Request $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="request-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'status_id')->dropDownList([
        2 => 'Идет обучение',
        3 => 'Обучение завершено'
    ], [
        'id' => 'status_dropdown',
        'prompt' => 'Выберите статус'
    ]) ?>

    <div id="reason">
        <?= $form->field($model, 'reason')->textarea(['rows' => 6]) ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Отправить заявку', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php

$script = <<< JS
    function toggleReasonField() {
        var statusId = $('#status_dropdown').val();
        if (statusId == 3) {
            $('#reason').show();
        } else {
            $('#reason').hide();
        }
    }
    
    toggleReasonField();
    $('#status_dropdown').on('change', function() {
        toggleReasonField();
    })
JS;

$this->registerJs($script);
?>