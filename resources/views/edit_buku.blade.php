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
.card{
background:white;
border-radius:8px;
padding:20px;
margin-bottom:20px;
box-shadow:0 2px 6px rgba(0,0,0,0.1);
border-left:5px solid #1e90ff;
max-width:500px;
}

input, select{
width:100%;
padding:8px;
margin-top:5px;
border:1px solid #ccc;
border-radius:5px;
}

button{
background:#1e90ff;
color:white;
border:none;
padding:8px 15px;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#0c7cd5;
}

h2{
color:#0a3d62;
}

</style>


<div class="navbar">

<a href="/dashboard">Dashboard</a>

@if(session('role') == 'admin')
<a href="/petugas">Tambah Petugas</a>
<a href="/buku">Pendataan Buku</a>
<a href="/laporan">Laporan Peminjaman</a>
@endif

@if(session('role') == 'petugas')
<a href="/buku">Pendataan Buku</a>
<a href="/laporan">Laporan Peminjaman</a>
@endif

@if(session('role') == 'peminjam')
<a href="/pinjam">Pinjam Buku</a>
@endif

<a href="/logout" class="logout">Logout</a>

</div>


<div class="container">

<h2>Edit Data Buku</h2>

<div class="card">

<form action="/buku/update/{{$buku->BukuID}}" method="POST">

@csrf

<label>Judul</label>
<input type="text" name="judul" value="{{$buku->Judul}}">

<br><br>

<label>Penulis</label>
<input type="text" name="penulis" value="{{$buku->Penulis}}">

<br><br>

<label>Penerbit</label>
<input type="text" name="penerbit" value="{{$buku->Penerbit}}">

<br><br>

<label>Tahun</label>
<input type="number" name="tahun" value="{{$buku->TahunTerbit}}">

<br><br>

<label>Kategori</label>

<select name="kategori">

@foreach($kategori as $k)

<option value="{{$k->KategoriID}}"
@if($relasi && $k->KategoriID == $relasi->KategoriID) selected @endif>

{{$k->NamaKategori}}

</option>

@endforeach

</select>

<br><br>

<button type="submit">Update Buku</button>

</form>

</div>

</div>