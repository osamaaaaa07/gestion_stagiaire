<!DOCTYPE html>
<html>
<head>
    <title>Liste des stagiaires</title>
</head>
<body>

<h2>📋 Liste des Stagiaires</h2>

<a href="/stagiaires/create">➕ Ajouter un stagiaire</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Age</th>
        <th>Formation</th>
        <th>Modules</th>
        <th>Actions</th>
    </tr>

    @foreach($stagiaires as $stagiaire)
    <tr>
        <td>{{$stagiaire->id}}</td>
        <td>{{$stagiaire->nom}}</td>
        <td>{{$stagiaire->prenom}}</td>
        <td>{{$stagiaire->age}}</td>
        <td>{{ $stagiaire->formation?->name ?? '—' }}</td>
        <td>
            <a href="/stagiaire/{{$stagiaire->id}}/modules">
                Voir modules
            </a>
        </td>
        <td>
            <a href="/stagiaires/edit/{{$stagiaire->id}}">✏️ Modifier</a>
            <form action="/stagiaires/destroy/{{$stagiaire->id}}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer ce stagiaire ?')">🗑️ Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>
