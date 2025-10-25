<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle de la Política') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <a href="{{ route('politicas.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Volver
                        </a>
                        <a href="{{ route('politicas.edit', $politica) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded ml-2">
                            Editar
                        </a>
                    </div>

                    <div class="bg-gray-100 p-6 rounded-lg mb-6">
                        <h3 class="text-lg font-semibold mb-4">Información de la Política</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Tipo de Empleado:</p>
                                <p class="text-lg capitalize">{{ $politica->tipo_empleado }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Días Disponibles Anuales:</p>
                                <p class="text-lg">{{ $politica->dias_disponibles_anuales }}</p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-sm font-medium text-gray-500">Reglas Especiales:</p>
                                <p class="text-lg">{{ $politica->reglas_especiales ?? 'No hay reglas especiales definidas' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-100 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold mb-4">Empleados con esta Política</h3>
                        
                        @if($politica->empleados->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-white">
                                    <thead class="bg-gray-800 text-white">
                                        <tr>
                                            <th class="py-3 px-4 text-left">Nombre</th>
                                            <th class="py-3 px-4 text-left">Cédula</th>
                                            <th class="py-3 px-4 text-left">Cargo</th>
                                            <th class="py-3 px-4 text-left">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($politica->empleados as $empleado)
                                            <tr class="border-b hover:bg-gray-50">
                                                <td class="py-3 px-4">{{ $empleado->nombre }}</td>
                                                <td class="py-3 px-4">{{ $empleado->cedula }}</td>
                                                <td class="py-3 px-4">{{ $empleado->cargo }}</td>
                                                <td class="py-3 px-4">
                                                    <a href="{{ route('empleados.show', $empleado) }}" class="text-blue-500 hover:underline">Ver</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-gray-500">No hay empleados asignados a esta política.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>