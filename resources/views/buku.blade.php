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

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

table th{
background:#0a3d62;
color:white;
padding:10px;
}

table td{
padding:10px;
border-bottom:1px solid #ddd;
}

table tr:hover{
background:#f2f6ff;
}

.edit{
color:#1e90ff;
font-weight:bold;
margin-right:10px;
}

.hapus{
color:#e74c3c;
font-weight:bold;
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

<h2>Pendataan Buku</h2>

<div class="card">

<form action="/buku/tambah" method="POST">
@csrf

<label>Judul Buku</label>
<input type="text" name="judul" placeholder="Judul Buku">

<br><br>

<label>Penulis</label>
<input type="text" name="penulis" placeholder="Penulis">

<br><br>

<label>Penerbit</label>
<input type="text" name="penerbit" placeholder="Penerbit">

<br><br>

<label>Tahun</label>
<input type="number" name="tahun" placeholder="Tahun">

<br><br>

<label>Kategori</label>

<select name="kategori">
<option value="">-- Pilih Kategori --</option>

@foreach($kategori as $k)
<option value="{{$k->KategoriID}}">{{$k->NamaKategori}}</option>
@endforeach

</select>

<br><br>

<button type="submit">Tambah Buku</button>

</form>

</div>


<div class="card">

<table>

<tr>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Kategori</th>
<th>Rating</th>
<th>Ulasan</th>
<th>Aksi</th>
</tr>

@foreach($data as $b)

<tr>

<td>{{$b->Judul}}</td>
<td>{{$b->Penulis}}</td>
<td>{{$b->Penerbit}}</td>
<td>{{$b->TahunTerbit}}</td>

<td>{{$b->NamaKategori}}</td>

<td>

@if($b->rating)

⭐ {{number_format($b->rating,1)}} / 5

@else

Belum ada

@endif

</td>

<td>

{{$b->jumlah_ulasan}} komentar

</td>

<td>

<a href="/buku/edit/{{$b->BukuID}}" class="edit">Edit</a>

<a href="/buku/hapus/{{$b->BukuID}}" 
class="hapus"
onclick="return confirm('Yakin hapus?')">
Hapus
</a>

</td>

</tr>

@endforeach

</table>

</div>

</div>