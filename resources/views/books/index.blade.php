@extends('layouts.app')

@section('title', 'Daftar Books')

@section('content')
    <h1 class="mb-4 text-center">📖 Daftar Books</h1>
    <div class="row">
        @foreach($books as $book)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">Tahun: {{ $book->year }}</h6>
                        <p class="card-text">
                            ✍️ Author: <strong>{{ $book->author->name }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
