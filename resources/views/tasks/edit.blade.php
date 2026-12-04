@extends('layouts.tasks')
@section('content')
<h2>Editează sarcină</h2>
<form action="{{ route('tasks.update', $task) }}" method="POST">
    @csrf @method('PUT')
    @include('tasks._form')
    <button class="btn btn-primary">Actualizează</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Anulează</a>
</form>
@endsection