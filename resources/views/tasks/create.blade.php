@extends('layouts.tasks')
@section('content')
<h2>Adaugă sarcină</h2>
<form action="{{ route('tasks.store') }}" method="POST">
    @csrf
    @include('tasks._form')
    <button class="btn btn-primary">Salvează</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Anulează</a>
</form>
@endsection