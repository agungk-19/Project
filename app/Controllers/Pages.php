<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Home | WebProgrammingGUNGSKY'
        ];

        return view('pages/home',$data);

    }


    public function about()
    {
       $data = [
            'title' => 'About | WebProgrammingGUNGSKY'
        ];

        return view('pages/about',$data);
      
    }


    public function contact()
    {
       $data = [
            'title' => 'Contact | WebProgrammingGUNGSKY'
        ];

        return view('pages/contact',$data);
      
    }

}
