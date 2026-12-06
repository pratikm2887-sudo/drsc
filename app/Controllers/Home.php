<?php

namespace App\Controllers;
use App\Models\GetModel;

class Home extends BaseController
{
    public function index(): string
    {
        return view('login');
    }

    public function login(){
        $mobile = $this->request->getPost('Mobile');
        $pass = $this->request->getPost('pass');
        $arr = (new GetModel())->login($mobile);
        if($arr && password_verify($pass,$arr['pass'])){
            session()->regenerate();
            session()->set(['login'=>true]);
            return redirect()->to('Drsc')->with('success','धन निरंकार संदेश जी');
        }

        return redirect()->to()->with('error','Invalid credentials');

    }
}
