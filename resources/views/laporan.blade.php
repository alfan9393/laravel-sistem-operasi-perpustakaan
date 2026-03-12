<style>

body { font-family: Arial, sans-serif; background: #f4f6fb; margin: 0; }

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
padding:20px;
border-radius:8px;
margin-bottom:20px;
box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th{
background:#0a3d62;
color:white;
padding:12px;
text-align:left;
}

td{
padding:12px;
border-bottom:1px solid #eee;
}

.btn{
border:none;
padding:8px 16px;
border-radius:4px;
cursor:pointer;
font-weight:bold;
text-decoration:none;
display:inline-block;
}

.btn-terima{
background:#2980b9;
color:white;
}

.status-badge{
padding:5px 10px;
border-radius:4px;
font-size:12px;
font-weight:bold;
color:white;
}

.status-dipinjam{
background:#f1c40f;
color:black;
}

.status-proses{
background:#f39c12;
}

.status-kembali{
background:#27ae60;
}

.status-terlambat{
background:#e74c3c;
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

<h2>Laporan Peminjaman Buku</h2>

@php
$totalMenunggu = DB::table('peminjaman')
->where('StatusPeminjaman','Menunggu')
->count();
@endphp

<div class="card">
<strong>Total Pengembalian Menunggu ACC :</strong> {{ $totalMenunggu }}
</div>


<div class="card">

<form method="GET" action="/laporan">

<label>Filter Tanggal Pengembalian</label>
<input type="date" name="tanggal" value="{{ request('tanggal') }}">

<br><br>

<button type="submit" class="btn btn-terima">Filter</button>
<a href="/laporan" class="btn" style="background:#6c757d;color:white;">Reset</a>

</form>

</div>


<table>

<thead>
<tr>
<th>Nama User</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@forelse($data as $d)

@php
$terlambat = ($d->StatusPeminjaman == 'Dipinjam' && $d->TanggalPengembalian < date('Y-m-d'));
@endphp

<tr>

<td>{{ $d->NamaLengkap }}</td>

<td>{{ $d->Judul }}</td>

<td>{{ $d->TanggalPeminjaman }}</td>

<td>{{ $d->TanggalDikembalikan ?? '-' }}</td>

<td>

@if($terlambat)

<span class="status-badge status-terlambat">Terlambat</span>

@elseif($d->StatusPeminjaman == 'Dipinjam')

<span class="status-badge status-dipinjam">Dipinjam</span>

@elseif($d->StatusPeminjaman == 'Menunggu')

<span class="status-badge status-proses">Menunggu ACC</span>

@elseif($d->StatusPeminjaman == 'Dikembalikan')

<span class="status-badge status-kembali">Dikembalikan</span>

@endif

</td>

<td>

@if($d->StatusPeminjaman == 'Menunggu')

<a href="/laporan/terima/{{ $d->PeminjamanID }}" class="btn btn-terima">
ACC Pengembalian
</a>

@else

-

@endif

</td>

</tr>

@empty

<tr>
<td colspan="6" style="text-align:center;">
Tidak ada data peminjaman
</td>
</tr>

@endforelse

</tbody>

</table>

</div>