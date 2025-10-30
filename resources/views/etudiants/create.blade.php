<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight text-center">
            Ajouter un étudiant
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6">

        {{-- ✅ Message d’accueil --}}
        <div class="bg-green-50 border-start border-4 border-green-500 p-4 rounded shadow mb-6">
            <h4 class="text-green-700 fw-bold mb-2">Bienvenue dans l'espace d'administration 👨‍🏫</h4>
            <p class="text-gray-700 mb-0">
                Utilisez ce formulaire pour ajouter un nouvel étudiant à la plateforme. Veillez à remplir correctement
                les informations personnelles et académiques. Le mot de passe est requis pour la création du compte.
            </p>
        </div>

        {{-- ✅ Affichage des erreurs --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ✅ Formulaire d'ajout --}}
        <form method="POST" action="{{ route('etudiants.store') }}" class="bg-white shadow-md rounded px-8 pt-6 pb-8">
            @csrf

            <div class="mb-4">
                <label for="matricule" class="block font-bold mb-2">Matricule</label>
                <input type="text" name="matricule" id="matricule" class="form-input w-full" value="{{ old('matricule') }}" required>
            </div>

            <div class="mb-4">
                <label for="nom" class="block font-bold mb-2">Nom</label>
                <input type="text" name="nom" id="nom" class="form-input w-full" value="{{ old('nom') }}" required>
            </div>

            <div class="mb-4">
                <label for="prenom" class="block font-bold mb-2">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-input w-full" value="{{ old('prenom') }}" required>
            </div>

            <div class="mb-4">
                <label for="sexe" class="block font-bold mb-2">Sexe</label>
                <select name="sexe" id="sexe" class="form-select w-full" required>
                    <option value="">-- Sélectionner --</option>
                    <option value="Homme" {{ old('sexe') == 'Homme' ? 'selected' : '' }}>Homme</option>
                    <option value="Femme" {{ old('sexe') == 'Femme' ? 'selected' : '' }}>Femme</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="ville" class="block font-bold mb-2">Ville</label>
                <input type="text" name="ville" id="ville" class="form-input w-full" value="{{ old('ville') }}" required>
            </div>

            <div class="mb-4">
                <label for="telephone" class="block font-bold mb-2">Téléphone</label>
                <input type="text" name="telephone" id="telephone" class="form-input w-full" value="{{ old('telephone') }}" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block font-bold mb-2">Email</label>
                <input type="email" name="email" id="email" class="form-input w-full" value="{{ old('email') }}" required>
            </div>

            <div class="mb-4">
                <label for="niveau_etude" class="block font-bold mb-2">Niveau d'étude</label>
                <input type="text" name="niveau_etude" id="niveau_etude" class="form-input w-full" value="{{ old('niveau_etude') }}" required>
            </div>

            <div class="mb-4">
                <label for="password" class="block font-bold mb-2">Mot de passe</label>
                <input type="password" name="password" id="password" class="form-input w-full" required>
            </div>

            <div class="mb-4">
                <label for="role" class="block font-bold mb-2">Rôle</label>
                <select name="role" id="role" class="form-select w-full" required>
                    <option value="etudiant" selected>Étudiant</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="statut" class="block font-bold mb-2">Statut</label>
                <select name="statut" id="statut" class="form-select w-full" required>
                    <option value="1">Activé</option>
                    <option value="0">Désactivé</option>
                </select>
            </div>

            <div class="text-right">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
