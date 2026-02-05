<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Registrasi */
/* @var $existingData array */

$existingData = isset($existingData) ? $existingData : [];

$this->title = 'Pengkajian Keperawatan: ' . $model->nama_pasien;

// Helper untuk mengambil data dari JSON
function getVal($data, $key, $default = '')
{
    return isset($data[$key]) ? $data[$key] : $default;
}

function isChecked($data, $key, $value)
{
    return (isset($data[$key]) && $data[$key] == $value) ? 'checked' : '';
}

function isBoxChecked($data, $key, $value)
{
    if (!isset($data[$key]) || !is_array($data[$key])) return '';
    return in_array($value, $data[$key]) ? 'checked' : '';
}
?>

<div class="container bg-white p-4 shadow-sm border mt-3 mb-5" id="printableArea" style="max-width: 1100px; color: #000; font-family: 'Arial', sans-serif;">

    <!-- Header  -->
    <div class="row align-items-center mb-1">
        <div class="col-7">
            <h5 class="fw-bold mb-0 text-primary">PT BIGS INTEGRASI TEKNOLOGI</h5>
            <h4 class="fw-bold mb-0">PENGKAJIAN KEPERAWATAN POLIKLINIK KEBIDANAN</h4>
        </div>
        <div class="col-5 border-start ps-3 small">
            <table class="table table-sm table-borderless mb-0">
                <tr>
                    <td width="40%">Nama Lengkap</td>
                    <td>: <strong><?= Html::encode($model->nama_pasien) ?></strong></td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>: <?= date('d F Y', strtotime($model->tanggal_lahir)) ?></td>
                </tr>
                <tr>
                    <td>No. RM</td>
                    <td>: <strong><?= Html::encode($model->no_rekam_medis) ?></strong></td>
                </tr>
            </table>
        </div>
    </div>
    <hr class="border-dark opacity-100 my-2">

    <?php $form = ActiveForm::begin(['id' => 'assessment-form']); ?>

    <div class="row mb-3 small">
        <div class="col-md-4">
            Tanggal Pengkajian : <input type="text" name="Form[tgl_pengkajian]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'tgl_pengkajian', date('d/11/2024')) ?>">
        </div>
        <div class="col-md-3">
            Jam : <input type="text" name="Form[jam_pengkajian]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'jam_pengkajian', date('H:i')) ?>">
        </div>
        <div class="col-md-5 text-end">
            Poliklinik : <input type="text" name="Form[poliklinik]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'poliklinik', 'KLINIK OBGYN') ?>">
        </div>
    </div>

    <div class="bg-dark text-white p-1 mb-2 fw-bold small ps-2 text-uppercase">Pengkajian saat datang (diisi oleh perawat)</div>

    <!-- Poin 1 - 3 -->
    <div class="small mb-3">
        <div class="mb-1">
            <span class="fw-bold">1. Cara masuk :</span>
            <?php foreach (['Jalan tanpa bantuan', 'Kursi tanpa bantuan', 'Tempat tidur dorong', 'Lain-lain'] as $v): ?>
                <label class="ms-3"><input type="radio" name="Form[cara_masuk]" value="<?= $v ?>" <?= isChecked($existingData, 'cara_masuk', $v) ?>> <?= $v ?></label>
            <?php endforeach; ?>
        </div>
        <div class="mb-1">
            <span class="fw-bold">2. Anamnesis :</span>
            <label class="ms-3"><input type="radio" name="Form[anam_tipe]" value="Autoanamnesis" <?= isChecked($existingData, 'anam_tipe', 'Autoanamnesis') ?>> Autoanamnesis</label>
            <label class="ms-2"><input type="radio" name="Form[anam_tipe]" value="Aloanemnesis" <?= isChecked($existingData, 'anam_tipe', 'Aloanemnesis') ?>> Aloanemnesis</label>
            <span class="ms-3">Diperoleh : <input type="text" name="Form[anam_oleh]" class="border-0 border-bottom" style="width:100px;" value="<?= getVal($existingData, 'anam_oleh') ?>"></span>
            <span class="ms-2">Hubungan : <input type="text" name="Form[anam_hub]" class="border-0 border-bottom" style="width:100px;" value="<?= getVal($existingData, 'anam_hub') ?>"></span>
        </div>
        <div class="mb-1 ms-3">
            <span>Alergi : <input type="text" name="Form[alergi]" class="border-0 border-bottom w-75" value="<?= getVal($existingData, 'alergi') ?>"></span>
        </div>
        <div class="mb-2">
            <span class="fw-bold">3. Keluhan utama saat ini :</span>
            <input type="text" name="Form[keluhan]" class="border-0 border-bottom w-75" value="<?= getVal($existingData, 'keluhan') ?>" placeholder="flek sudah 2 hr yll...">
        </div>
    </div>

    <!-- Poin 4. Pemeriksaan Fisik Tabel -->
    <div class="fw-bold small mb-1">4. Pemeriksaan fisik :</div>
    <div class="row small mb-2 ms-2">
        <div class="col-6">a. Keadaan umum :
            <?php foreach (['Tidak tampak sakit', 'Sakit ringan', 'Sedang', 'Berat'] as $v): ?>
                <label class="ms-2"><input type="radio" name="Form[keadaan_umum]" value="<?= $v ?>" <?= isChecked($existingData, 'keadaan_umum', $v) ?>> <?= $v ?></label>
            <?php endforeach; ?>
        </div>
        <div class="col-6">b. Warna kulit :
            <?php foreach (['Normal', 'Sianosis', 'Pucat', 'Kemerahan'] as $v): ?>
                <label class="ms-2"><input type="radio" name="Form[warna_kulit]" value="<?= $v ?>" <?= isChecked($existingData, 'warna_kulit', $v) ?>> <?= $v ?></label>
            <?php endforeach; ?>
        </div>
    </div>

    <table class="table table-bordered border-dark align-middle small mb-3">
        <thead class="bg-light">
            <tr>
                <th width="25%">Kesadaran :</th>
                <th width="25%">Tanda vital :</th>
                <th width="25%">Fungsional :</th>
                <th width="25%">Antrapometri :</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="align-top">
                    <?php foreach (['Compos mentis', 'Apatis', 'Somnolent', 'Sopor', 'Soporokoma', 'Koma'] as $v): ?>
                        <div class="mb-1 ms-2"><input type="radio" name="Form[kesadaran]" value="<?= $v ?>" <?= isChecked($existingData, 'kesadaran', $v) ?>> <?= $v ?></div>
                    <?php endforeach; ?>
                </td>
                <td class="p-2 align-top">
                    <div class="mb-1">TD : <input type="text" name="Form[td]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'td') ?>"> mmHg</div>
                    <div class="mb-1">P : <input type="text" name="Form[p]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'p') ?>"> x/menit</div>
                    <div class="mb-1">N : <input type="text" name="Form[n]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'n') ?>"> x/menit</div>
                    <div class="mb-1">S : <input type="text" name="Form[s]" class="border-0 border-bottom w-25" value="<?= getVal($existingData, 's') ?>"> °C</div>
                </td>
                <td class="p-2 align-top">
                    <div class="mb-1">1. Alat bantu : <input type="text" name="Form[alat_bantu]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'alat_bantu') ?>"></div>
                    <div class="mb-1">2. Prothesa : <input type="text" name="Form[prothesa]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'prothesa') ?>"></div>
                    <div class="mb-1">3. Cacat tubuh : <input type="text" name="Form[cacat_tubuh]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'cacat_tubuh') ?>"></div>
                    <div class="mt-1 fw-bold">4. ADL :</div>
                    <label class="ms-2"><input type="radio" name="Form[adl]" value="Mandiri" <?= isChecked($existingData, 'adl', 'Mandiri') ?>> Mandiri</label>
                    <label class="ms-2"><input type="radio" name="Form[adl]" value="Dibantu" <?= isChecked($existingData, 'adl', 'Dibantu') ?>> Dibantu</label>
                    <div class="mt-1 fw-bold">5. Riwayat jatuh :</div>
                    <label class="ms-2"><input type="radio" name="Form[r_jatuh]" value="+" <?= isChecked($existingData, 'r_jatuh', '+') ?>> +</label>
                    <label class="ms-2"><input type="radio" name="Form[r_jatuh]" value="-" <?= isChecked($existingData, 'r_jatuh', '-') ?>> -</label>
                </td>
                <td class="p-2 align-top text-center">
                    <div class="mb-1">Berat badan : <input type="number" id="bb" name="Form[bb]" class="calc-imt border-0 border-bottom w-25 text-center" value="<?= getVal($existingData, 'bb') ?>"> Kg</div>
                    <div class="mb-1">Tinggi badan : <input type="number" id="tb" name="Form[tb]" class="calc-imt border-0 border-bottom w-25 text-center" value="<?= getVal($existingData, 'tb') ?>"> Cm</div>
                    <div class="mb-1 small">Panjang (PB) : <input type="text" name="Form[pb]" class="border-0 border-bottom w-25 text-center" value="<?= getVal($existingData, 'pb') ?>"> Cm</div>
                    <div class="mb-1 small">Lingkar (LK) : <input type="text" name="Form[lk]" class="border-0 border-bottom w-25 text-center" value="<?= getVal($existingData, 'lk') ?>"> Cm</div>
                    <div class="mt-2 fw-bold text-primary border-top pt-2">
                        IMT : <input type="text" id="imt_val" name="Form[imt]" class="border-0 border-bottom w-50 bg-transparent fw-bold text-center" value="<?= getVal($existingData, 'imt') ?>" readonly>
                    </div>
                    <div class="small mt-1 text-muted" style="font-size: 0.65rem;">Catatan: PB & LK Khusus Pediatri</div>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Poin c, 5 - 10 -->
    <div class="small mb-3">
        <div class="mb-1">
            <span class="fw-bold">c. Status gizi :</span>
            <?php foreach (['Ideal', 'Kurang', 'Obesitas/overweight'] as $v): ?>
                <label class="ms-3"><input type="radio" name="Form[status_gizi]" value="<?= $v ?>" <?= isChecked($existingData, 'status_gizi', $v) ?>> <?= $v ?></label>
            <?php endforeach; ?>
        </div>
        <div class="mb-1"><span class="fw-bold">5. Riwayat penyakit sekarang :</span> <input type="text" name="Form[riwayat_sekarang]" class="border-0 border-bottom w-75" value="<?= getVal($existingData, 'riwayat_sekarang') ?>"></div>
        <div class="mb-1">
            <span class="fw-bold">6. Riwayat penyakit sebelumnya :</span>
            <label class="ms-2"><input type="checkbox" name="Form[r_sebelum][]" value="DM" <?= isBoxChecked($existingData, 'r_sebelum', 'DM') ?>> DM</label>
            <label class="ms-2"><input type="checkbox" name="Form[r_sebelum][]" value="Hipertensi" <?= isBoxChecked($existingData, 'r_sebelum', 'Hipertensi') ?>> Hipertensi</label>
            <label class="ms-2"><input type="checkbox" name="Form[r_sebelum][]" value="Jantung" <?= isBoxChecked($existingData, 'r_sebelum', 'Jantung') ?>> Jantung</label>
            <span class="ms-2">Lain-lain : <input type="text" name="Form[r_sebelum_lain]" class="border-0 border-bottom" value="<?= getVal($existingData, 'r_sebelum_lain') ?>"></span>
        </div>
        <div class="mb-1">
            <span class="fw-bold">7. Riwayat penyakit :</span>
            <label class="ms-2"><input type="radio" name="Form[r_penyakit]" value="Tidak" <?= isChecked($existingData, 'r_penyakit', 'Tidak') ?>> Tidak</label>
            <label class="ms-2"><input type="radio" name="Form[r_penyakit]" value="Ya" <?= isChecked($existingData, 'r_penyakit', 'Ya') ?>> Ya</label>
        </div>
        <div class="mb-1"><span class="fw-bold">8. Riwayat penyakit keluarga :</span> <input type="text" name="Form[r_keluarga]" class="border-0 border-bottom w-75" value="<?= getVal($existingData, 'r_keluarga') ?>"></div>

        <!-- Poin 9 & 10 Dinamis -->
        <div class="row mt-2">
            <div class="col-6">
                <span class="fw-bold">9. Riwayat operasi :</span>
                <label class="ms-2"><input type="radio" name="Form[op_stat]" value="Tidak" onclick="toggleDyn('box_op', false)" <?= isChecked($existingData, 'op_stat', 'Tidak') ?>> Tidak</label>
                <label class="ms-2"><input type="radio" name="Form[op_stat]" value="Ya" onclick="toggleDyn('box_op', true)" <?= isChecked($existingData, 'op_stat', 'Ya') ?>> Ya</label>
                <div id="box_op" class="mt-1 p-2 bg-light border rounded" style="<?= getVal($existingData, 'op_stat') == 'Ya' ? '' : 'display:none;' ?>">
                    Operasi apa? <input type="text" name="Form[op_nama]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'op_nama', 'APP') ?>"><br>
                    Kapan? : <input type="text" name="Form[op_kapan]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'op_kapan', ':2017') ?>">
                </div>
            </div>
            <div class="col-6">
                <span class="fw-bold">10. Riwayat pernah dirawat di RS :</span>
                <label class="ms-2"><input type="radio" name="Form[rawat_stat]" value="Tidak" onclick="toggleDyn('box_rawat', false)" <?= isChecked($existingData, 'rawat_stat', 'Tidak') ?>> Tidak</label>
                <label class="ms-2"><input type="radio" name="Form[rawat_stat]" value="Ya" onclick="toggleDyn('box_rawat', true)" <?= isChecked($existingData, 'rawat_stat', 'Ya') ?>> Ya</label>
                <div id="box_rawat" class="mt-1 p-2 bg-light border rounded" style="<?= getVal($existingData, 'rawat_stat') == 'Ya' ? '' : 'display:none;' ?>">
                    Penyakit apa? : <input type="text" name="Form[rawat_nama]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'rawat_nama', ': post app') ?>"><br>
                    Kapan? : <input type="text" name="Form[rawat_kapan]" class="border-0 border-bottom w-50" value="<?= getVal($existingData, 'rawat_kapan', ':2017') ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- 15. Morse Fall Scale Persis Gambar -->
    <div class="fw-bold small mb-1 mt-4 border-top pt-2 text-uppercase">15. Pengkajian resiko jatuh</div>
    <div class="row g-0">
        <div class="col-9">
            <table class="table table-bordered border-dark align-middle small text-center mb-0">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="55%">Resiko</th>
                        <th width="25%">Skala</th>
                        <th width="15%">Hasil</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td class="text-start">Riwayat jatuh yang baru atau dalam 3 bulan terakhir</td>
                        <td class="text-start">Tidak=0, Ya=25</td>
                        <td><input type="number" name="Form[f1]" class="fall-in w-100 border-0 text-center" value="<?= getVal($existingData, 'f1', 25) ?>"></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td class="text-start">Diagnosa medis sekunder > 1</td>
                        <td class="text-start">Tidak=0, Ya=15</td>
                        <td><input type="number" name="Form[f2]" class="fall-in w-100 border-0 text-center" value="<?= getVal($existingData, 'f2', 15) ?>"></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td class="text-start small">
                            Alat bantu jalan:<br>
                            - Mandiri, bedrest, dibantu perawat, kursi roda = 0<br>
                            - Penopang, tongkat/walker = 15<br>
                            - Mencengkeram furniture/sesuatu untuk topangan = 15
                        </td>
                        <td class="text-start">0, 15, 15</td>
                        <td><input type="number" name="Form[f3]" class="fall-in w-100 border-0 text-center" value="<?= getVal($existingData, 'f3', 0) ?>"></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td class="text-start">Ad akses IV atau terapi heparin lock</td>
                        <td class="text-start">Tidak=0, Ya=20</td>
                        <td><input type="number" name="Form[f4]" class="fall-in w-100 border-0 text-center" value="<?= getVal($existingData, 'f4', 20) ?>"></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td class="text-start small">
                            Cara berjalan/berpindah:<br>
                            - Normal = 0<br>
                            - Lemah, langkah, diseret = 10<br>
                            - Terganggu, perlu bantuan, keseimbangan buruk = 20
                        </td>
                        <td class="text-start">0, 10, 20</td>
                        <td><input type="number" name="Form[f5]" class="fall-in w-100 border-0 text-center" value="<?= getVal($existingData, 'f5', 0) ?>"></td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td class="text-start small">
                            Status mental:<br>
                            - Orientasi sesuai kemampuan diri = 0<br>
                            - Lupa keterbatasan diri = 15
                        </td>
                        <td class="text-start">0, 15</td>
                        <td><input type="number" name="Form[f6]" class="fall-in w-100 border-0 text-center" value="<?= getVal($existingData, 'f6', 0) ?>"></td>
                    </tr>
                    <tr class="fw-bold bg-dark text-white">
                        <td colspan="3" class="text-end">NILAI TOTAL</td>
                        <td><input type="text" id="total_jatuh" name="Form[total_jatuh]" class="w-100 border-0 text-center bg-transparent text-white fw-bold" value="<?= getVal($existingData, 'total_jatuh', 60) ?>" readonly></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-3 border border-dark border-start-0 p-2 small d-flex flex-column justify-content-start">
            <div class="p-2 border border-dark mb-1 fw-bold text-center small" id="stat_0">Tidak berisiko: 0-24 <br><span class="fw-normal">Perawatan yang baik</span></div>
            <div class="p-2 border border-dark mb-1 fw-bold text-center small" id="stat_1">Resiko rendah: 25-44 <br><span class="fw-normal">Lakukan intervensi jatuh standar</span></div>
            <div class="p-2 border border-dark fw-bold text-center small" id="stat_2">Resiko tinggi: >=45 <br><span class="fw-normal">Lakukan intervensi jatuh risiko tinggi</span></div>
        </div>
    </div>

    <!-- Tanda Tangan sesuai Halaman 2 -->
    <div class="row justify-content-end mt-4 mb-4">
        <div class="col-5">
            <table class="table table-bordered border-dark small align-middle mb-0">
                <tr class="text-center fw-bold bg-light">
                    <td></td>
                    <td>Petugas</td>
                </tr>
                <tr>
                    <td class="fw-bold">Tanggal / pukul</td>
                    <td class="text-center"><input type="text" name="Form[petugas_waktu]" class="border-0 text-center w-100" value="<?= getVal($existingData, 'petugas_waktu', '13/11/2024 13:50') ?>"></td>
                </tr>
                <tr>
                    <td class="fw-bold">Nama lengkap</td>
                    <td class="text-center fw-bold text-uppercase border-bottom-0"><input type="text" name="Form[petugas_nama]" class="border-0 text-center w-100 fw-bold" value="<?= getVal($existingData, 'petugas_nama', 'PERAWAT CONTOH') ?>"></td>
                </tr>
                <tr>
                    <td class="fw-bold" style="height: 80px;">Tanda tangan</td>
                    <td></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="no-print text-center mt-5">
        <?= Html::submitButton('<i class="bi bi-save me-1"></i> Simpan Data Pengkajian', ['class' => 'btn btn-success btn-lg px-5 shadow-sm rounded-pill fw-bold']) ?>
        <button type="button" class="btn btn-primary btn-lg px-5 shadow-sm ms-2 rounded-pill fw-bold" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak PDF</button>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<script>
    // Logic Toggle Dinamis (Poin 9 & 10)
    function toggleDyn(id, show) {
        document.getElementById(id).style.display = show ? 'block' : 'none';
    }

    function calculateEverything() {
        //  Kalkulasi IMT
        let bb = parseFloat(document.getElementById('bb').value) || 0;
        let tb = parseFloat(document.getElementById('tb').value) / 100 || 0;
        let imtField = document.getElementById('imt_val');

        if (bb > 0 && tb > 0) {
            let imt = (bb / (tb * tb)).toFixed(2);
            imtField.value = imt;

            // Pilih Radio Status Gizi Otomatis berdasarkan IMT
            let statusRadios = document.getElementsByName('Form[status_gizi]');
            let label = "";
            // Sesuai gambar: Normal (18.5-25), Gemuk (25-27), Obesitas (>27)
            if (imt < 18.5) label = "Kurang";
            else if (imt <= 25.0) label = "Ideal";
            else if (imt <= 27.0) label = "Gemuk";
            else label = "Obesitas/overweight";

            statusRadios.forEach(r => {
                if (r.value === label) r.checked = true;
            });
        }

        //  Kalkulasi Morse Fall Scale
        let totalScore = 0;
        document.querySelectorAll('.fall-in').forEach(input => {
            totalScore += parseInt(input.value) || 0;
        });
        document.getElementById('total_jatuh').value = totalScore;

        // Highlight Status Resiko sesuai gambar
        document.getElementById('stat_0').style.backgroundColor = (totalScore <= 24) ? '#d4edda' : 'transparent';
        document.getElementById('stat_1').style.backgroundColor = (totalScore >= 25 && totalScore <= 44) ? '#fff3cd' : 'transparent';
        document.getElementById('stat_2').style.backgroundColor = (totalScore >= 45) ? '#f8d7da' : 'transparent';

        // Border highlight
        document.getElementById('stat_0').style.border = (totalScore <= 24) ? '2px solid #28a745' : '1px solid #000';
        document.getElementById('stat_1').style.border = (totalScore >= 25 && totalScore <= 44) ? '2px solid #ffc107' : '1px solid #000';
        document.getElementById('stat_2').style.border = (totalScore >= 45) ? '2px solid #dc3545' : '1px solid #000';
    }

    // Event Listeners
    document.querySelectorAll('input').forEach(el => {
        el.addEventListener('input', calculateEverything);
    });

    // Jalankan saat load untuk data yang sudah tersimpan
    window.onload = calculateEverything;
</script>

<style>
    @media print {

        .no-print,
        .navbar,
        .footer {
            display: none !important;
        }

        #printableArea {
            border: none !important;
            box-shadow: none !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        input {
            border: none !important;
            border-bottom: 1px solid #ccc !important;
        }
    }

    table th {
        font-size: 0.7rem !important;
        vertical-align: middle !important;
    }

    .bg-dark {
        background-color: #343a40 !important;
    }

    .form-control:focus {
        outline: none;
        box-shadow: none;
        border-color: #0d6efd;
    }

    .table-bordered border-dark td,
    .table-bordered border-dark th {
        border: 1px solid #000 !important;
    }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">