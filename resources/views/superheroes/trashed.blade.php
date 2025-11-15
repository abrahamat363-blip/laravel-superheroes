<h1>Superhéroes Eliminados</h1>
<a href="{{ route('superheroes.index') }}">Ver Activos</a>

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
<td><img src="{{ asset('storage/' . $hero->photo_url) }}" width="50"></td>
<td>
<form action="{{ route('superheroes.restore', $hero->id) }}" method="POST">
@csrf
<button type="submit">Restaurar</button>
</form>
</td>
</tr>
@endforeach
</table>
