<h2>➕ Ajouter Formation</h2>

<form method="POST" action="/formations/store">
@csrf

Nom:
<input type="text" name="name"><br><br>

Description:
<textarea name="description" rows="4" cols="50"></textarea><br><br>

<button type="submit">Ajouter</button>
</form>
