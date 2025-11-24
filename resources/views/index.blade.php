<!DOCTYPE html>
<html>
<head>
    <title>Pixel Art Generator</title>
</head>
<body>
    <h1>Pixel Art Generator</h1>
    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif
    <form action="{{ route('generate') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Reference image (optional):</label>
        <input type="file" name="reference" accept="image/*">
        <br><br>
        <button type="submit">Generate Pixel Art</button>
    </form>
</body>
</html>