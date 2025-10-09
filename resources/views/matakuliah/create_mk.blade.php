@extends('layouts.app')

@section('content')

    <div class="container mt-4">
        <h1 class="mb-4 text-center">Buat Mata Kuliah Baru</h1>

        <form action="{{ route('matakuliah.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_mk">Nama Mata Kuiah: </label><br>
                <input type="text" id="nama_mk" name="nama_mk" required><br><br>
            </div>
            <div class="mb-3">
                <label for="sks">SKS</label><br>
                <input type="number" name="sks" id="id" required><br><br>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">Submit</button>
            </div>
        </form>
    </div>

@endsection