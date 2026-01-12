<?php

use app\models\Courses;
use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Video $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="video-form">

    <section class="container">
        <div class="d-flex flex-column justify-content-center form-container good">
            <div class="card shadow">
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->field($model, 'courses_id', ['options' => ['class' => 'form-label fs-2']])->dropDownList(Courses::getCourses(), ["prompt" => 'Выберите курс', 'class' => "form-control fs-2"]) ?>

                    <?= $form->field($model, 'name', ['options' => ['class' => 'form-label fs-2']])->textInput(['maxlength' => true, 'class' => "form-control fs-2"]) ?>

                    <?= $form->field($model, 'description', ['options' => ['class' => 'form-label fs-2']])->textInput(['maxlength' => true, 'class' => "form-control fs-2"]) ?>

                    <?= $form->field($model, 'video_link', ['options' => ['class' => 'form-label fs-2']])->textInput(['maxlength' => true, 'class' => "form-control fs-2"]) ?>

                    <?= $form->field($model, 'hours', ['options' => ['class' => 'form-label fs-2']])->textInput(['class' => "form-control fs-2"]) ?>

                    <div class="form-group">
                        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </section>
</div>