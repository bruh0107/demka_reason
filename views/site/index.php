<?php

/** @var yii\web\View $this */

use yii\bootstrap5\Carousel;

$this->title = 'My Yii Application';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Корочки.есть!</h1>

        <p class="lead">Записывайтесь на курс и получайте знания.</p>
    </div>

    <div class="body-content d-flex justify-content-center">

        <?=
            Carousel::widget([
                'items' => [
                    '<img style="aspect-ratio: 16/9" class="w-100 object-fit-cover" src="/web/images/slide1.jpg" alt="slide1">',
                    '<img style="aspect-ratio: 16/9" class="w-100 object-fit-cover" src="/web/images/slide2.jpg" alt="slide2">',
                    '<img style="aspect-ratio: 16/9" class="w-100 object-fit-cover" src="/web/images/slide3.jpg" alt="slide3">',
                    '<img style="aspect-ratio: 16/9" class="w-100 object-fit-cover" src="/web/images/slide4.jpg" alt="slide4">',
                ],
                'options' => [
                    'class' => 'w-75',
                    'data-bs-ride' => 'carousel',
                    'data-bs-interval' => '3000',
                ]
            ])
        ?>

    </div>
</div>
