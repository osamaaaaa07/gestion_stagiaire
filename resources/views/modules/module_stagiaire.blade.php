

<h2>👨‍🎓 Stagiaires du module : {{$module->name}}</h2>

<a href="/modules">⬅ Retour</a>

<ul>
@foreach($stagiaires as $stagiaire)
    <li>{{$stagiaire->nom}} {{$stagiaire->prenom}}</li>
@endforeach
</ul>
