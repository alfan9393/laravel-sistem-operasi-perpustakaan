<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UlasanController extends Controller
{

public function index(){

$ulasan = DB::table('ulasanbuku')
->join('users','users.UserID','=','ulasanbuku.UserID')
->join('buku','buku.BukuID','=','ulasanbuku.BukuID')
->select(
'users.Username',
'buku.Judul',
'ulasanbuku.Ulasan',
'ulasanbuku.Rating'
)
->get();

return view('ulasan.index',[
'ulasan'=>$ulasan
]);

}


public function tambah(Request $request){

$request->validate([
'buku' => 'required',
'rating' => 'required',
'ulasan' => 'required'
]);

$user = session('UserID');

$cek = DB::table('ulasanbuku')
->where('UserID',$user)
->where('BukuID',$request->buku)
->first();

if($cek){

DB::table('ulasanbuku')
->where('UserID',$user)
->where('BukuID',$request->buku)
->update([
'Ulasan' => $request->ulasan,
'Rating' => $request->rating
]);

}else{

DB::table('ulasanbuku')->insert([
'UserID' => $user,
'BukuID' => $request->buku,
'Ulasan' => $request->ulasan,
'Rating' => $request->rating
]);

}

return redirect('/peminjaman')->with('success','Ulasan berhasil disimpan');

}


public function hapus($id){

DB::table('ulasanbuku')
->where('UserID',session('UserID'))
->where('BukuID',$id)
->delete();

return redirect('/peminjaman')->with('success','Ulasan berhasil dihapus');

}

}