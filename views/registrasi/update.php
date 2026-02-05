<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Registrasi $model */

$this->title = 'Update Registrasi: ' . $model->nama_pasien;
$this->params['breadcrumbs'][] = ['label' => 'Data Registrasi', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->nama_pasien, 'url' => ['view', 'id' => $model->id_registrasi]];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="registrasi-update container py-4">

    <!-- Header  -->
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 shadow-sm rounded-3 border-start border-warning border-5">
        <div>
            <h1 class="h4 mb-1 fw-bold text-dark"><i class="bi bi-pencil-square me-2 text-warning"></i><?= Html::encode($this->title) ?></h1>
            <p class="text-muted small mb-0">Lakukan perubahan pada data pasien di bawah ini. Pastikan informasi tetap akurat.</p>
        </div>
        <div>
            <?= Html::a('<i class="bi bi-arrow-left me-1"></i> Batal & Kembali', ['view', 'id' => $model->id_registrasi], ['class' => 'btn btn-outline-secondary btn-sm rounded-pill px-3']) ?>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Form Wrapper Card -->
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-warning"><i class="bi bi-shield-lock me-2"></i>Mode Edit Data</h6>
                    <span class="badge bg-light text-dark border">ID: #<?= $model->id_registrasi ?></span>
                </div>
                <div class="card-body p-4">
                    <?= $this->render('_form', [
                        'model' => $model,
                    ]) ?>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="text-center mt-4">
                <p class="text-muted small">
                    <i class="bi bi-info-circle me-1"></i> 
                    Terakhir diperbarui: <?= $model->update_time_at ? date('d M Y, H:i', strtotime($model->update_time_at)) : 'Belum pernah diupdate' ?>
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f0f2f5; }
    .border-warning { border-color: #ffc107 !important; }
    .text-warning { color: #ffc107 !important; }
    .btn-warning { background-color: #ffc107; border-color: #ffc107; color: #fff; }
    .btn-warning:hover { background-color: #e0a800; border-color: #d39e00; color: #fff; }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">