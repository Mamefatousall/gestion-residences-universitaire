<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Modifier l’étudiant : {{ $etudiant->prenom }} {{ $etudiant->nom }}
        </h2>

        <style>
    .glow-box {
        box-shadow: 0 0 15px rgba(0, 255, 100, 0.4);
        animation: glowPulse 4s ease-in-out infinite;
        transition: box-shadow 0.3s ease-in-out;
        border-radius: 1rem;
    }

    @keyframes glowPulse {
        0% {
            box-shadow: 0 0 10px rgba(0, 255, 100, 0.3);
        }
        50% {
            box-shadow: 0 0 25px rgba(0, 255, 100, 0.7);
        }
        100% {
            box-shadow: 0 0 10px rgba(0, 255, 100, 0.3);
        }
    }
</style>

    </x-slot>

    <div class="max-w-3xl mx-auto py-6">
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('etudiants.update', $etudiant->etudiant_id) }}" class="bg-white shadow-md rounded px-8 pt-6 pb-8">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="matricule" class="block font-bold mb-2">Matricule</label>
                <input type="text" name="matricule" id="matricule" class="form-input w-full" value="{{ old('matricule', $etudiant->matricule) }}" required>
            </div>

            <div class="mb-4">
                <label for="nom" class="block font-bold mb-2">Nom</label>
                <input type="text" name="nom" id="nom" class="form-input w-full" value="{{ old('nom', $etudiant->nom) }}" required>
            </div>

            <div class="mb-4">
                <label for="prenom" class="block font-bold mb-2">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-input w-full" value="{{ old('prenom', $etudiant->prenom) }}" required>
            </div>

            <div class="mb-4">
                <label for="sexe" class="block font-bold mb-2">Sexe</label>
                <select name="sexe" id="sexe" class="form-select w-full" required>
                    <option value="Homme" {{ $etudiant->sexe === 'Homme' ? 'selected' : '' }}>Homme</option>
                    <option value="Femme" {{ $etudiant->sexe === 'Femme' ? 'selected' : '' }}>Femme</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="ville" class="block font-bold mb-2">Ville</label>
                <input type="text" name="ville" id="ville" class="form-input w-full" value="{{ old('ville', $etudiant->ville) }}" required>
            </div>

            <div class="mb-4">
                <label for="telephone" class="block font-bold mb-2">Téléphone</label>
                <input type="text" name="telephone" id="telephone" class="form-input w-full" value="{{ old('telephone', $etudiant->telephone) }}" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block font-bold mb-2">Email</label>
                <input type="email" name="email" id="email" class="form-input w-full" value="{{ old('email', $etudiant->email) }}" required>
            </div>

            <div class="mb-4">
                <label for="niveau_etude" class="block font-bold mb-2">Niveau d'étude</label>
                <input type="text" name="niveau_etude" id="niveau_etude" class="form-input w-full" value="{{ old('niveau_etude', $etudiant->niveau_etude) }}" required>
            </div>

            <div class="mb-4">
                <label for="role" class="block font-bold mb-2">Rôle</label>
                <select name="role" id="role" class="form-select w-full" required>
                    <option value="etudiant" {{ $etudiant->role === 'etudiant' ? 'selected' : '' }}>Étudiant</option>
                    <option value="admin" {{ $etudiant->role === 'admin' ? 'selected' : '' }}>Administrateur</option>
                </select>
            </div>

            <div class="text-right">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
