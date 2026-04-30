<x-app-layout>
     <div class="flex justify-between items-center ">

        <h2 class="text-2xl text-center font-bold text-gray-800">
            Lista de Usuarios
        </h2>
    </div>

<form action="{{ route('phone.store', $user->id) }}" method="POST" class="bg-white p-6 rounded-2xl shadow-lg max-w-md">

    @csrf

    {{-- Teléfono --}}
    <div class="mb-4">

        <label class="block text-gray-700 mb-2">
            Número Telefónico
        </label>

        <input 
            type="text"
            name="number"
            placeholder="2221234567"
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

    </div>

    {{-- Botón --}}
    <button 
        type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition"
    >
        Guardar Teléfono
    </button>

</form>
</x-app-layout>
