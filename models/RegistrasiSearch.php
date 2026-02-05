<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Registrasi;


class RegistrasiSearch extends Registrasi
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_registrasi', 'no_registrasi', 'no_rekam_medis', 'nik', 'create_by', 'update_by'], 'integer'],
            [['nama_pasien', 'tanggal_lahir', 'create_time_at', 'update_time_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * 
     *
     * @param array 
     * @param string|null 
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Registrasi::find();


        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {   
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id_registrasi' => $this->id_registrasi,
            'no_registrasi' => $this->no_registrasi,
            'no_rekam_medis' => $this->no_rekam_medis,
            'tanggal_lahir' => $this->tanggal_lahir,
            'nik' => $this->nik,
            'create_by' => $this->create_by,
            'create_time_at' => $this->create_time_at,
            'update_by' => $this->update_by,
            'update_time_at' => $this->update_time_at,
        ]);

        $query->andFilterWhere(['ilike', 'nama_pasien', $this->nama_pasien]);

        return $dataProvider;
    }
}
