<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Авторизация';
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'email', ['options' => ['class' => 'form-label fs-2']])->textInput(['maxlength' => true, 'class' => "form-control fs-2"]) ?>

    <?= $form->field($model, 'password', ['options' => ['class' => 'form-label fs-2']])->textInput(['maxlength' => true, 'class' => "form-control fs-2"]) ?>
    <div class="form-group">
        <?= Html::submitButton('Войти', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>