<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Modifier la chambre #{{ $chambre->id }}</h2>
    </x-slot>

    <div class="max-w-lg mx-auto py-6">
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('chambres.update', $chambre->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-bold mb-1">Type de chambre</label>
                <input type="text" name="type" value="{{ old('type', $chambre->type) }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-bold mb-1">Capacité</label>
                <input type="number" name="capacite" value="{{ old('capacite', $chambre->capacite) }}"
                       class="w-full border rounded px-3 py-2" min="1" max="10" required>
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('chambres.index') }}" class="px-4 py-2 bg-gray-300 rounded text-gray-800">Annuler</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Mettre à jour</button>
            </div>
        </form>
    </div>
</x-app-layout>
