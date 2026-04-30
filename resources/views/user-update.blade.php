<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Usuario') }}
        </h2>
    </x-slot>
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-8">
   <form action="{{ route('datatable.update', $user->id) }}" method="POST">

    @csrf
    @method('PATCH')

    {{-- Nombre --}}
    <div class="mb-4">

        <label class="block text-gray-700 mb-2">
            Nombre
        </label>

        <input 
            type="text"
            name="name"
            value="{{ old('name', $user->name) }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2"
        >

    </div>

    {{-- Apellido --}}
    <div class="mb-4">

        <label class="block text-gray-700 mb-2">
            Apellido
        </label>

        <input 
            type="text"
            name="lastName"
            value="{{ old('lastName', $user->lastName) }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2"
        >

    </div>

    {{-- Correo --}}
    <div class="mb-6">

        <label class="block text-gray-700 mb-2">
            Correo Electrónico
        </label>

        <input 
            type="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2"
        >

    </div>

    <button 
        type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg"
    >
        Actualizar Usuario
        
    </button>

</form>
</div>
</x-app-layout>
