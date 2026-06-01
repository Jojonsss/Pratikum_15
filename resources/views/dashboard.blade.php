<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laravel Database Basic</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 5px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        th {
            background: #4e73df;
            color: white;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            font-size: 13px;
        }

        .published {
            background: #1cc88a;
        }

        .draft {
            background: #f6c23e;
        }

        .info-box {
            background: #eaf2ff;
            padding: 15px;
            border-left: 5px solid #4e73df;
            margin-bottom: 20px;
        }

        a {
            color: #4e73df;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Laravel Database Basic</h1>
    <p class="subtitle">
        Praktikum koneksi database, migration, model, seeder, dan menampilkan data dari database.
    </p>

    <div class="info-box">
        Login sebagai: <b>{{ auth()->user()->name ?? 'User' }}</b><br>
        Total Kategori: <b>{{ $categories->count() }}</b><br>
        Total Artikel: <b>{{ $articles->count() }}</b>
    </div>

    <h2>Data Kategori</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Slug</th>
                <th>Deskripsi</th>
                <th>Jumlah Artikel</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->slug }}</td>
                    <td>{{ $category->description }}</td>
                    <td>{{ $category->articles_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Data kategori belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Data Artikel</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Artikel</th>
                <th>Kategori</th>
                <th>Author</th>
                <th>Status</th>
                <th>Isi Singkat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($articles as $article)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $article->title }}</td>
                    <td>{{ $article->category->name ?? '-' }}</td>
                    <td>{{ $article->author }}</td>
                    <td>
                        <span class="badge {{ $article->status }}">
                            {{ $article->status }}
                        </span>
                    </td>
                    <td>{{ Str::limit($article->content, 80) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Data artikel belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
</div>

</body>
</html>