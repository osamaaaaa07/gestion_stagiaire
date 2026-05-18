<h2>🎓 Liste des Formations</h2>

<a href="/formations/create">➕ Ajouter Formation</a>

@foreach($formations as $formation)
    <p>
        <strong>{{ $formation->name }}</strong>
        @if($formation->description)
            — {{ $formation->description }}
        @endif
        <a href="/formation/{{ $formation->id }}/stagiaires">Voir stagiaires</a>
        <a href="/formations/edit/{{ $formation->id }}">✏️ Modifier</a>
        <form action="/formations/destroy/{{ $formation->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">🗑️ Supprimer</button>
        </form>
    </p>
@endforeach
