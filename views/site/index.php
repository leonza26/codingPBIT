<?php
use yii\helpers\Html;

$this->title = 'Medical Assessment System';
?>
<div class="site-index">
    <!-- Hero Section -->
    <div class="jumbotron text-center bg-transparent mt-5 mb-5 py-5">
        <h1 class="display-4 fw-bold text-primary">PT BIGS INTEGRASI TEKNOLOGI</h1>
        <p class="lead text-secondary">Sistem Pengkajian Keperawatan Poliklinik Kebidanan Modern.</p>
        <hr class="my-4" style="width: 100px; border: 2px solid #007bff; margin: auto;">
        
        <div class="row mt-5 justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 p-4 mb-4">
                    <i class="bi bi-person-plus-fill mb-3" style="font-size: 3rem; color: #007bff;"></i>
                    <h4>Registrasi Pasien</h4>
                    <p>Input data pasien baru dengan cepat dan mudah.</p>
                    <?= Html::a('Mulai Registrasi', ['registrasi/create'], ['class' => 'btn btn-primary btn-lg rounded-pill']) ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 p-4 mb-4">
                    <i class="bi bi-file-earmark-medical mb-3" style="font-size: 3rem; color: #28a745;"></i>
                    <h4>Data Registrasi</h4>
                    <p>Lihat daftar pasien dan isi form pengkajian medis.</p>
                    <?= Html::a('Lihat Data', ['registrasi/index'], ['class' => 'btn btn-outline-success btn-lg rounded-pill']) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8f9fa; }
    .card { transition: transform 0.3s; }
    .card:hover { transform: translateY(-10px); }
</style>