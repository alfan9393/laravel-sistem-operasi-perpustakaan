<style>

body{
font-family:Arial, sans-serif;
background:white;
margin:0;
}

.navbar{
background:#0a3d62;
padding:15px;
}

.navbar a{
color:white;
text-decoration:none;
margin-right:20px;
font-weight:bold;
}

.navbar a:hover{
text-decoration:underline;
}

.logout{
color:#ff6b6b;
margin-left:20px;
}

.container{
width:90%;
margin:auto;
margin-top:25px;
}

.book-container{
display:flex;
flex-wrap:wrap;
gap:20px;
}

.card{
background:white;
border-radius:8px;
padding:20px;
box-shadow:0 2px 6px rgba(0,0,0,0.1);
border-left:5px solid #1e90ff;
width:30%;
box-sizing:border-box;
}

.rating{
color:#f1c40f;
font-weight:bold;
}

</style>


<div class="navbar">

<a href="/dashboard">Dashboard</a>

@if(session('role') == 'admin')
<a href="/petugas">Tambah Petugas</a>
<a href="/barang">Pendataan Buku</a>
<a href="/laporan">Laporan Peminjaman</a>
@endif

@if(session('role') == 'petugas')
<a href="/barang">Pendataan Buku</a>
<a href="/laporan">Laporan Peminjaman</a>
@endif

@if(session('role') == 'peminjam')
<a href="/peminjaman">Pinjam Buku</a>
<a href="/bookmark">Bookmark</a>
@endif

<a href="/logout" class="logout">Logout</a>

</div>


<div class="container">

<h1>Dashboard</h1>

<h3>Selamat datang {{session('Username')}}</h3>
<p>Role anda : {{session('role')}}</p>

<hr>

@php
$terlambat = DB::table('peminjaman')
->where('StatusPeminjaman','Dipinjam')
->where('TanggalPengembalian','<',date('Y-m-d'))
->count();
@endphp

@if($terlambat > 0)

<div style="background:#ffdddd;border-left:5px solid red;padding:15px;margin-bottom:20px;color:red;font-weight:bold;">
Ada {{$terlambat}} buku yang terlambat dikembalikan!
</div>

@endif


<form method="GET" action="/dashboard" style="margin-bottom:20px">

<input 
type="text" 
name="search" 
placeholder="Cari judul buku..."
value="{{request('search')}}"
style="width:250px;padding:8px;border:1px solid #ccc;border-radius:5px"
>

<button type="submit">Cari</button>

</form>


<h2>Daftar Buku</h2>

<div class="book-container">

@foreach($buku as $b)

<div class="card">

<h3>{{$b->Judul}}</h3>

<p><b>Penulis:</b> {{$b->Penulis}}</p>
<p><b>Tahun:</b> {{$b->TahunTerbit}}</p>
<p><b>Kategori:</b> {{$b->NamaKategori}}</p>
<p class="rating">
<b>Rating:</b> {{$b->total_rating}} ⭐ ({{$b->total_review}} Review)
</p>

<p><b>Ulasan:</b></p>

{!! $b->Ulasan !!}

</div>

@endforeach

</div>

</div>