<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle del Permiso') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <a href="{{ route('permisos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Volver
                        </a>
                        @if($permiso->estado == 'pendiente')
                            <a href="{{ route('permisos.edit', $permiso) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded ml-2">
                                Editar
                            </a>
                        @endif
                        
                        @if(auth()->user()->role == 'supervisor' || auth()->user()->role == 'rrhh')
                            @if($permiso->estado == 'pendiente')
                                <form method="POST" action="{{ route('permisos.update', $permiso) }}" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="estado" value="aprobado">
                                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded ml-2">
                                        Aprobar
                                    </button>
                                </form>
                                
                                <form method="POST" action="{{ route('permisos.update', $permiso) }}" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="estado" value="rechazado">
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-2">
                                        Rechazar
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <div class="bg-gray-100 p-6 rounded-lg mb-6">
                        <h3 class="text-lg font-semibold mb-4">Información del Permiso</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Empleado:</p>
                                <p class="text-lg">{{ $permiso->empleado->nombre }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Tipo de Permiso:</p>
                                <p class="text-lg capitalize">{{ $permiso->tipo }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Fecha de Inicio:</p>
                                <p class="text-lg">{{ $permiso->fecha_inicio->format('d/m/Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Fecha de Fin:</p>
                                <p class="text-lg">{{ $permiso->fecha_fin->format('d/m/Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Duración:</p>
                                <p class="text-lg">{{ $permiso->fecha_inicio->diffInDays($permiso->fecha_fin) + 1 }} días</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Estado:</p>
                                <p class="text-lg">
                                    @if($permiso->estado == 'pendiente')
                                        <span class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs">Pendiente</span>
                                    @elseif($permiso->estado == 'aprobado')
                                        <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs">Aprobado</span>
                                    @else
                                        <span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs">Rechazado</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-sm font-medium text-gray-500">Motivo:</p>
                                <p class="text-lg">{{ $permiso->motivo }}</p>
                            </div>
                            
                            @if($permiso->aprobado_por)
                            <div class="col-span-2">
                                <p class="text-sm font-medium text-gray-500">Aprobado/Rechazado por:</p>
                                <p class="text-lg">{{ $permiso->aprobador->name }}</p>
                            </div>
                            @endif
                            
                            @if($permiso->observaciones)
                            <div class="col-span-2">
                                <p class="text-sm font-medium text-gray-500">Observaciones:</p>
                                <p class="text-lg">{{ $permiso->observaciones }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>