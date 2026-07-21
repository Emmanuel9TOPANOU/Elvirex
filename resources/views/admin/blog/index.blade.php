@extends('layouts.admin')

@section('admin_content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Gestion du Blog</h1>
    <a href="{{ route('admin.blog.create') }}" class="bg-red-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-red-700 transition flex items-center gap-2">
        <i class="ph ph-plus-circle"></i> Nouvel Article
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold">
            <tr>
                <th class="p-4">Image</th>
                <th class="p-4">Titre</th>
                <th class="p-4">Catégorie</th>
                <th class="p-4">Statut</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y text-sm">
            @forelse($articles as $article)
            <tr class="hover:bg-gray-50 transition">
                <td class="p-4">
                    <img src="{{ asset($article->image) }}" class="w-16 h-10 object-cover rounded shadow-sm">
                </td>
                <td class="p-4 font-semibold text-gray-900">{{ Str::limit($article->title, 40) }}</td>
                <td class="p-4 uppercase text-xs font-bold text-gray-500">{{ $article->category }}</td>
                <td class="p-4">
                    @if($article->is_featured)
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-[10px] font-bold">À LA UNE</span>
                    @else
                        <span class="text-gray-400 text-[10px]">Standard</span>
                    @endif
                </td>
               
                <td class="p-4 text-right space-x-3 flex items-center justify-end">
    <a href="{{ route('admin.blog.edit', ['blog' => $article->id]) }}" 
       class="text-blue-600 hover:text-blue-800 transition">
        <i class="ph ph-pencil-simple text-lg"></i>
    </a>

    <form action="{{ route('admin.blog.destroy', ['blog' => $article->id]) }}" 
          method="POST" 
          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');"
          class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-500 hover:text-red-700 transition pt-1">
            <i class="ph ph-trash text-lg"></i>
        </button>
    </form>
</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-10 text-center text-gray-400 italic">Aucun article pour le moment.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t">
        {{ $articles->links() }}
    </div>
</div>
@endsection