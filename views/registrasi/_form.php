<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Registrasi $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="registrasi-form card shadow-sm p-4">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6"><?= $form->field($model, 'no_registrasi')->textInput() ?></div>
        <div class="col-md-6"><?= $form->field($model, 'no_rekam_medis')->textInput() ?></div>
    </div>

    <?= $form->field($model, 'nama_pasien')->textInput(['maxlength' => true]) ?>

    <div class="row">
        <div class="col-md-6"><?= $form->field($model, 'tanggal_lahir')->input('date') ?></div>
        <div class="col-md-6"><?= $form->field($model, 'nik')->textInput() ?></div>
    </div>


    <div class="form-group mt-3">
        <?= Html::submitButton('Simpan Registrasi', ['class' => 'btn btn-success px-4']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
