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
box-shadow:0 2px 6px rgba(0,0,0,0.1);
border-left:5px solid #1e90ff;
max-width:500px;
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

h2{
color:#0a3d62;
}

</style>


<div class="navbar">

<a href="/dashboard">Dashboard</a>

@if(session('role') == 'admin')
<a href="/petugas">Tambah Petugas</a>
<a href="/buku">Pendataan Buku</a>
<a href="/laporan">Generate Laporan</a>
@endif

@if(session('role') == 'petugas')
<a href="/buku">Pendataan Buku</a>
<a href="/laporan">Generate Laporan</a>
@endif

<a href="/logout" class="logout">Logout</a>

</div>


<div class="container">

<h2>Edit Data Petugas</h2>

<div class="card">

<form action="/petugas/update/{{$data->UserID}}" method="POST">
@csrf

Username
<br>
<input type="text" name="username" value="{{$data->Username}}">
<br><br>

Password
<br>
<input type="text" name="password" value="{{$data->Password}}">
<br><br>

Email
<br>
<input type="text" name="email" value="{{$data->Email}}">
<br><br>

Nama Lengkap
<br>
<input type="text" name="nama" value="{{$data->NamaLengkap}}">
<br><br>

Alamat
<br>
<input type="text" name="alamat" value="{{$data->Alamat}}">
<br><br>

<button type="submit">Update Petugas</button>

</form>

</div>

</div>