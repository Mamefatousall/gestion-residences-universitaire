@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Faire une demande de logement</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('demande-etudiant.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="etudiant_id" class="form-label">Étudiant</label>
            <select name="etudiant_id" id="etudiant_id" class="form-control" required>
                <option value="">-- Sélectionner un étudiant --</option>
                @foreach($etudiants as $etudiant)
                    <option value="{{ $etudiant->etudiant_id }}">
                        {{ $etudiant->prenom }} {{ $etudiant->nom }} ({{ $etudiant->etudiant_id }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="demande_logement_id" class="form-label">Demande de Logement</label>
            <select name="demande_logement_id" id="demande_logement_id" class="form-control" required>
                <option value="">-- Sélectionner une demande --</option>
                @foreach($demandes as $demande)
                    <option value="{{ $demande->demande_logement_id }}">
                        Demande #{{ $demande->demande_logement_id }} - {{ $demande->created_at->format('d/m/Y') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="date_debut" class="form-label">Date de début</label>
            <input type="date" name="date_debut" id="date_debut" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="date_fin" class="form-label">Date de fin (optionnelle)</label>
            <input type="date" name="date_fin" id="date_fin" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Envoyer la demande</button>
    </form>
</div>
@endsection
