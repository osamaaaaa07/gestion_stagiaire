<h2>➕ Ajouter Module</h2>

<form method="POST" action="/modules/store">
@csrf

Nom Module:
<input type="text" name="name"><br><br>

<h4>Choisir Stagiaires</h4>

@foreach($stagiaires as $stagiaire)
<input type="checkbox" name="stagiaires[]"
       value="{{$stagiaire->id}}">
{{$stagiaire->nom}} {{$stagiaire->prenom}} <br>
@endforeach



<br>
<button type="submit">Ajouter</button>
</form>
