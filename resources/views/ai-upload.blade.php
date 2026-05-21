<form action="{{ route('recognize') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="image" required>
    <button type="submit">Detect & Recognize</button>
</form>
