<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{

public function index()
{

$data = DB::table('buku')

->leftJoin('kategoribuku_relasi','kategoribuku_relasi.BukuID','=','buku.BukuID')
->leftJoin('kategoribuku','kategoribuku.KategoriID','=','kategoribuku_relasi.KategoriID')

->whereNotIn('buku.BukuID', function($q){

$q->select('BukuID')
->from('peminjaman')
->whereIn('StatusPeminjaman',['Dipinjam','Menunggu']);

})

->select(
'buku.BukuID',
'buku.Judul',
'kategoribuku.NamaKategori'
)

->get();


$peminjaman = DB::table('peminjaman')

->join('buku','buku.BukuID','=','peminjaman.BukuID')

->leftJoin('kategoribuku_relasi','kategoribuku_relasi.BukuID','=','buku.BukuID')
->leftJoin('kategoribuku','kategoribuku.KategoriID','=','kategoribuku_relasi.KategoriID')

->leftJoin('ulasanbuku', function($join){

$join->on('ulasanbuku.BukuID','=','buku.BukuID')
     ->where('ulasanbuku.UserID','=',session('UserID'));

})

->select(
'peminjaman.*',
'buku.BukuID',
'buku.Judul',
'kategoribuku.NamaKategori',
'ulasanbuku.Ulasan',
'ulasanbuku.Rating'
)

->where('peminjaman.UserID',session('UserID'))

->orderBy('peminjaman.PeminjamanID','desc')

->get();


return view('pinjam',[
'data'=>$data,
'peminjaman'=>$peminjaman
]);

}



public function tambah(Request $request)
{

$cek = DB::table('peminjaman')
->where('UserID',session('UserID'))
->where('BukuID',$request->buku)
->whereIn('StatusPeminjaman',['Dipinjam','Menunggu'])
->first();

if($cek){
return redirect('/peminjaman');
}

DB::table('peminjaman')->insert([

'UserID'=>session('UserID'),
'BukuID'=>$request->buku,
'TanggalPeminjaman'=>date('Y-m-d'),
'TanggalPengembalian'=>$request->tgl_kembali,
'StatusPeminjaman'=>'Dipinjam'

]);

return redirect('/peminjaman');

}



public function kembalikan($id)
{

DB::table('peminjaman')

->where('PeminjamanID',$id)

->update([

'StatusPeminjaman'=>'Menunggu',
'TanggalDikembalikan'=>date('Y-m-d')

]);

return redirect('/peminjaman');

}

}