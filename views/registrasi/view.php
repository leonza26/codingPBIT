<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Registrasi $model */

$this->title = 'Profil Pasien: ' . $model->nama_pasien;
$this->params['breadcrumbs'][] = ['label' => 'Data Registrasi', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="registrasi-view container-fluid py-4">

    <!-- Header & Navigasi -->
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 shadow-sm rounded-3 border-start border-primary border-5">
        <div>
            <h1 class="h4 mb-1 fw-bold text-dark"><i class="bi bi-person-vcard me-2 text-primary"></i>Detail Informasi Pasien</h1>
            <p class="text-muted small mb-0">ID Registrasi: #<?= $model->id_registrasi ?></p>
        </div>
        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
            <?= Html::a('<i class="bi bi-arrow-left me-1"></i> Kembali', ['index'], ['class' => 'btn btn-light btn-sm px-3 border-end']) ?>
            <?= Html::a('<i class="bi bi-pencil-square me-1"></i> Edit', ['update', 'id' => $model->id_registrasi], ['class' => 'btn btn-primary btn-sm px-3']) ?>
            <?= Html::a('<i class="bi bi-trash me-1"></i> Delete', ['delete', 'id' => $model->id_registrasi], [
                'class' => 'btn btn-danger btn-sm px-3',
                'data' => [
                    'confirm' => 'Apakah Anda yakin ingin menghapus data pasien ini?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="row">
        <!-- Kolom Profil Utama -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-info-circle me-2"></i>Data Identitas Pasien</h6>
                </div>
                <div class="card-body p-0">
                    <?= DetailView::widget([
                        'model' => $model,
                        'options' => ['class' => 'table table-hover mb-0 detail-view-table'],
                        'attributes' => [
                            [
                                'attribute' => 'nama_pasien',
                                'label' => 'Nama Pasien',
                                'format' => 'raw',
                                'value' => '<span class="h5 fw-bold text-dark">' . Html::encode($model->nama_pasien) . '</span>',
                            ],
                            [
                                'attribute' => 'no_registrasi',
                                'label' => 'Nomor Registrasi',
                                'format' => 'raw',
                                'value' => '<span class="badge bg-primary px-3 py-2 rounded-pill">' . $model->no_registrasi . '</span>',
                            ],
                            [
                                'attribute' => 'no_rekam_medis',
                                'label' => 'Nomor Rekam Medis',
                                'contentOptions' => ['class' => 'fw-bold text-primary font-monospace'],
                            ],
                            [
                                'attribute' => 'nik',
                                'label' => 'NIK (KTP)',
                            ],
                            [
                                'attribute' => 'tanggal_lahir',
                                'label' => 'Tanggal Lahir',
                                'value' => Yii::$app->formatter->asDate($model->tanggal_lahir, 'php:d F Y'),
                            ],
                        ],
                    ]) ?>
                </div>
            </div>
        </div>

        <!-- Kolom Meta Data / Log -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-3 border-top border-info border-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-muted small text-uppercase"><i class="bi bi-clock-history me-2"></i>Log Sistem</h6>
                </div>
                <div class="card-body p-0 small">
                    <table class="table mb-0 table-sm">
                        <tr class="border-bottom">
                            <td class="p-3 text-muted">Dibuat Oleh</td>
                            <td class="p-3 fw-bold text-end">User ID: <?= $model->create_by ?></td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="p-3 text-muted">Waktu Daftar</td>
                            <td class="p-3 fw-bold text-end text-success"><?= date('d/m/Y H:i', strtotime($model->create_time_at)) ?></td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="p-3 text-muted">Update Terakhir</td>
                            <td class="p-3 fw-bold text-end text-info"><?= $model->update_time_at ? date('d/m/Y H:i', strtotime($model->update_time_at)) : '-' ?></td>
                        </tr>
                        <tr>
                            <td colspan="2" class="p-3 text-center">
                                <?= Html::a('<i class="bi bi-file-earmark-medical me-2"></i>Buka Form Pengkajian', ['assessment', 'id' => $model->id_registrasi], ['class' => 'btn btn-info btn-sm w-100 text-white fw-bold rounded-pill']) ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8f9fc; }
    .detail-view-table th {
        width: 30%;
        background-color: #fcfcfc;
        color: #6e707e;
        font-weight: 600;
        font-size: 0.85rem;
        padding-left: 1.5rem !important;
    }
    .detail-view-table td {
        padding-left: 1.5rem !important;
        color: #5a5c69;
    }
    .card-header {
        border-bottom: 1px solid #f1f1f1;
    }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">