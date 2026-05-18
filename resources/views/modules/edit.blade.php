<!DOCTYPE html>
<html>
<head>
    <title>Modifier Module</title>
</head>
<body>

<h2>✏️ Modifier le module</h2>

<form method="POST" action="/modules/update/{{$module->id}}">
@csrf

Nom:
<input type="text" name="name" value="{{$module->name}}"><br><br>

<h4>Choisir Stagiaires</h4>

@foreach($stagiaires as $stagiaire)
<input type="checkbox" name="stagiaires[]" value="{{$stagiaire->id}}"
    @if(in_array($stagiaire->id, $selectedStagiaires)) checked @endif>
{{$stagiaire->nom}} {{$stagiaire->prenom}} <br>
@endforeach

<br>
<button type="submit">Modifier</button>

</form>

</body>
</html>
