<x-app-layout>
      <br>


   
    <div class="bg-white rounded-2xl shadow-lg p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold text-gray-800">
                Detalles del Usuario
            </h2>


            <a 
                href="{{ route('datatable.index') }}"
                class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg transition"
            >
                ← Volver
            </a>

        </div>




    </div>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">

    <div class="w-full max-w-4xl grid md:grid-cols-2 gap-6">

        {{-- Información del Usuario --}}
        <div class="bg-white rounded-2xl shadow-lg p-6">

            <h2 class="text-2xl font-bold text-gray-800 mb-6">
                Información del Usuario
            </h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-gray-500 text-sm">
                        ID Usuario
                    </label>

                    <p class="text-lg text-gray-700">
                        {{ $user->id }}
                    </p>
                </div>

                <div>
                    <label class="block text-gray-500 text-sm">
                        Nombre
                    </label>

                    <p class="text-lg font-semibold text-gray-800">
                        {{ $user->name }}
                    </p>
                </div>

                <div>
                    <label class="block text-gray-500 text-sm">
                        Correo Electrónico
                    </label>

                    <p class="text-lg text-gray-700">
                        {{ $user->email }}
                    </p>
                </div>

                

            </div>

            

        </div>

        {{-- Formulario --}}
        <div class="bg-white rounded-2xl shadow-lg p-6">

            <h2 class="text-2xl font-bold text-gray-800 mb-6">
                Agregar Teléfono
            </h2>

            <form action="{{ route('phone.store', $user->id) }}" method="POST">

                @csrf

                <div class="mb-4">

                    <label class="block text-gray-700 mb-2">
                        Número Telefónico
                    </label>

                    <input 
                        type="text"
                        name="phone"
                        placeholder="2221234567"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                </div>

                <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition"
                >
                    Guardar Teléfono
                </button>

            </form>

        </div>
            {{-- Tabla --}}
</div> 

</div>       
    <div class="overflow-x-auto">

        <table class="w-full border border-gray-200 rounded-lg overflow-hidden">

            {{-- Encabezado --}}
            <thead class="bg-gray-100 text-gray-700 uppercase text-sm">

                <tr>
                    <th class="px-6 py-4 text-left">ID</th>
                    <th class="px-6 py-4 text-left">Nombre</th>
                    <th class="px-6 py-4 text-left">Telefono</th>
                    
                    <th class="px-6 py-4 text-center">Acciones</th>
                </tr>

            </thead>

            {{-- Body --}}

            <tbody class="divide-y divide-gray-200">

                @forelse ($user->phones as $phone)

                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4">
                            {{ $phone->id }}
                        </td>

                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $user->name }}
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $phone->phone }}
                        </td>


                        <td class="px-6 py-4">

                            <div class="flex justify-center gap-2">

                              

                                {{-- Eliminar --}}
                                <form 
                                    action="{{ route('phone.destroy', $phone->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Deseas eliminar este telefono?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button 
                                        type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition"
                                    >
                                        Eliminar
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-500">
                            No hay usuarios registrados.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        

</div>
</x-app-layout>