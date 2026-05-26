<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function belajar_segment()
    {
        $uri = service('uri');
        $parameter1 = $uri->getsegment(3);
        $parameter2 = $uri->getsegment(4);
        $parameter3 = $uri->getsegment(5);

        $data['p1'] = $parameter1;
        $data['p2'] = $parameter2;
        $data['p3'] = $parameter3;

        return view('segment_view', $data);

        
    }
    
   public function tugas()
{
    $data = [
        'mhs' => [
            ['nama' => 'Rangga', 'nilai' => 85],
            ['nama' => 'Ghali', 'nilai' => 75],
            ['nama' => 'Rafli', 'nilai' => 65],
            ['nama' => 'Sandi', 'nilai' => 40],
            ['nama' => 'Rasya', 'nilai' => 25]
        ]
    ];

    return view('foreach', $data);
}
}
