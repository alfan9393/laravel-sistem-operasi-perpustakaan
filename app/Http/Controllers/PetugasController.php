<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class PetugasController extends Controller
{
    public function index()
    {
        $data = DB::table('users')->where('role','petugas')->get();
        return view('petugas',['data'=>$data]);
    }

    public function tambah(Request $request)
    {
        DB::table('users')->insert([
            'username'=>$request->username,
            'password'=>$request->password,
            'email'=>$request->email,
            'namalengkap'=>$request->nama,
            'alamat'=>$request->alamat,
            'role'=>'petugas'
        ]);

        return redirect('/petugas');
    }

    public function edit($id)
{
$data = DB::table('users')->where('UserID',$id)->first();
return view('edit_petugas', compact('data'));
}

public function update(Request $r, $id)
{
DB::table('users')->where('UserID',$id)->update([
'Username'=>$r->username,
'Password'=>$r->password,
'Email'=>$r->email,
'NamaLengkap'=>$r->nama,
'Alamat'=>$r->alamat
]);

return redirect('/petugas');
}

public function hapus($id)
{
DB::table('users')->where('UserID',$id)->delete();
return redirect('/petugas');
}

}