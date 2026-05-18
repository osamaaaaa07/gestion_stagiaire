<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Stagiaire</title>
</head>
<body>

<h2>➕ Ajouter un stagiaire</h2>

<form method="POST" action="/stagiaires/store">
@csrf

Nom:
<input type="text" name="nom"><br><br>

Prenom:
<input type="text" name="prenom"><br><br>

Age:
<input type="number" name="age"><br><br>

Formation:
<select name="formation_id" required>
    <option value="">— Choisir une formation —</option>
    @foreach($formations as $formation)
        <option value="{{ $formation->id }}">{{ $formation->name }}</option>
    @endforeach
</select><br><br>

<h4>Choisir Modules</h4>

@foreach($modules as $module)
<input type="checkbox" name="modules[]" value="{{$module->id}}">
{{$module->name}} <br>
@endforeach

<br>
<button type="submit">Ajouter</button>

</form>

</body>
</html>
