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

h1{
color:#0a3d62;
}

h2{
color:#1e3799;
}

h3{
margin-top:0;
color:#0c2461;
}

.rating{
color:#f1c40f;
font-weight:bold;
}

.btn-danger{
background:#e74c3c;
color:white;
border:none;
padding:8px 12px;
border-radius:5px;
cursor:pointer;
}

.btn-danger:hover{
background:#c0392b;
}

</style>


<div class="navbar">

<a href="/dashboard">Dashboard</a>
<a href="/peminjaman">Pinjam Buku</a>
<a href="/bookmark">Bookmark</a>

<a href="/logout" class="logout">Logout</a>

</div>


<div class="container">

<h2>Buku Bookmark</h2>

<div class="book-container">

@foreach($bookmark as $b)

<div class="card">

<h3>{{$b->Judul}}</h3>

<p><b>Penulis:</b> {{$b->Penulis}}</p>

<p><b>Tahun:</b> {{$b->TahunTerbit}}</p>

<p><b>Kategori:</b> {{$b->NamaKategori}}</p>

<p class="rating"><b>Rating:</b> {{$b->jumlah_rating}} ⭐</p>

<br>

<form action="/bookmark/hapus" method="POST">
@csrf

<input type="hidden" name="buku" value="{{$b->BukuID}}">

<button type="submit" class="btn-danger">
Batalkan Bookmark
</button>

</form>

</div>

@endforeach

</div>

</div>