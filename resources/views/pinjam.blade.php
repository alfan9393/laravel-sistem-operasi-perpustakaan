<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            margin: 0;
        }

        .navbar {
            background: #0a3d62;
            padding: 15px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        .container {
            width: 90%;
            margin: auto;
            margin-top: 25px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            border-left: 5px solid #1e90ff;
        }

        label {
            font-weight: bold;
            color: #0a3d62;
            display: block;
            margin-top: 10px;
        }

        select, input[type="date"], input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            background: #1e90ff;
            border: none;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }

        button:hover {
            background: #0c7cd5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th {
            background: #0a3d62;
            color: white;
            padding: 10px;
            text-align: left;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        .status-menunggu { background: #6c757d; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold; }
        .status-dipinjam { background: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 5px; font-weight: bold; }
        .status-kembali { background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 5px; font-weight: bold; }
        .status-terlambat { background: #f8d7da; color: #721c24; padding: 5px 10px; border-radius: 5px; font-weight: bold; }

        .rating { color: #f1c40f; font-weight: bold; }
    </style>
</head>
<body>

<div class="navbar">
    <a href="/dashboard">Dashboard</a>
    <a href="/peminjaman">Pinjam Buku</a>
    <a href="/bookmark">Bookmark</a>
    <a href="/logout">Logout</a>
</div>

<div class="container">

    <h2>Pinjam Buku Baru</h2>
    <div class="card">
        <form action="/pinjam/tambah" method="POST" id="formPinjam">
            @csrf
            <label>Pilih Buku</label>
            <select name="buku" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($data as $b)
                    <option value="{{$b->BukuID}}">{{$b->Judul}}</option>
                @endforeach
            </select>

            <label>Tanggal Pengembalian</label>
            <input type="date" name="tgl_kembali" required>

            <br><br>
            <button type="submit" id="btnPinjam">Konfirmasi Pinjam</button>
        </form>
    </div>

    <h2>Data Riwayat Peminjaman</h2>
    <div class="card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman as $p)
                @php
                    $denda = 0;
                    $status = $p->StatusPeminjaman;
                    $today = date('Y-m-d');

                    // Logika Hitung Denda jika masih dipinjam tapi lewat batas
                    if($p->StatusPeminjaman == 'Dipinjam' && $today > $p->TanggalPengembalian){
                        $hari = floor((strtotime($today) - strtotime($p->TanggalPengembalian)) / 86400);
                        $denda = $hari * 5000;
                        $status = 'Terlambat';
                    }

                    // Logika Hitung Denda jika sudah kembali tapi telat
                    if($p->StatusPeminjaman == 'Dikembalikan' && $p->TanggalDikembalikan > $p->TanggalPengembalian){
                        $hari = floor((strtotime($p->TanggalDikembalikan) - strtotime($p->TanggalPengembalian)) / 86400);
                        $denda = $hari * 5000;
                        $status = 'Terlambat';
                    }
                @endphp
                <tr>
                    <td>{{$p->Judul}}</td>
                    <td>{{$p->NamaKategori}}</td>
                    <td>{{$p->TanggalPeminjaman}}</td>
                    <td>
                        {{ $p->TanggalDikembalikan ?? $p->TanggalPengembalian }}
                    </td>
                    <td>
                        @if($status == 'Dipinjam')
                            <span class="status-dipinjam">Dipinjam</span>
                        @elseif($status == 'Menunggu')
                            <span class="status-menunggu">Menunggu</span>
                        @elseif($status == 'Dikembalikan' || $p->StatusPeminjaman == 'Dikembalikan')
                            <span class="status-kembali">Dikembalikan</span>
                        @elseif($status == 'Terlambat')
                            <span class="status-terlambat">Terlambat</span>
                        @endif
                    </td>
                    <td>
                        @if($denda > 0)
                            <span style="color:red;font-weight:bold">Rp {{ number_format($denda, 0, ',', '.') }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($p->StatusPeminjaman == 'Dipinjam')
                            <a href="/pinjam/kembalikan/{{$p->PeminjamanID}}">
                                <button type="button">Kembalikan Buku</button>
                            </a>
                        @else
                            <form action="/bookmark/tambah" method="POST" style="display:inline;">
                                @csrf
                                <input type="hidden" name="buku" value="{{$p->BukuID}}">
                                <button type="submit" style="background:#6c757d;">📑 Bookmark</button>
                            </form>

                            <hr>

                            @if($p->Ulasan)
                                <p><b>Rating:</b> <span class="rating">{{$p->Rating}} ⭐</span></p>
                                <p><b>Ulasan:</b> {{$p->Ulasan}}</p>
                                
                                <form action="/ulasan/tambah" method="POST">
                                    @csrf
                                    <input type="hidden" name="buku" value="{{$p->BukuID}}">
                                    <select name="rating" style="width: auto;">
                                        @for($i=1; $i<=5; $i++)
                                            <option value="{{$i}}" {{$p->Rating == $i ? 'selected' : ''}}>{{$i}} ⭐</option>
                                        @endfor
                                    </select>
                                    <input type="text" name="ulasan" value="{{$p->Ulasan}}">
                                    <button type="submit" style="background:#ffc107; color:black;">Edit Ulasan</button>
                                </form>
                                <a href="/ulasan/hapus/{{$p->BukuID}}">
                                    <button style="background:#dc3545;">Hapus</button>
                                </a>
                            @else
                                <form action="/ulasan/tambah" method="POST">
@csrf
<input type="hidden" name="buku" value="{{$p->BukuID}}">

<select name="rating">
@for($i=1;$i<=5;$i++)
<option value="{{$i}}" {{$p->Rating == $i ? 'selected' : ''}}>
{{$i}} ⭐
</option>
@endfor
</select>

<input type="text" name="ulasan" value="{{$p->Ulasan}}">

<button type="submit">Edit Ulasan</button>
</form>
                            @endif
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById("formPinjam").addEventListener("submit", function(){
        let btn = document.getElementById("btnPinjam");
        btn.disabled = true;
        btn.innerText = "Memproses...";
    });
</script>

</body>
</html>