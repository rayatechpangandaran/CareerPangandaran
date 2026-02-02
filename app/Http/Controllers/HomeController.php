<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('public.home');
    }
    public function lamaranSaya()
    {
        return view('public.lamaranSaya');
    }
    public function lamaranDetail()
    {
        return view('public.lamaranDetail');
    }
    public function applyLamaran()
    {
        return view('public.formLamar');
    }
    public function loginComplete()
    {
        return view('public.isLogin');
    }
}