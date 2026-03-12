<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{

public function login(){
    return view('auth.login');
}

public function register(){
    return view('auth.register');
}

public function proses_register(Request $request){

$role = "peminjam";

if($request->role == "admin"){

if($request->kode_admin != "admin123"){
return redirect('/register')->with('error','Kode admin salah');
}

$role = "admin";

}

DB::table('users')->insert([
'Username'=>$request->username,
'Password'=>$request->password,
'Email'=>$request->email,
'NamaLengkap'=>$request->nama,
'Alamat'=>$request->alamat,
'role'=>$role
]);

return redirect('/');

}

public function proses_login(Request $request){

$user = DB::table('users')
->where('Username',$request->username)
->where('Password',$request->password)
->first();

if($user){

session([
'UserID'=>$user->UserID,
'Username'=>$user->Username,
'role'=>$user->role
]);

return redirect('/dashboard');

}else{

return redirect('/')->with('error','Login gagal');

}

}

public function logout(Request $request)
{
    $request->session()->flush();
    return redirect('/login');
}

}