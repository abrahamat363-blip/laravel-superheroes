<!DOCTYPE html>
<html>
<head>
    <title>Editar Superhéroe</title>
</head>
<body>
<h1>Editar Superhéroe</h1>
<a href="{{ route('superheroes.index') }}">Volver</a>

<form action="{{ route('superheroes.update', $superhero->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')
<p>Nombre Real: <input type="text" name="real_name" value="{{ $superhero->real_name }}"></p>
<p>Nombre de Héroe: <input type="text" name="hero_name" value="{{ $superhero->hero_name }}"></p>
<p>Foto: <input type="file" name="photo_file"></p>
<p>Foto actual:</p>
<img src="{{ asset('storage/' . $superhero->photo_url) }}" width="100">
<p>Información Adicional: <textarea name="additional_info">{{ $superhero->additional_info }}</textarea></p>
<button type="submit">Actualizar</button>
</form>
</body>
</html>
