<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    private function dataMahasiswa(): array
    {
        return [
            'nama'  => 'M. Ivan Dayu Estiawan',
            'nim'   => '25.230.0000',
            'kelas' => '3P51',
            'prodi' => 'Sistem Informasi',
        ];
    }

    public function index()
    {
        $data = $this->dataMahasiswa();
        $data['title']      = 'Dashboard';
        $data['jmlMatkul']  = 6;
        $data['jmlTugas']   = 4;
        $data['semester']   = 3;

        return view('dashboard', $data);
    }

    public function profil()
    {
        $data = $this->dataMahasiswa();
        $data['title'] = 'Profil Mahasiswa';

        return view('profil', $data);
    }
}