
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ingresar usuario') }}
        </h2>
    </x-slot>
<br>
<div class="bg-white p-6 items-center  rounded-2xl shadow-lg max-w-lg">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        Agregar Usuario
    </h2>

    <form action="{{ route('datatable.store') }}" method="POST">

        @csrf

        {{-- Nombre --}}
        <div class="mb-4">

            <label class="block text-gray-700 mb-2">
                Nombre
            </label>

            <input 
                type="text"
                name="name"
                placeholder="Ingresa el nombre"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

        </div>

        {{-- Apellidos --}}
        <div class="mb-4">

            <label class="block text-gray-700 mb-2">
                Apellidos
            </label>

            <input 
                type="text"
                name="lastName"
                placeholder="Ingresa los apellidos"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

        </div>

        {{-- Correo --}}
        <div class="mb-4">

            <label class="block text-gray-700 mb-2">
                Correo Electrónico
            </label>

            <input 
                type="email"
                name="email"
                placeholder="correo@example.com"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

        </div>

        {{-- Botones --}}
        <div class="flex gap-3">

            <button 
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition"
            >
                Guardar Usuario
            </button>

            <a 
                href="{{ route('datatable.index') }}"
                class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-lg transition"
            >
                Cancelar
            </a>

        </div>

    </form>

</div>

  
</x-app-layout>