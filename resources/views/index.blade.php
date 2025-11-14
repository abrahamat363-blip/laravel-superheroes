<!DOCTYPE html>
<html>
<head>
    <title>Lista de Superhéroes</title>
</head>
<body>
<h1>Lista de Superhéroes</h1>
<a href="{{ route('superheroes.create') }}">Agregar Superhéroe</a>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="5">
<tr>
<th>ID</th>
<th>Nombre Real</th>
<th>Nombre Héroe</th>
<th>Foto</th>
<th>Acciones</th>
</tr>

@foreach($superheroes as $hero)
<tr>
<td>{{ $hero->id }}</td>
<td>{{ $hero->real_name }}</td>
<td>{{ $hero->hero_name }}</td>
<td><img src="{{ $hero->photo_url }}" width="50"></td>
<td>
<a href="{{ route('superheroes.show', $hero->id) }}">Ver</a> |
<a href="{{ route('superheroes.edit', $hero->id) }}">Editar</a> |
<form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button type="submit" onclick="return confirm('¿Seguro de eliminar?')">Eliminar</button>
</form>
</td>
</tr>
@endforeach

</table>
</body>
</html>
