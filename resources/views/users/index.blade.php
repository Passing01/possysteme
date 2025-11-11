@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold">Utilisateurs de l'entreprise</h2>
        <a href="{{ route('users.create') }}" class="bg-rose-600 text-white px-4 py-2 rounded">Créer un utilisateur</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full bg-white border rounded">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-3">Nom</th>
                <th class="p-3">Email</th>
                <th class="p-3">Rôle</th>
                <th class="p-3">Entreprise</th>
                <th class="p-3">Créé le</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr class="border-t">
                    <td class="p-3">{{ $user->name }}</td>
                    <td class="p-3">{{ $user->email }}</td>
                    <td class="p-3">{{ $user->role }}</td>
                    <td class="p-3">{{ $user->company?->name ?? '-' }}</td>
                    <td class="p-3">{{ $user->created_at->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
