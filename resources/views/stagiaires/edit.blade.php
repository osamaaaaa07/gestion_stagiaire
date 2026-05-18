<!DOCTYPE html>
<html>
<head>
    <title>Modifier Stagiaire</title>
</head>
<body>

<h2>✏️ Modifier le stagiaire</h2>

<form method="POST" action="/stagiaires/update/{{$stagiaire->id}}">
@csrf

Nom:
<input type="text" name="nom" value="{{$stagiaire->nom}}"><br><br>

Prenom:
<input type="text" name="prenom" value="{{$stagiaire->prenom}}"><br><br>

Age:
<input type="number" name="age" value="{{$stagiaire->age}}"><br><br>

<h4>Choisir Modules</h4>

@foreach($modules as $module)
<input type="checkbox" name="modules[]" value="{{$module->id}}"
    @if(in_array($module->id, $selectedModules)) 
    checked
    @endif 
    >
{{$module->name}} <br>
@endforeach

<br>
<button type="submit">Modifier</button>

</form>

</body>
</html>
