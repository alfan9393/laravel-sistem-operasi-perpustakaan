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

input{
width:100%;
padding:8px;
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
margin-top:10px;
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

.btn-edit{
background:#27ae60;
padding:6px 10px;
border-radius:5px;
color:white;
text-decoration:none;
}

.btn-hapus{
background:#e74c3c;
padding:6px 10px;
border-radius:5px;
color:white;
text-decoration:none;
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

<h2>Data Petugas</h2>

<div class="card">

<form action="/petugas/tambah" method="POST">
@csrf

<input type="text" name="username" placeholder="Username"><br><br>
<input type="text" name="password" placeholder="Password"><br><br>
<input type="text" name="email" placeholder="Email"><br><br>
<input type="text" name="nama" placeholder="Nama Lengkap"><br><br>
<input type="text" name="alamat" placeholder="Alamat"><br><br>

<button type="submit">Tambah Petugas</button>

</form>

</div>


<div class="card">

<table>

<tr>
<th>Username</th>
<th>Nama</th>
<th>Email</th>
<th>Aksi</th>
</tr>

@foreach($data as $d)

<tr>
<td>{{$d->Username}}</td>
<td>{{$d->NamaLengkap}}</td>
<td>{{$d->Email}}</td>

<td>

<a href="/petugas/edit/{{$d->UserID}}" class="btn-edit">Edit</a>

<a href="/petugas/hapus/{{$d->UserID}}" 
onclick="return confirm('Yakin ingin menghapus petugas ini?')" 
class="btn-hapus">Hapus</a>

</td>

</tr>

@endforeach

</table>

</div>

</div>