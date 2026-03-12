<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    public function index()
    {
        $data = DB::table('buku')
        ->leftJoin('kategoribuku_relasi','buku.BukuID','=','kategoribuku_relasi.BukuID')
        ->leftJoin('kategoribuku','kategoribuku_relasi.KategoriID','=','kategoribuku.KategoriID')
        ->leftJoin('ulasanbuku','buku.BukuID','=','ulasanbuku.BukuID')

        ->select(
            'buku.*',
            'kategoribuku.NamaKategori',
            DB::raw('AVG(ulasanbuku.Rating) as rating'),
            DB::raw('COUNT(ulasanbuku.UlasanID) as jumlah_ulasan')
        )

        ->groupBy(
            'buku.BukuID',
            'buku.Judul',
            'buku.Penulis',
            'buku.Penerbit',
            'buku.TahunTerbit',
            'kategoribuku.NamaKategori'
        )

        ->get();

        $kategori = DB::table('kategoribuku')->get();

        return view('buku', compact('data','kategori'));
    }

    public function tambah(Request $request)
    {
        $bukuID = DB::table('buku')->insertGetId([
            'Judul' => $request->judul,
            'Penulis' => $request->penulis,
            'Penerbit' => $request->penerbit,
            'TahunTerbit' => $request->tahun
        ]);

        DB::table('kategoribuku_relasi')->insert([
            'BukuID' => $bukuID,
            'KategoriID' => $request->kategori
        ]);

        return redirect('/buku');
    }

    public function hapus($id)
    {
        DB::table('kategoribuku_relasi')->where('BukuID',$id)->delete();
        DB::table('buku')->where('BukuID',$id)->delete();

        return redirect('/buku');
    }

    public function edit($id)
    {
        $buku = DB::table('buku')->where('BukuID',$id)->first();
        $kategori = DB::table('kategoribuku')->get();
        $relasi = DB::table('kategoribuku_relasi')->where('BukuID',$id)->first();

        return view('edit_buku', compact('buku','kategori','relasi'));
    }

    public function update(Request $request,$id)
    {
        DB::table('buku')->where('BukuID',$id)->update([
            'Judul' => $request->judul,
            'Penulis' => $request->penulis,
            'Penerbit' => $request->penerbit,
            'TahunTerbit' => $request->tahun
        ]);

        DB::table('kategoribuku_relasi')->where('BukuID',$id)->update([
            'KategoriID' => $request->kategori
        ]);

        return redirect('/buku');
    }
}