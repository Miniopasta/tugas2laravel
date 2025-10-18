@extends('layouts.app')

@section('title', 'Daftar Authors')

@section('content')
    <h1 class="mb-4 text-center">👨‍💻 Daftar Authors</h1>
    <div class="row">
        @foreach($authors as $author)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h4 class="card-title">{{ $author->name }}</h4>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $author->email }}</h6>
                        <p class="card-text"><em>{{ $author->bio }}</em></p>

                        @if($author->books->count() > 0)
                            <h6 class="mt-3">📖 Buku:</h6>
                            <ul class="list-group list-group-flush">
                                @foreach($author->books as $book)
                                    <li class="list-group-item">{{ $book->title }} ({{ $book->year }})</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">Belum ada buku.</p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
