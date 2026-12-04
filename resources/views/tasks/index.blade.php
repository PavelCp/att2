@extends('layouts.tasks')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Lista sarcinilor</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Adaugă sarcină</a>
</div>
{{-- Filtrare după categorie --}}
<form method="GET" class="mb-3">
    <div class="input-group">
        <select name="category" class="form-select">
            <option value=""><- Toate categoriile -></option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id_category }}"
                    {{ request('category') == $cat->id_category ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        <button class="btn btn-secondary" type="submit">Filtrează</button>
    </div>
</form>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Titlu</th>
            <th>Categorie</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Acțiuni</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>{{ $task->category->name }}</td>
            <td>{{ $task->deadline ?? '-' }}</td>
            <td>
                <span class="badge {{ $task->status ? 'bg-success' : 'bg-secondary' }}">
                    {{ $task->status ? 'Finalizată' : 'Nefinalizată' }}
                </span>
            </td>
            <td>
                {{-- Toggle status --}}
                <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="d-inline">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm btn-warning">Toggle</button>
                </form>
                {{-- Edit --}}
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-info">Edit</a>
                {{-- Delete --}}
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Ștergi sarcina?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Șterge</button>
                </form>
            </td>
        </tr>
        @empty
            <tr><td colspan="5" class="text-center">Nu există sarcini.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection