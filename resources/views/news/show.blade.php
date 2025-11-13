@extends('layouts.main')

@section('container')
<div class="max-w-4xl mx-auto px-4 py-10">

    <h1 class="text-4xl font-extrabold text-[#0A58CA] mb-8">Radar Jabodetabek</h1>

    <div class="bg-white border-2 border-[#0A58CA] p-8 rounded-xl shadow-lg">

        <h2 class="text-3xl font-extrabold text-[#0A58CA] mb-3 uppercase">
            {{ $news->title }}
        </h2>

        <p class="text-gray-600 mb-6">
            Oleh <span class="font-bold text-red-600">{{ $news->wartawan->nama }}</span> | 
            {{ $news->created_at->format('d M Y') }}
        </p>

        <p class="text-gray-900 leading-relaxed mb-8 text-lg">
            {{ $news->isi }}
        </p>

        <h3 class="text-2xl font-bold text-[#0A58CA] mb-4 border-b pb-2 border-[#0A58CA]">
            Tinggalkan Komentar
        </h3>

        <form action="{{ route('komentar.store') }}" method="POST" class="space-y-4 mb-10">
            @csrf
            <input type="hidden" name="news_id" value="{{ $news->id }}">

            <input type="text" name="nama" placeholder="Nama"
                class="w-full border-2 border-[#0A58CA] rounded-lg p-3">

            <textarea name="isi" rows="3" placeholder="Komentar"
                class="w-full border-2 border-[#0A58CA] rounded-lg p-3"></textarea>

            <button
                class="bg-[#0A58CA] text-black px-6 py-3 rounded-lg shadow hover:bg-blue-800 font-bold">
                Kirim
            </button>
        </form>

        <h3 class="text-2xl font-bold text-[#0A58CA] mb-4">Komentar</h3>

        @foreach ($news->komentar as $komentar)
            <div class="flex items-start gap-3 bg-gray-100 border border-[#0A58CA] p-4 rounded-xl mb-3">
                <div class="bg-[#0A58CA] text-white rounded-full w-10 h-10 flex items-center justify-center font-bold">
                    {{ strtoupper(substr($komentar->nama,0,1)) }}
                </div>
                <div>
                    <p class="font-bold">{{ $komentar->nama }}</p>
                    <p>{{ $komentar->isi }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection