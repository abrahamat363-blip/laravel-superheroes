<!DOCTYPE html>
<html>
<head>
    <title>Agregar Superhéroe</title>
</head>
<body>
<h1>Agregar Superhéroe</h1>
<a href="{{ route('superheroes.index') }}">Volver</a>

@if ($errors->any())
<ul style="color:red">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
@endif


<form action="{{ route('superheroes.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<p>Nombre Real: <input type="text" name="real_name" value="{{ old('real_name') }}"></p>
<p>Nombre de Héroe: <input type="text" name="hero_name" value="{{ old('hero_name') }}"></p>
<p>Foto: <input type="file" name="photo_file" required></p>
<p>Información Adicional: <textarea name="additional_info">{{ old('additional_info') }}</textarea></p>
<button type="submit">Agregar</button>
</form>
</body>
</html>
