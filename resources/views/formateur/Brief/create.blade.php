<form method="POST" action="{{ route('briefs.store') }}">
    @csrf
    <input type="text" name="title" placeholder="Titre du brief" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input type="number" name="duration" placeholder="Durée" required>

    <select name="type">
        <option value="individuel">Individuel</option>
        <option value="collectif" selected>Collectif</option>
    </select>

    <select name="sprint_id" required>
        @foreach($sprints as $sprint)
            <option value="{{ $sprint->id }}">{{ $sprint->name }}</option>
        @endforeach
    </select>

    <select name="classe_id" required>
        @foreach($classes as $classe)
            <option value="{{ $classe->id }}">{{ $classe->name }}</option>
        @endforeach
    </select>

    <button type="submit">Créer Brief</button>
</form>
