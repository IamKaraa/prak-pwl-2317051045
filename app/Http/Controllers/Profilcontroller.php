<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Profilcontroller extends Controller
{
    public function profile(){

        $data = [
            'nama'=> 'Satria Bima Bagaskara',
            'npm' => '2317051045',
            'kelas' => 'B'
        ];

        return view('profile',$data);
    }
}
