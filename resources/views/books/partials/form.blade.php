<div class="field">
    <label for="title">Title</label>
    <input id="title" name="title" type="text" value="{{ old('title', $book->title ?? '') }}" required>
    @error('title') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="author">Author</label>
    <input id="author" name="author" type="text" value="{{ old('author', $book->author ?? '') }}" required>
    @error('author') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="isbn">ISBN</label>
    <input id="isbn" name="isbn" type="text" value="{{ old('isbn', $book->isbn ?? '') }}" required>
    @error('isbn') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="copies">Copies</label>
    <input id="copies" name="copies" type="number" min="0" value="{{ old('copies', $book->copies ?? 0) }}" required>
    @error('copies') <div class="error-text">{{ $message }}</div> @enderror
</div>

<button type="submit">{{ $buttonText }}</button>
<a href="{{ route('books.index') }}" class="button secondary">Cancel</a>
