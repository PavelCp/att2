<div class="mb-3">
    <label>Titlu</label>
    <input type="text" name="title" class="form-control"
           value="{{ old('title', $task->title ?? '') }}" required>
    @error('title') <div class="text-danger">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label>Descriere</label>
    <textarea name="description" class="form-control">
        {{ old('description', $task->description ?? '') }}
    </textarea>
</div>
<div class="mb-3">
    <label>Deadline</label>
    <input type="date" name="deadline" class="form-control"
           value="{{ old('deadline', $task->deadline ?? '') }}">
</div>
<div class="mb-3">
    <label>Categorie</label>
    <select name="id_category" class="form-select" required>
        <option value=""><- Alege categoria -></option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id_category }}"
                {{ old('id_category', $task->id_category ?? '') == $cat->id_category ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
    @if($categories->isEmpty())
        <div class="form-text">Nu aveți categorii. <a href="{{ route('categories.create') }}">Adăugați o categorie</a>.</div>
    @endif
    @error('id_category') <div class="text-danger">{{ $message }}</div> @enderror
</div>