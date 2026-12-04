@extends('layouts.tasks')
@section('content')
<h2>Adaugă categorie</h2>
<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    @include('categories._form')
    <button class="btn btn-primary">Salvează</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Anulează</a>
</form>
@endsection