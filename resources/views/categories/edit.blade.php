@extends('layouts.tasks')
@section('content')
<h2>Editează categorie</h2>
<form action="{{ route('categories.update', $category->id_category) }}" method="POST">
    @csrf
    @method('PUT')
    @include('categories._form')
    <button class="btn btn-primary">Actualizează</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Anulează</a>
</form>
@endsection