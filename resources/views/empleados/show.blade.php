<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle del Empleado') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <a href="{{ route('empleados.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Volver
                        </a>
                        <a href="{{ route('empleados.edit', $empleado) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded ml-2">
                            Editar
                        </a>
                    </div>

                    <div class="bg-gray-100 p-6 rounded-lg mb-6">
                        <h3 class="text-lg font-semibold mb-4">Información del Empleado</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Nombre:</p>
                                <p class="text-lg">{{ $empleado->nombre }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Cédula:</p>
                                <p class="text-lg">{{ $empleado->cedula }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Email:</p>
                                <p class="text-lg">{{ $empleado->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Cargo:</p>
                                <p class="text-lg">{{ $empleado->cargo }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Tipo de Empleado:</p>
                                <p class="text-lg capitalize">{{ $empleado->tipo_empleado }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Política Aplicada:</p>
                                <p class="text-lg">{{ $empleado->politica->tipo_empleado }} - {{ $empleado->politica->dias_disponibles_anuales }} días</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-100 p-6 rounded-lg">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Historial de Permisos</h3>
                            <a href="{{ route('permisos.create', ['empleado_id' => $empleado->id]) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Solicitar Permiso
                            </a>
                        </div>

                        @if($empleado->permisos->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-white">
                                    <thead class="bg-gray-800 text-white">
                                        <tr>
                                            <th class="py-3 px-4 text-left">Tipo</th>
                                            <th class="py-3 px-4 text-left">Fecha Inicio</th>
                                            <th class="py-3 px-4 text-left">Fecha Fin</th>
                                            <th class="py-3 px-4 text-left">Estado</th>
                                            <th class="py-3 px-4 text-left">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($empleado->permisos as $permiso)
                                            <tr class="border-b hover:bg-gray-50">
                                                <td class="py-3 px-4 capitalize">{{ $permiso->tipo }}</td>
                                                <td class="py-3 px-4">{{ $permiso->fecha_inicio->format('d/m/Y') }}</td>
                                                <td class="py-3 px-4">{{ $permiso->fecha_fin->format('d/m/Y') }}</td>
                                                <td class="py-3 px-4">
                                                    @if($permiso->estado == 'pendiente')
                                                        <span class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs">Pendiente</span>
                                                    @elseif($permiso->estado == 'aprobado')
                                                        <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs">Aprobado</span>
                                                    @else
                                                        <span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs">Rechazado</span>
                                                    @endif
                                                </td>
                                                <td class="py-3 px-4">
                                                    <a href="{{ route('permisos.show', $permiso) }}" class="text-blue-500 hover:underline mr-2">Ver</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-gray-500">No hay permisos registrados para este empleado.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
