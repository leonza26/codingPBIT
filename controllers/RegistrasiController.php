<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\DataForm;
use app\models\Registrasi;
use yii\filters\VerbFilter;
use app\models\RegistrasiSearch;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;


class RegistrasiController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

  
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Registrasi::find(),
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id_registrasi' => SORT_DESC,
                ]
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

   
    public function actionCreate()
    {
        $model = new Registrasi();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', "Pasien berhasil didaftarkan.");
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

   
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    
    public function actionAssessment($id)
    {
        $model = $this->findModel($id);

        $dataForm = DataForm::find()->where(['id_registrasi' => $id])->one();

        if (!$dataForm) {
            $dataForm = new DataForm();
            $dataForm->id_registrasi = $id;
            $dataForm->id_form = 1; 
        }

        if ($this->request->isPost) {

            $postedData = $this->request->post('Form');

            $dataForm->data = $postedData; 
            $dataForm->is_delete = false;
            $dataForm->create_by = 1; // 

            if ($dataForm->save()) {
                Yii::$app->session->setFlash('success', "Data Pengkajian Berhasil Disimpan.");
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', "Gagal menyimpan: " . json_encode($dataForm->errors));
            }
        }

        return $this->render('assessment', [
            'model' => $model,
            'dataForm' => $dataForm,
        ]);
    }

 
    protected function findModel($id)
    {
        if (($model = Registrasi::findOne(['id_registrasi' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Halaman tidak ditemukan.');
    }
}
