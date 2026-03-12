<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $buku = DB::table('buku')

        ->leftJoin('kategoribuku_relasi','kategoribuku_relasi.BukuID','=','buku.BukuID')
        ->leftJoin('kategoribuku','kategoribuku.KategoriID','=','kategoribuku_relasi.KategoriID')

        ->leftJoin(DB::raw('
            (SELECT BukuID,
            SUM(Rating) as total_rating,
            COUNT(Rating) as total_review
            FROM ulasanbuku
            GROUP BY BukuID) as rating
        '),'rating.BukuID','=','buku.BukuID')

        ->leftJoin(DB::raw('
            (SELECT ulasanbuku.BukuID,
            GROUP_CONCAT(CONCAT(users.Username," : ",ulasanbuku.Ulasan) SEPARATOR "<br>") as semua_ulasan
            FROM ulasanbuku
            JOIN users ON users.UserID = ulasanbuku.UserID
            GROUP BY ulasanbuku.BukuID) as ulasan
        '),'ulasan.BukuID','=','buku.BukuID')

        ->when($search,function($query,$search){
            return $query->where('buku.Judul','like','%'.$search.'%');
        })

        ->select(
            'buku.BukuID',
            'buku.Judul',
            'buku.Penulis',
            'buku.TahunTerbit',
            'kategoribuku.NamaKategori',
            DB::raw('COALESCE(rating.total_rating,0) as total_rating'),
            DB::raw('COALESCE(rating.total_review,0) as total_review'),
            DB::raw('ulasan.semua_ulasan as Ulasan')
        )

        ->orderBy('buku.BukuID','desc')

        ->get();

        return view('dashboard',[
            'buku'=>$buku
        ]);
    }
}