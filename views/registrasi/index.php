<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Data Registrasi Pasien';
?>

<div class="registrasi-index container-fluid py-4">

    <!-- Header Dashboard -->
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 shadow-sm rounded-3">
        <div>
            <h1 class="h4 mb-1 fw-bold text-primary"><i class="bi bi-people-fill me-2"></i><?= Html::encode($this->title) ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= Url::to(['site/index']) ?>">Home</a></li>
                    <li class="breadcrumb-item active">Registrasi</li>
                </ol>
            </nav>
        </div>
        <div>
            <?= Html::a('<i class="bi bi-plus-lg me-1"></i> Tambah Registrasi', ['create'], ['class' => 'btn btn-primary rounded-pill px-4 shadow-sm']) ?>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <?php Pjax::begin(); ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover align-middle mb-0'],
                'headerRowOptions' => ['class' => 'bg-light text-uppercase small fw-bold'],
                'summaryOptions' => ['class' => 'p-3 text-muted small border-bottom'],
                'layout' => "{summary}\n{items}\n<div class='p-3 border-top'>{pager}</div>",
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'contentOptions' => ['style' => 'width:50px;', 'class' => 'text-center text-muted'],
                    ],
                    [
                        'attribute' => 'no_registrasi',
                        'label' => 'No. Reg',
                        'contentOptions' => ['class' => 'fw-bold'],
                    ],
                    [
                        'attribute' => 'nama_pasien',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return '<div>' .
                                Html::encode($model->nama_pasien) .
                                '<div class="small text-muted">RM: ' . $model->no_rekam_medis . '</div>' .
                                '</div>';
                        }
                    ],
                    [
                        'attribute' => 'nik',
                        'label' => 'NIK',
                    ],
                    [
                        'attribute' => 'tanggal_lahir',
                        'format' => ['date', 'php:d/m/Y'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Aksi & Pengkajian',
                        'headerOptions' => ['class' => 'text-center'],
                        'contentOptions' => ['class' => 'text-center', 'style' => 'min-width: 320px;'],
                        'template' => '{assessment} {view} {update} {delete}',
                        'buttons' => [
                            // Button INPUT (Sesuai Poin 3.2.1)
                            'assessment' => function ($url, $model) {
                                return Html::a(
                                    '<i class="bi bi-file-earmark-medical me-1"></i> Input Form',
                                    ['assessment', 'id' => $model->id_registrasi],
                                    [
                                        'class' => 'btn btn-info btn-sm text-white rounded-pill px-3 shadow-sm me-1',
                                        'title' => 'Input Pengkajian Keperawatan',
                                        'data-pjax' => '0',
                                    ]
                                );
                            },
                            // Button VIEW
                            'view' => function ($url, $model) {
                                return Html::a('<i class="bi bi-eye me-1"></i> View', $url, [
                                    'class' => 'btn btn-outline-secondary btn-sm rounded-pill px-2',
                                    'title' => 'Lihat Detail',
                                ]);
                            },
                            // Button EDIT
                            'update' => function ($url, $model) {
                                return Html::a('<i class="bi bi-pencil me-1"></i> Edit', $url, [
                                    'class' => 'btn btn-outline-primary btn-sm rounded-pill px-2',
                                    'title' => 'Ubah Data',
                                ]);
                            },
                            // Button DELETE 
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="bi bi-trash me-1"></i> Delete', $url, [
                                    'class' => 'btn btn-outline-danger btn-sm rounded-pill px-2',
                                    'title' => 'Hapus Data',
                                    'data' => [
                                        'confirm' => 'Hapus data pasien ' . $model->nama_pasien . '?',
                                        'method' => 'post',
                                    ],
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>

<!-- Custom CSS untuk mempercantik -->
<style>
    body {
        background-color: #f4f7f6;
    }

    .table thead th {
        border-bottom: 2px solid #dee2e6;
        color: #495057;
        font-size: 0.75rem;
    }

    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }

    .btn-sm {
        font-size: 0.75rem;
        font-weight: 600;
    }

    .pagination {
        justify-content: flex-end;
        margin-top: 10px;
    }

    .pagination li a,
    .pagination li span {
        border-radius: 20px !important;
        margin: 0 2px;
        border: none;
        background: #eee;
        color: #666;
        padding: 5px 12px;
    }

    .pagination li.active span {
        background: #0d6efd;
        color: white;
    }

    .btn-group-sm>.btn,
    .btn-sm {
        padding: .25rem .75rem;
    }
</style>

<!-- Load Bootstrap Icons if not exist -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">