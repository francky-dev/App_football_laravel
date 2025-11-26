@extends('layout.base')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Liste des joueurs</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('players.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow inline-block mb-4">
        Ajouter un joueur
    </a>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-300 rounded shadow">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="py-3 px-4 border-b">Nom</th>
                    <th class="py-3 px-4 border-b">Équipe</th>
                    <th class="py-3 px-4 border-b">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($players as $player)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-2 px-4 border-b">{{ $player->name }}</td>
                        <td class="py-2 px-4 border-b">{{ $player->team->name }}</td>
                        <td class="py-2 px-4 border-b">
                            <a href="{{ route('players.edit', $player) }}" class="text-blue-600 hover:underline">Modifier</a>

                            <form action="{{ route('players.destroy', $player) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Supprimer ce joueur ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-gray-500">Aucun joueur trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
