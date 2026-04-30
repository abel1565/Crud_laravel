<x-app-layout>
  <div class="bg-white rounded-2xl shadow-lg p-6">
      <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crud Basico con Laravel') }}
        </h2>
    </x-slot>


    {{-- Header --}}
    <div class="flex justify-between items-center ">

        <h2 class="text-2xl text-center font-bold text-gray-800">
            Lista de Usuarios
        </h2>

        <a 
            href="{{ route('users.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition"
        >
            + Agregar Usuario
        </a>

    </div>
    <br>

    {{-- Tabla --}}
    <div class="overflow-x-auto">

        <table class="w-full border border-gray-200 rounded-lg overflow-hidden">

            {{-- Encabezado --}}
            <thead class="bg-gray-100 text-gray-700 uppercase text-sm">

                <tr>
                    <th class="px-6 py-4 text-left">ID</th>
                    <th class="px-6 py-4 text-left">Nombre</th>
                    <th class="px-6 py-4 text-left">Apellidos</th>
                    <th class="px-6 py-4 text-left">Correo</th>
                    <th class="px-6 py-4 text-center">Acciones</th>
                </tr>

            </thead>

            {{-- Body --}}
            <tbody class="divide-y divide-gray-200">

                @forelse ($users as $user)

                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4">
                            {{ $user->id }}
                        </td>

                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $user->name }}
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $user->lastName }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{ $user->email }}
                        </td>

                        <td class="px-6 py-4">

                            <div class="flex justify-center gap-2">

                                {{-- Ver --}}
                                <a 
                                    href="{{ route('datatable.show', $user->id) }}"
                                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm transition"
                                >
                                    Ver
                                </a>

                                {{-- Editar --}}
                                <a 
                                    href="{{ route('users.edit', $user->id) }}"
                                    class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm transition"
                                >
                                    Modificar
                                </a>

                                {{-- Eliminar --}}
                                <form 
                                    action="{{ route('datatable.destroy', $user->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Deseas eliminar este usuario?')"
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

</div>
</x-app-layout>