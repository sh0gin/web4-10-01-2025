<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "courses2".
 *
 * @property int $id
 * @property string $name
 * @property string $description
 * @property int $hours
 * @property string $img
 * @property string $start_date
 * @property string $end_date
 * @property float $price
 */
class Courses2 extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'courses2';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'description', 'hours', 'img', 'start_date', 'end_date', 'price'], 'required'],
            [['hours'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['price'], 'number'],
            [['name', 'description', 'img'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'description' => 'Description',
            'hours' => 'Hours',
            'img' => 'Img',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'price' => 'Price',
        ];
    }

}
