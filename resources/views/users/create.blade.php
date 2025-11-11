@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-8">
    <h2 class="text-2xl font-bold mb-4">Créer un utilisateur</h2>

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700">Nom</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 block w-full border-gray-300 rounded" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 block w-full border-gray-300 rounded" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Rôle</label>
            <select name="role" class="mt-1 block w-full border-gray-300 rounded">
                @foreach($availableRoles as $r)
                    <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Mot de passe (optionnel)</label>
            <input type="password" name="password" class="mt-1 block w-full border-gray-300 rounded" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Confirmer mot de passe</label>
            <input type="password" name="password_confirmation" class="mt-1 block w-full border-gray-300 rounded" />
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-rose-600 text-white px-4 py-2 rounded">Créer</button>
        </div>
    </form>
</div>
@endsection
