<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{

public function index(Request $request)
{

$query = DB::table('peminjaman')
->join('users','users.UserID','=','peminjaman.UserID')
->join('buku','buku.BukuID','=','peminjaman.BukuID')
->select(
'peminjaman.*',
'users.NamaLengkap',
'buku.Judul'
);

if($request->tanggal){
$query->whereDate('peminjaman.TanggalDikembalikan',$request->tanggal);
}

$data = $query
->orderBy('peminjaman.PeminjamanID','desc')
->get();

return view('laporan',compact('data'));

}


public function terima($id)
{

DB::table('peminjaman')
->where('PeminjamanID',$id)
->update([
'StatusPeminjaman' => 'Dikembalikan'
]);

return redirect('/laporan');

}

}