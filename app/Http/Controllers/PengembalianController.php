<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{

public function index()
{

$data = DB::table('peminjaman')

->join('buku','buku.BukuID','=','peminjaman.BukuID')
->join('users','users.UserID','=','peminjaman.UserID')

->where('peminjaman.StatusPeminjaman','Proses')

->select(
'peminjaman.PeminjamanID',
'buku.Judul',
'users.Username',
'peminjaman.TanggalPeminjaman',
'peminjaman.TanggalPengembalian'
)

->orderBy('peminjaman.PeminjamanID','desc')

->get();

$total = DB::table('peminjaman')
->where('StatusPeminjaman','Proses')
->count();

return view('proses',[
'data'=>$data,
'total'=>$total
]);

}

public function acc($id)
{

DB::table('peminjaman')

->where('PeminjamanID',$id)

->update([

'StatusPeminjaman'=>'Dikembalikan',
'TanggalDikembalikan'=>date('Y-m-d')

]);

return back();

}

}