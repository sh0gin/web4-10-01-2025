<?php

use app\models\Courses;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Courses $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Courses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="courses-view">


    <div class="d-flex justify-content-between p-2">
        <?= Html::a('Студенты курса', ['/course-admin/user', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <h1>Уроки курса <?= Html::encode($this->title) ?></h1>
        <?= Html::a('Добавить урок', ['/course-admin/video/create', 'id' => $model->id], [
            'class' => 'btn btn-success',
            'data' => [
                'method' => 'post',
            ],
        ]) ?>
    </div>

    <table class="table table-striped table-hover align-middle fs-5">
        <thead class="table-light">
            <tr>
                <th>Заголовок</th>
                <th>Содержание</th>
                <th>Ссылка SuberTuber</th>
                <th>Длительность</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataProvider->models as $value) { ?>
                <tr>
                    <td><?= $value->name ?></td>
                    <td><?= $value->description ?></td>
                    <td><?= $value->video_link ?></td>
                    <td><?= $value->hours ?></td>
                    <td class="text-end">
                        <div class="btn-group" role="group">
                            <a href="/course-admin/video/view?id=<?= $value->id ?>" type="button" class="btn btn-lg btn-outline-primary no-reverse">
                                <img src="/courses/img/icons/eye.svg" alt="eye" class="action-image">
                            </a>
                            <a href="/course-admin/video/update?id=<?= $value->id ?>" type="button" class="btn btn-lg btn-outline-success no-reverse">
                                <img src="/courses/img/icons/pencil.svg" alt="eye" class="action-image">
                            </a>
                            <a href="/course-admin/video/delete?id=<?= $value->id ?>" type="button" class="btn btn-lg btn-outline-danger no-reverse">
                                <img src="/courses/img/icons/trash.svg" alt="eye" class="action-image">
                            </a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</div>