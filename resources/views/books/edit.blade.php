@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Edit Book</h1>
        <form method="POST" action="{{ route('books.update', $book) }}">
            @csrf
            @method('PUT')
            @include('books.partials.form', ['buttonText' => 'Update Book'])
        </form>
    </div>
@endsection
