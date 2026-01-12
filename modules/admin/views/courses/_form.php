<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Courses $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="courses-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name', ['options' => ['class' => 'form-label fs-2']])->textInput(['maxlength' => true, 'class' => "form-control fs-2"]) ?>

    <?= $form->field($model, 'description', ['options' => ['class' => 'form-label fs-2']])->textInput(['maxlength' => true, 'class' => "form-control fs-2"]) ?>

    <?= $form->field($model, 'hours', ['options' => ['class' => 'form-label fs-2']])->textInput(['class' => "form-control fs-2"]) ?>

    <?= $form->field($model, 'img_file', ['options' => ['class' => 'form-label fs-2']])->fileInput(['class' => "form-control fs-2"]) ?>

    <?= $form->field($model, 'start_date', ['options' => ['class' => 'form-label fs-2']])->textInput(['class' => "form-control fs-2"])->widget(\yii\widgets\MaskedInput::className(), [
        'mask' => '99-99-9999',
    ]) ?>

    <?= $form->field($model, 'end_date', ['options' => ['class' => 'form-label fs-2']])->textInput(['class' => "form-control fs-2"])->widget(\yii\widgets\MaskedInput::className(), [
        'mask' => '99-99-9999',
    ]) ?>

    <?= $form->field($model, 'price', ['options' => ['class' => 'form-label fs-2']])->textInput(['maxlength' => true, 'class' => "form-control fs-2"]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>