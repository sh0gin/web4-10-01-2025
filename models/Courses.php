<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "courses".
 *
 * @property int $id
 * @property string $name
 * @property string $description
 * @property int $hours
 * @property string $img
 * @property string $start_date
 * @property string $end_date
 * @property float $price
 *
 * @property UserOrder[] $userOrders
 * @property Video[] $videos
 */
class Courses extends \yii\db\ActiveRecord
{
    public const SCENARIO_REGISTER = 'register';
    public $img_file;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'courses';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'hours', 'img', 'start_date', 'end_date', 'price'], 'required'],
            [['hours'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['price'], 'number'],
            [['name', 'description', 'img'], 'string', 'max' => 255],
            ['name', 'string', 'max' => 30],
            ['description', 'string', 'max' => 100],
            ['hours', 'compare', 'compareValue' => 10, 'operator' => '<='],
            ['img_file', 'file', 'extensions' => ['jpg', 'jpeg'], 'maxSize' => 1024*2000, "skipOnEmpty" => false, "on" => self::SCENARIO_REGISTER],
            ['img_file', 'file', 'extensions' => ['jpg', 'jpeg'], 'maxSize' => 1024*2000, "skipOnEmpty" => true],
            ['price', 'number', 'min' => 100.00, 'numberPattern' => '/^\d{3}\.\d{2}$/', "message" => 'формат xxx.xx и больше 100'],
            [['end_date', "start_date"], 'validateDate'],
        ];
    }

    public function validateDate($attribute, $params) {
        $dateString = $this->$attribute;
        $date = \DateTime::createFromFormat('d-m-Y', $dateString);
        if (!$date || Yii::$app->formatter->asDate($date, 'php:d-m-Y') != $dateString) {
            $this->addError($attribute, 'Дата должна быть валидной');
        }
        if ($this->isNewRecord) {
            if ($date < new \DateTime()) {
                $this->addError($attribute, 'Дата уже прошла');
            }
        }
    }
    
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название курса',
            'description' => 'Описание курса',
            'hours' => 'Продолжительность (в часах)',
            'img' => 'Обложка курса (изображение)',
            'img_file' => 'Обложка курса (изображение)',
            'start_date' => 'Дата начала',
            'end_date' => 'Дата окончание',
            'price' => 'Цена',
        ];
    }

    /**
     * Gets query for [[UserOrders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserOrders()
    {
        return $this->hasMany(UserOrder::class, ['course_id' => 'id']);
    }
 
    /**
     * Gets query for [[Videos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVideos()
    {
        return $this->hasMany(Video::class, ['courses_id' => 'id']);
    }

    public static function getCourses() {
        return self::find()->select("name")->indexBy('id')->column();
    }

    public static function getName($id) {
        return self::findOne($id)->name;
    }

    public function upload() {
        $this->img_file->saveAs('img' . $this->img_file->name);
        $img = file_get_contents('img' . $this->img_file->name);
        $im = imagecreatefromstring($img);

        $width = imagesx($im);
        $height = imagesy($im);
        $maxWidth = 300;
        $maxHeight = 300;
        $ratioHeight = $maxHeight / $height;
        $ratioWidth = $maxWidth / $width;
        $ratio = min($ratioHeight, $ratioWidth);
        $newWidth = (int) ($ratio * $width);
        $newHeight = (int) ($ratio * $height);

        $thumb = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($thumb, $im, 0,0,0,0, $newWidth, $newHeight, $width, $height);
        $path = 'mpic_' . Yii::$app->security->generateRandomString(5) . ".jpeg";
        imagejpeg($thumb, 'img/' . $path);
        return $path;

    }
}
