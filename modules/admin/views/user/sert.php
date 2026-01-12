<?php

use app\models\Courses;
use app\models\PaymentStatus;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\VarDumper;
use yii\web\JqueryAsset;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Пользователи';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">


    <?php Pjax::begin(); ?>

    <div class="buttons">
        <?= Html::a("Вернутся к пользователями", ['/course-admin/user'], 
        ['class' => 'btn btn-success']) ?>
        <Button class="btn btn-success" onclick="window.print()">Напечатать</Button>
    </div>
    <div class="d-flex flex-column text-center maintext">
        <?= $user->name ?>
        <span>Закончил курс</span>
        <?= $course->name ?>
        <span>Код Сертификата</span>
        <?= $newId ?>
        <div d-flex>
            <span>Длительность курса <?= $course->hours ?> часов</span>
            <span>Дата конца курса <?= $course->end_date ?></span>
        </div>
        <div class="d-flex gap-people">
            <div class="d-flex flex-column gap-5">
                <p>Испольнительный директор</p>
                <p>Эмили Джонсон</p>
            </div>
            <div class="d-flex flex-column gap-5">
                <p>Куратор курса</p>
                <p>Джог Стен</p>
            </div>
        </div>
    </div>


    <?php Pjax::end(); ?>

</div>

<?php

?>