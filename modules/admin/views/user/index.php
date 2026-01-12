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

    <h1><?= Html::encode($this->title) ?></h1>

    <?php Pjax::begin(); ?>


    <?= Html::dropDownList('List', Yii::$app->request->get()['id'] ?? null, Courses::getCourses(), ['class' => 'form-control fs-2', 'id' => 'choise-user']) ?>

    <?php // echo $this->render('_search', ['model' => $searchModel]); 
    ?>
    <table class="table table-striped table-hover align-middle fs-5">
        <thead class="table-light">
            <tr>
                <th>Email</th>
                <th>Имя</th>
                <th>Курс</th>
                <th>Дата записи</th>
                <th>Статус оплаты</th>
                <th>Сертификат</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataProvider->models as $value) { ?>

                <tr>
                    <td><?= $value['email'] ?></td>
                    <td><?= $value['name'] ?></td>
                    <td><?= $value['course_id'] ?></td>
                    <td><?= Yii::$app->formatter->asDate($value['created_at'], 'php:d-m-Y') ?></td>
                    <td><?= PaymentStatus::getTitle($value['payment_status_id']) ?></td>
                    <td><?= Courses::findOne($value['course_id'])->end_date < date('Y-m-d') 
                        ? Html::a('Сертификат', ['user/sert', 'id' => $value['user'], 'course_id' => $value['course_id']], ['class' => 'btn btn-success']) 
                        : "Недоступен"
                        ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <?php Pjax::end(); ?>

</div>

<?php

$this->registerJsFile(
    'js/user.js',
    ['depends' => [JqueryAsset::class]]
)

?>