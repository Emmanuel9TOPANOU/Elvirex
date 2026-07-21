@extends('layouts.admin')

@section('admin_content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Gestion des Émissions (Elvirex TV)</h1>
    <a href="{{ route('admin.partners.create') }}" class="bg-red-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-red-700 transition flex items-center gap-2">
        <i class="ph ph-plus-circle"></i> Ajouter une émission
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold">
            <tr>
                <th class="p-4">Miniature</th>
                <th class="p-4">Titre de l'émission</th>
                <th class="p-4">Catégorie</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y text-sm">
            @forelse($emissions as $emission)
            <tr class="hover:bg-gray-50 transition">
                <td class="p-4">
                    <img src="{{ asset($emission->image) }}" class="w-12 h-12 object-contain rounded bg-gray-50 p-1 border">
                </td>
                <td class="p-4 font-semibold text-gray-900">{{ $emission->name }}</td>
                <td class="p-4 uppercase text-[10px] font-bold text-gray-500">{{ $emission->category }}</td>
                <td class="p-4 text-right space-x-3">
                    <a href="{{ route('admin.partners.edit', $emission->id) }}" class="text-blue-600 hover:text-blue-800">
                        <i class="ph ph-pencil-simple text-lg"></i>
                    </a>
                    <form action="{{ route('admin.partners.destroy', $emission->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer cette émission définitivement ?')" class="text-red-500 hover:text-red-700">
                            <i class="ph ph-trash text-lg"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-10 text-center text-gray-400 italic">Aucune émission enregistrée pour le moment.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection