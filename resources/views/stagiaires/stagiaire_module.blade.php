<!DOCTYPE html>
<html>
<head>
    <title>Modules du stagiaire</title>
</head>
<body>

<h2> Modules de : {{$stagiaire->nom}} {{$stagiaire->prenom}}</h2>

<a href="/stagiaires">⬅ Retour</a>

<ul>
@foreach($modules as $module)
    <li>{{$module->name}}</li>
@endforeach
</ul>

</body>
</html>
