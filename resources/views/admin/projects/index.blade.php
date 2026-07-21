@extends('layouts.admin')

@section('admin_content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Gestion du Portfolio</h1>
    <a href="{{ route('admin.projects.create') }}" class="bg-red-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-red-700 transition flex items-center gap-2">
        <i class="ph ph-plus-circle"></i> Nouveau Projet
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold">
            <tr>
                <th class="p-4">Aperçu</th>
                <th class="p-4">Projet / Client</th>
                <th class="p-4">Catégorie</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y text-sm">
            @forelse($projects as $project)
            <tr class="hover:bg-gray-50 transition">
                <td class="p-4">
                    <img src="{{ asset($project->image) }}" class="w-20 h-12 object-cover rounded shadow-sm">
                </td>
                <td class="p-4">
                    <div class="font-semibold text-gray-900">{{ $project->title }}</div>
                    <div class="text-xs text-gray-400">{{ $project->client ?? 'Client Privé' }}</div>
                </td>
                <td class="p-4 uppercase text-[10px] font-bold">
                    <span class="px-2 py-1 bg-gray-100 rounded text-gray-600 border border-gray-200">{{ $project->category }}</span>
                </td>
                <td class="p-4 text-right space-x-3">
                    <a href="{{ route('admin.projects.edit', $project->id) }}" class="text-blue-600 hover:text-blue-800"><i class="ph ph-pencil-simple text-lg"></i></a>
                    <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer ce projet ?')" class="text-red-500 hover:text-red-700">
                            <i class="ph ph-trash text-lg"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-10 text-center text-gray-400 italic">Aucun projet dans le portfolio.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection