@extends('layouts.app')

@section('title', 'Daftar Komentar')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">Daftar Komentar</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3 text-end">
        <form method="GET" action="{{ route('komentar.index') }}">
            <label for="sort">Urutkan:</label>
            <select name="sort" id="sort" onchange="this.form.submit()" class="form-select d-inline w-auto">
                <option value="desc" {{ $sort == 'desc' ? 'selected' : '' }}>Terbaru</option>
                <option value="asc" {{ $sort == 'asc' ? 'selected' : '' }}>Terlama</option>
            </select>
        </form>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr class="text-center">
                <th>Judul Berita</th>
                <th>Nama Komentator</th>
                <th>Isi Komentar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($komentar as $item)
            <tr>
                <td>{{ $item->news->judul ?? '-' }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->isi }}</td>
                <td class="text-center">
                    <form action="{{ route('komentar.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus komentar ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada komentar</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-4">
        {{ $komentar->links() }}
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $komentar->links() }}
    </div>

    <style>
        nav[role="navigation"] {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            margin-top: 1rem;
        }

        nav[role="navigation"] svg {
            width: 18px;
            height: 18px;
        }
    </style>

</div>
@endsection