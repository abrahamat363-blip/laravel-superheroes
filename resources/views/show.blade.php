<!DOCTYPE html>
<html>
<head>
    <title>Detalles del Superhéroe</title>
</head>
<body>
<h1>Detalles del Superhéroe</h1>
<a href="{{ route('superheroes.index') }}">Volver</a>

<p><strong>Nombre Real:</strong> {{ $superhero->real_name }}</p>
<p><strong>Nombre de Héroe:</strong> {{ $superhero->hero_name }}</p>
<p><strong>Foto:</strong><br><img src="{{ $superhero->photo_url }}" width="100"></p>
<p><strong>Información Adicional:</strong> {{ $superhero->additional_info }}</p>
</body>
</html>
