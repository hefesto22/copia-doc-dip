<x-filament::page>
    <div class="space-y-6">

        {{-- Filtro por fecha con botón --}}
        <form method="GET">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Fecha de inicio</label>
                    <x-filament::input type="date" name="fechaInicio" value="{{ $this->fechaInicio }}" />
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Fecha final</label>
                    <x-filament::input type="date" name="fechaFin" value="{{ $this->fechaFin }}" />
                </div>

                <div>
                    <x-filament::button type="submit" color="primary" size="md" class="w-full">
                        Aplicar filtro
                    </x-filament::button>
                </div>
            </div>
        </form>

        {{-- Tarjetas resumen --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-filament::card>
                <div class="text-sm text-gray-500">Ganancia neta</div>
                <div class="text-2xl font-bold text-green-600">L. {{ number_format($this->gananciaNeta, 2) }}</div>
            </x-filament::card>

            <x-filament::card>
                <div class="text-sm text-gray-500">Total vendido</div>
                <div class="text-2xl font-bold">L. {{ number_format($this->totalVendido, 2) }}</div>
            </x-filament::card>

            <x-filament::card>
                <div class="text-sm text-gray-500">Total de costos</div>
                <div class="text-2xl font-bold text-orange-600">L. {{ number_format($this->totalCosto, 2) }}</div>
            </x-filament::card>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-filament::card>
                <div class="text-sm text-gray-500">Costo piezas (Reparaciones)</div>
                <div class="text-2xl font-bold text-red-600">L. {{ number_format($this->totalReparacionesPiezas, 2) }}</div>
            </x-filament::card>

            <x-filament::card>
                <div class="text-sm text-gray-500">Ganancia mano de obra</div>
                <div class="text-2xl font-bold text-green-700">L. {{ number_format($this->totalGananciaManoObra, 2) }}</div>
            </x-filament::card>

            <x-filament::card>
                <div class="text-sm text-gray-500">Reparaciones entregadas</div>
                <div class="text-2xl font-bold text-blue-600">{{ count($this->reparacionesEntregadas) }}</div>
            </x-filament::card>
        </div>

        {{-- Tabla combinada --}}
        <x-filament::card>
            <h3 class="text-xl font-semibold mb-4">Facturas y Reparaciones entre {{ $this->fechaInicio }} y {{ $this->fechaFin }}</h3>

            {{-- Tabla de facturas --}}
            <div class="mb-8 overflow-x-auto">
                <h4 class="text-base font-semibold mb-2 text-gray-700">Facturas</h4>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 dark:bg-gray-800 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-2">#</th>
                            <th class="px-4 py-2">Factura</th>
                            <th class="px-4 py-2">Cliente</th>
                            <th class="px-4 py-2">Fecha</th>
                            <th class="px-4 py-2">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($this->facturasUltimoMes as $factura)
                            <tr>
                                <td class="px-4 py-2">{{ $factura->id }}</td>
                                <td class="px-4 py-2">{{ $factura->numero_factura }}</td>
                                <td class="px-4 py-2">{{ $factura->cliente_nombre }}</td>
                                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 font-semibold">L. {{ number_format($factura->total_final, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-2 text-center text-gray-500">No hay facturas en ese rango.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Navegación paginación manual --}}
                <div class="mt-3 flex justify-end gap-2">
                    <x-filament::button wire:click="$set('facturasPage', {{ max(1, $facturasPage - 1) }})" size="sm">← Anterior</x-filament::button>
                    <x-filament::button wire:click="$set('facturasPage', {{ $facturasPage + 1 }})" size="sm">Siguiente →</x-filament::button>
                </div>
            </div>

            {{-- Tabla de reparaciones --}}
            <div class="overflow-x-auto">
                <h4 class="text-base font-semibold mb-2 text-gray-700">Reparaciones entregadas</h4>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 dark:bg-gray-800 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-2">#</th>
                            <th class="px-4 py-2">Cliente</th>
                            <th class="px-4 py-2">Equipo</th>
                            <th class="px-4 py-2">Fecha registro</th>
                            <th class="px-4 py-2">Costo piezas</th>
                            <th class="px-4 py-2">Mano de obra</th>
                            <th class="px-4 py-2">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($this->reparacionesEntregadas as $reparacion)
                            <tr>
                                <td class="px-4 py-2">{{ $reparacion->id }}</td>
                                <td class="px-4 py-2">{{ $reparacion->nombre }}</td>
                                <td class="px-4 py-2">{{ $reparacion->tipo_equipo }}</td>
                                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($reparacion->fecha_registro)->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 text-red-600">L. {{ number_format($reparacion->costo_piezas, 2) }}</td>
                                <td class="px-4 py-2 text-green-600">L. {{ number_format($reparacion->mano_obra, 2) }}</td>
                                <td class="px-4 py-2 font-bold">L. {{ number_format($reparacion->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-2 text-center text-gray-500">No hay reparaciones entregadas en ese rango.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Navegación paginación manual --}}
                <div class="mt-3 flex justify-end gap-2">
                    <x-filament::button wire:click="$set('reparacionesPage', {{ max(1, $reparacionesPage - 1) }})" size="sm">← Anterior</x-filament::button>
                    <x-filament::button wire:click="$set('reparacionesPage', {{ $reparacionesPage + 1 }})" size="sm">Siguiente →</x-filament::button>
                </div>
            </div>
        </x-filament::card>
    </div>
</x-filament::page>
