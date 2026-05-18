<h2>📚 Liste des Modules</h2>

<a href="/modules/create">➕ Ajouter Module</a>

@foreach($modules as $module)
    <p>
        {{$module->name}}
        <a href="/module/{{$module->id}}/stagiaires">
            Voir stagiaires
        </a>
        <a href="/modules/edit/{{$module->id}}">✏️ Modifier</a>
        <form action="/modules/destroy/{{$module->id}}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" >🗑️ Supprimer</button>
        </form>
    </p>
@endforeach

