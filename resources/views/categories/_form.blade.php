<div class="mb-3">
    <label>Nume categorie</label>
    <input 
        type="text" 
        name="name" 
        class="form-control"
        value="{{ old('name', $category->name ?? '') }}"
        required
    >
</div>