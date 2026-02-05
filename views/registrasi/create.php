<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Registrasi $model */

$this->title = 'Registrasi Pasien Baru';
$this->params['breadcrumbs'][] = ['label' => 'Data Registrasi', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="registrasi-create container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 shadow-sm rounded-3 border-start border-primary border-5">
        <div>
            <h1 class="h4 mb-1 fw-bold text-dark"><i class="bi bi-person-plus-fill me-2 text-primary"></i><?= Html::encode($this->title) ?></h1>
            <p class="text-muted small mb-0">Silakan lengkapi formulir di bawah ini untuk mendaftarkan pasien baru ke sistem.</p>
        </div>
        <div>
            <?= Html::a('<i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar', ['index'], ['class' => 'btn btn-outline-secondary btn-sm rounded-pill px-3']) ?>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
    
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-pencil-square me-2"></i>Formulir Input Data Pasien</h6>
                </div>
                <div class="card-body p-4">
                    <?= $this->render('_form', [
                        'model' => $model,
                    ]) ?>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="card mt-4 border-0 bg-info bg-opacity-10 rounded-3">
                <div class="card-body small text-info d-flex align-items-center">
                    <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                    <div>
                        <strong>Tips:</strong> Pastikan Nomor Rekam Medis dan NIK diisi dengan benar untuk menghindari duplikasi data pasien di masa mendatang.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f0f2f5;
    }

    .card {
        transition: transform 0.2s;
    }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">