@extends('layouts.app')

@section('content')

    <div class="container mt-4">
        <h1 class="mb-4 text-center">Daftar Mata Kuliah</h1>

        <a href="{{ route('matakuliah.create') }}">Tambah Mata Kuliah Baru</a>
        <br><br>

        <div class="card shadow"></div>
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>ID</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mks as $mk)
                    <tr>
                        <td class="text-center"></tdclass>>{{ $mk->id }}</td>
                        <td>{{ $mk->nama_mk }}</td>
                        <td>{{ $mk->sks }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    </div>
@endsection