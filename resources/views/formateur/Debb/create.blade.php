<form action="{{ route('debrief.store') }}" method="POST">
    @csrf
    <input type="hidden" name="brief_id" value="{{ $brief->id }}">

    <label>Choisir l'apprenant :</label>
    <select name="apprenant_id">
        @foreach($brief->apprenants as $apprenant)
            <option value="{{ $apprenant->id }}">{{ $apprenant->name }}</option>
        @endforeach
    </select>

    <h3>Évaluer les compétences :</h3>
    @foreach($brief->competences as $competence)
        <label>{{ $competence->libelle }}</label>
        <select name="competences[{{ $competence->id }}]">
            <option value="IMITER">IMITER</option>
            <option value="S_ADAPTER">S_ADAPTER</option>
            <option value="TRANSPOSER">TRANSPOSER</option>
        </select>
    @endforeach

    <label>Commentaire :</label>
    <textarea name="comment"></textarea>

    <button type="submit">Enregistrer le débriefing</button>
</form>
