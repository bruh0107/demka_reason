<?php

use app\models\Request;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Мои заявки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="request-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php
    echo ListView::widget([
        'dataProvider' => $dataProvider,
        'options' => ['class' => 'row g-4'],
        'itemOptions' => ['class' => 'col-md-4'],
        'itemView' => function ($model, $key, $index, $widget) {
            return '
                <div class="card card-shadow h-100">
                    <div class="card-header">
                        <h5 class="card-title">Заявки № '. Html::encode($key) .'</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <p>ФИО:</p>
                            '. $model->user->full_name .'
                        </div>
                        <div class="d-flex justify-content-between">
                            <p>Дата начала:</p>
                            '. date('d.m.Y', strtotime($model->start_date)) .'
                        </div>
                        <div class="d-flex justify-content-between">
                            <p>Наименование курса:</p>
                            '. $model->displayCourseName() .'
                        </div>
                        <div class="d-flex justify-content-between">
                            <p>Способ оплаты:</p>
                            '. $model->displayPaymentMethod() .'
                        </div>
                        <div class="d-flex justify-content-between">
                            <p>Статус:</p>
                            '. $model->status->name .'
                        </div>
                        <div class="d-flex justify-content-between">
                            <p>Причина:</p>
                            '. $model->reason .'
                        </div>
                    </div>
                    <div class="card-footer">
                        ' . Html::a('Сменить статус', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) . '
                    </div>
                </div>
            ';
        }
    ]);
    ?>

<!--    --><?php //= GridView::widget([
//        'dataProvider' => $dataProvider,
//        'columns' => [
//            ['class' => 'yii\grid\SerialColumn'],
//
////            'id',
//            'user.full_name',
//            [
//                'attribute' => 'course_name',
//                'value' => static fn ($model) => $model->displayCourseName(),
//            ],
//            [
//                'attribute' => 'start_date',
//                'format' => ['date', 'php:d.m.Y'],
//            ],
//            [
//                'attribute' => 'payment_method',
//                'value' => static fn ($model) => $model->displayPaymentMethod(),
//            ],
//            [
//                'attribute' => 'status_id',
//                'value' => static fn ($model) => $model->status->name,
//            ],
//            //'reason:ntext',
//            [
//                'class' => ActionColumn::className(),
//                'urlCreator' => function ($action, Request $model, $key, $index, $column) {
//                    return Url::toRoute([$action, 'id' => $model->id]);
//                 }
//            ],
//        ],
//    ]); ?>


</div>
