<?php
namespace App\Http\Controllers;

class frontController extends Controller
{
    public function indexFront()
    {
        return view('admin.index');
    }
}
