<!DOCTYPE html>
<html>
<head>
    <title>Pixel Art Result</title>
</head>
<body>
    <h1>Pixel Art Result</h1>
    <img src="{{ asset($image) }}" alt="Generated Pixel Art">
    <br><br>
    <a href="{{ route('index') }}">← Generate Another</a>
</body>
</html>