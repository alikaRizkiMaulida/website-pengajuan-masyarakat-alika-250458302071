<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class userController extends Controller
{
    public function indexUser()
    {
        $user = User::all();
        return view('admin.dataUser.indexUser', compact('user'));
    }

    public function createUser(Request $req){
        $req->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required|unique:users',
            'nik' => 'required|unique:users',
            'gender' => 'required',
            'role' => 'required',
            'password' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2084'
        ]);
        $filename = time() . '.' . $req->image->extension();
        $req->image->storeAs('public/usersImages',$filename );

        User::create([
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'nik' => $req->nik,
            'gender' => $req->gender,
            'role' => $req->role,
            'image' => $filename,
            'address' => $req->address,
            'password' => bcrypt($req->password),
        ]);
        return redirect()->back()->with('success', 'data berhasil ditambahkan');
    }
}