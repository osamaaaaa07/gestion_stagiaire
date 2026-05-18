<h2>👨‍🎓 Stagiaires de la formation : {{ $formation->name }}</h2>

<a href="/formations">⬅ Retour</a>

<ul>
@forelse($stagiaires as $stagiaire)
    <li>{{ $stagiaire->nom }} {{ $stagiaire->prenom }}</li>
@empty
    <li>Aucun stagiaire pour cette formation.</li>
@endforelse
</ul>
