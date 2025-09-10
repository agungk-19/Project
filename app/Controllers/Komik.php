<?php

namespace App\Controllers;

use App\Models\KomikModel;

class Komik extends BaseController

{

    protected $komikModel;
    public function __construct()
    {
       $this-> komikModel = new KomikModel();
    }


    public function index()
    {
        // $komik =  $this->komikModel->findAll();


        $data = [
            'title' => 'Daftar Komik',
            'komik' => $this->komikModel->getKomik()

        ];

    
        

        return view ('komik/index', $data);
    }


public function detail($slug)
{
    $komik = $this->komikModel->getKomik($slug);

    if(!$komik) {
        // kalau data tidak ada, lempar ke halaman 404
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Komik dengan slug $slug tidak ditemukan");
    }

    $data = [
        'title' => 'Detail Komik',
        'komik' => $komik
    ];

    return view('komik/detail', $data);
}


public function create()
{
    //session();
    $data = [
        'title' => 'Form Tambah Data Komik',
        'validation' => \Config\Services::validation()

    ];
    return view('komik/create', $data);
}

public function save()
{
//validasi input
if(!$this->validate([
    'judul' => 'required|is_unique[komik.judul]'
])) {
    $validation = \Config\Services::validation();
    return redirect()->to('/komik/create')->withInput()->with('validation', $validation);
}

    $slug = url_title($this->request->getVar('judul'), '-', true);
    $this->komikModel->save([
        'judul' => $this->request->getVar('judul'),
        'slug' =>$slug,
        'penulis' => $this->request->getVar('penulis'),
        'penerbit' => $this->request->getVar('penerbit'),
        'sampul' => $this->request->getVar('sampul')
    ]);
    
    session()->setFlashdata('pesan', 'Data Berhasil Ditambahkan.');


    return redirect()->to('/komik');
}



public function delete($id)
{
    $this->komikModel->delete($id); 
    session()->setFlashdata('pesan', 'Data Berhasil Dihapus.');
    return redirect()->to('/komik');
}


public function edit ($slug)
{
    //session();
    $data = [
        'title' => 'Form Ubah Data Komik',
        'validation' => \Config\Services::validation(),
        'komik' => $this->komikModel->getKomik($slug)
    ];
    return view('komik/edit', $data);
}


public function update($id)
{
    if (!$this->validate([
        'judul' => "required|is_unique[komik.judul,id,{$id}]"
    ])) {
        $validation = \Config\Services::validation();
        return redirect()->to('/komik/edit/' . $this->request->getVar('slug'))
                         ->withInput()
                         ->with('validation', $validation);
    }

    $slug = url_title($this->request->getVar('judul'), '-', true);
    $this->komikModel->save([
        'id'      => $id,
        'judul'   => $this->request->getVar('judul'),
        'slug'    => $slug,
        'penulis' => $this->request->getVar('penulis'),
        'penerbit'=> $this->request->getVar('penerbit'),
        'sampul'  => $this->request->getVar('sampul')
    ]);

    session()->setFlashdata('pesan', 'Data Berhasil Diubah.');

    return redirect()->to('/komik');
}


}