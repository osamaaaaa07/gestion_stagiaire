<!DOCTYPE html>
<html>
<head>
    <title>Modifier Formation</title>
</head>
<body>

<h2>✏️ Modifier la formation</h2>

<form method="POST" action="/formations/update/{{ $formation->id }}">
@csrf

Nom:
<input type="text" name="name" value="{{ $formation->name }}"><br><br>

Description:
<textarea name="description" rows="4" cols="50">{{ $formation->description }}</textarea><br><br>

<button type="submit">Modifier</button>
</form>

</body>
</html>
