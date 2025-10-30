<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Créer une période de demande
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow-md">
                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.periodes.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="date_debut" class="block font-medium">Date de début</label>
                        <input type="date" name="date_debut" id="date_debut"
                               value="{{ old('date_debut') }}"
                               class="w-full border-gray-300 rounded mt-1">
                    </div>

                    <div class="mb-4">
                        <label for="date_fin" class="block font-medium">Date de fin</label>
                        <input type="date" name="date_fin" id="date_fin"
                               value="{{ old('date_fin') }}"
                               class="w-full border-gray-300 rounded mt-1">
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
