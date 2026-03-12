<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KoleksiController extends Controller{

public function index(){

$bookmark = DB::table('koleksipribadi')
->join('buku','buku.BukuID','=','koleksipribadi.BukuID')

->leftJoin('kategoribuku_relasi','kategoribuku_relasi.BukuID','=','buku.BukuID')
->leftJoin('kategoribuku','kategoribuku.KategoriID','=','kategoribuku_relasi.KategoriID')

->leftJoin('ulasanbuku','ulasanbuku.BukuID','=','buku.BukuID')

->select(
'buku.BukuID',
'buku.Judul',
'buku.Penulis',
'buku.TahunTerbit',
'kategoribuku.NamaKategori',
DB::raw('ROUND(AVG(ulasanbuku.Rating)) as jumlah_rating')
)

->where('koleksipribadi.UserID',session('UserID'))

->groupBy(
'buku.BukuID',
'buku.Judul',
'buku.Penulis',
'buku.TahunTerbit',
'kategoribuku.NamaKategori'
)

->get();

return view('bookmark',[
'bookmark'=>$bookmark
]);

}


public function tambah(Request $request){

$cek = DB::table('koleksipribadi')
->where('UserID', session('UserID'))
->where('BukuID', $request->buku)
->first();

if(!$cek){

DB::table('koleksipribadi')->insert([
'UserID' => session('UserID'),
'BukuID' => $request->buku
]);

}

return redirect('/bookmark');

}


public function hapus(Request $request){

DB::table('koleksipribadi')
->where('UserID', session('UserID'))
->where('BukuID', $request->buku)
->delete();

return redirect('/bookmark');

}

}