@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Add Book</h1>
        <form method="POST" action="{{ route('books.store') }}">
            @csrf
            @include('books.partials.form', ['book' => null, 'buttonText' => 'Create Book'])
        </form>
    </div>
@endsection
