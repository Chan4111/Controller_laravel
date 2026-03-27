<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(){
        return view('welcome');
    }
    public function showUser(string $id){
        return view('user',['id'=>$id]);
    }
    public function showAbout(){
        return view('About');
    }

}
