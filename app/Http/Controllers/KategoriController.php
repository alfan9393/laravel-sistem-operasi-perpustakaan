<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class KategoriController extends Controller{

public function index(){

$kategori = DB::table('kategoribuku')->get();

return view('kategori.index',[
'kategori'=>$kategori
]);

}

public function tambah(){
return view('kategori.tambah');
}

public function simpan(Request $request){

DB::table('kategoribuku')->insert([
'NamaKategori'=>$request->kategori
]);

return redirect('/kategori');

}

}