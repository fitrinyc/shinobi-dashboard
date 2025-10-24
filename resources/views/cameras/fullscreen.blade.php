<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $camera->name }}</title>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            height: 100%;
            background-color: black;
        }
        iframe {
            width: 100vw;
            height: 100vh;
            border: none;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <iframe src="{{ $camera->embed_url }}" allowfullscreen></iframe>
</body>
</html>
