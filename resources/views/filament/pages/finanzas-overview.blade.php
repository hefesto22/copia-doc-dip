<x-filament::page>
    <div class="space-y-6">

        {{-- Header con filtro de fechas --}}
        <div style="background-color: #1f2937; border: 1px solid #374151;" class="rounded-xl p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 style="color: #f3f4f6;" class="text-lg font-semibold">Filtrar por período</h2>
                    <p style="color: #9ca3af;" class="text-sm">Selecciona el rango de fechas para ver las finanzas</p>
                </div>
                <form method="GET" class="flex flex-col sm:flex-row gap-3 items-end">
                    <div class="flex flex-col">
                        <label style="color: #d1d5db;" class="text-xs font-medium mb-1">Desde</label>
                        <input type="date" name="fechaInicio" value="{{ $this->fechaInicio }}" min="2026-01-01"
                            style="background-color: #374151; border-color: #4b5563; color: #f3f4f6;"
                            class="rounded-lg text-sm px-3 py-2" />
                    </div>
                    <div class="flex flex-col">
                        <label style="color: #d1d5db;" class="text-xs font-medium mb-1">Hasta</label>
                        <input type="date" name="fechaFin" value="{{ $this->fechaFin }}" min="2026-01-01"
                            style="background-color: #374151; border-color: #4b5563; color: #f3f4f6;"
                            class="rounded-lg text-sm px-3 py-2" />
                    </div>
                    <button type="submit"
                        style="background-color: #10b981;"
                        class="inline-flex items-center gap-2 px-5 py-2.5 hover:opacity-90 text-white text-sm font-medium rounded-lg transition-all duration-200 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filtrar
                    </button>
                </form>
            </div>
        </div>

        {{-- Tarjetas de resumen principal --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Ganancia Neta --}}
            <div style="background: linear-gradient(135deg, #059669 0%, #047857 100%);" class="rounded-xl shadow-lg p-6 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="flex items-center justify-between">
                        <div>
                            <p style="color: #a7f3d0;" class="text-sm font-medium">Ganancia Neta</p>
                            <p style="color: #ffffff;" class="text-3xl font-bold mt-1">L. {{ number_format($this->gananciaNeta, 2) }}</p>
                        </div>
                        <div style="background-color: rgba(255,255,255,0.2);" class="rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" style="color: #ffffff;" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm" style="color: #a7f3d0;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        Ventas - Costos
                    </div>
                </div>
                <div style="background-color: rgba(255,255,255,0.1);" class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 rounded-full"></div>
                <div style="background-color: rgba(255,255,255,0.1);" class="absolute bottom-0 left-0 -mb-4 -ml-4 w-16 h-16 rounded-full"></div>
            </div>

            {{-- Total Vendido --}}
            <div style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);" class="rounded-xl shadow-lg p-6 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="flex items-center justify-between">
                        <div>
                            <p style="color: #bfdbfe;" class="text-sm font-medium">Total Vendido</p>
                            <p style="color: #ffffff;" class="text-3xl font-bold mt-1">L. {{ number_format($this->totalVendido, 2) }}</p>
                        </div>
                        <div style="background-color: rgba(255,255,255,0.2);" class="rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" style="color: #ffffff;" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm" style="color: #bfdbfe;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        {{ $this->cantidadFacturas }} facturas
                    </div>
                </div>
                <div style="background-color: rgba(255,255,255,0.1);" class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 rounded-full"></div>
                <div style="background-color: rgba(255,255,255,0.1);" class="absolute bottom-0 left-0 -mb-4 -ml-4 w-16 h-16 rounded-full"></div>
            </div>

            {{-- Total Costos --}}
            <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);" class="rounded-xl shadow-lg p-6 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="flex items-center justify-between">
                        <div>
                            <p style="color: #fef3c7;" class="text-sm font-medium">Total de Costos</p>
                            <p style="color: #ffffff;" class="text-3xl font-bold mt-1">L. {{ number_format($this->totalCosto, 2) }}</p>
                        </div>
                        <div style="background-color: rgba(255,255,255,0.2);" class="rounded-full p-3">
                            <svg xmlns="http://www.w3.org/2000/svg" style="color: #ffffff;" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm" style="color: #fef3c7;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                        </svg>
                        Costos de productos
                    </div>
                </div>
                <div style="background-color: rgba(255,255,255,0.1);" class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 rounded-full"></div>
                <div style="background-color: rgba(255,255,255,0.1);" class="absolute bottom-0 left-0 -mb-4 -ml-4 w-16 h-16 rounded-full"></div>
            </div>
        </div>

        {{-- Tarjetas de reparaciones --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Costo Piezas --}}
            <div style="background-color: #1f2937; border: 1px solid #374151;" class="rounded-xl p-6">
                <div class="flex items-center gap-4">
                    <div style="background-color: rgba(239, 68, 68, 0.2);" class="rounded-full p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" style="color: #f87171;" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p style="color: #9ca3af;" class="text-sm font-medium">Costo Piezas</p>
                        <p style="color: #f87171;" class="text-2xl font-bold">L. {{ number_format($this->totalReparacionesPiezas, 2) }}</p>
                    </div>
                </div>
            </div>

            {{-- Ganancia Mano de Obra --}}
            <div style="background-color: #1f2937; border: 1px solid #374151;" class="rounded-xl p-6">
                <div class="flex items-center gap-4">
                    <div style="background-color: rgba(34, 197, 94, 0.2);" class="rounded-full p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" style="color: #4ade80;" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                    <div>
                        <p style="color: #9ca3af;" class="text-sm font-medium">Ganancia Mano de Obra</p>
                        <p style="color: #4ade80;" class="text-2xl font-bold">L. {{ number_format($this->totalGananciaManoObra, 2) }}</p>
                    </div>
                </div>
            </div>

            {{-- Reparaciones Entregadas --}}
            <div style="background-color: #1f2937; border: 1px solid #374151;" class="rounded-xl p-6">
                <div class="flex items-center gap-4">
                    <div style="background-color: rgba(59, 130, 246, 0.2);" class="rounded-full p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" style="color: #60a5fa;" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p style="color: #9ca3af;" class="text-sm font-medium">Reparaciones Entregadas</p>
                        <p style="color: #60a5fa;" class="text-2xl font-bold">{{ count($this->reparacionesEntregadas) }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tablas --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

            {{-- Tabla de Facturas --}}
            <div style="background-color: #1f2937; border: 1px solid #374151;" class="rounded-xl overflow-hidden">
                <div style="background-color: #111827; border-bottom: 1px solid #374151;" class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div style="background-color: rgba(59, 130, 246, 0.2);" class="rounded-lg p-2">
                            <svg xmlns="http://www.w3.org/2000/svg" style="color: #60a5fa;" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 style="color: #f3f4f6;" class="text-lg font-semibold">Facturas</h3>
                            <p style="color: #9ca3af;" class="text-sm">{{ \Carbon\Carbon::parse($this->fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($this->fechaFin)->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background-color: #111827;">
                            <tr>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">#</th>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Factura</th>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Cliente</th>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Fecha</th>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($this->facturasUltimoMes as $factura)
                                <tr style="border-bottom: 1px solid #374151;" class="hover:bg-gray-700/30 transition-colors">
                                    <td style="color: #9ca3af;" class="px-4 py-3 text-sm">{{ $factura->id }}</td>
                                    <td style="color: #f3f4f6;" class="px-4 py-3 text-sm font-medium">{{ $factura->numero_factura }}</td>
                                    <td style="color: #d1d5db;" class="px-4 py-3 text-sm">{{ $factura->cliente_nombre }}</td>
                                    <td style="color: #9ca3af;" class="px-4 py-3 text-sm">{{ \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y') }}</td>
                                    <td style="color: #f3f4f6;" class="px-4 py-3 text-sm font-semibold text-right">L. {{ number_format($factura->total_final, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <div style="background-color: #374151;" class="rounded-full p-4 mb-4">
                                                <svg xmlns="http://www.w3.org/2000/svg" style="color: #6b7280;" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                            <p style="color: #9ca3af;" class="font-medium">No hay facturas en este rango</p>
                                            <p style="color: #6b7280;" class="text-sm mt-1">Intenta con otras fechas</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                <div style="background-color: #111827; border-top: 1px solid #374151;" class="px-6 py-3 flex justify-between items-center">
                    <span style="color: #9ca3af;" class="text-sm">Página {{ $facturasPage }}</span>
                    <div class="flex gap-2">
                        <button wire:click="$set('facturasPage', {{ max(1, $facturasPage - 1) }})"
                            style="background-color: #374151; border: 1px solid #4b5563; color: #d1d5db;"
                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg hover:bg-gray-600 transition-colors"
                            @if($facturasPage <= 1) disabled style="opacity: 0.5;" @endif>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            Anterior
                        </button>
                        <button wire:click="$set('facturasPage', {{ $facturasPage + 1 }})"
                            style="background-color: #374151; border: 1px solid #4b5563; color: #d1d5db;"
                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg hover:bg-gray-600 transition-colors">
                            Siguiente
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Tabla de Reparaciones --}}
            <div style="background-color: #1f2937; border: 1px solid #374151;" class="rounded-xl overflow-hidden">
                <div style="background-color: #111827; border-bottom: 1px solid #374151;" class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div style="background-color: rgba(34, 197, 94, 0.2);" class="rounded-lg p-2">
                            <svg xmlns="http://www.w3.org/2000/svg" style="color: #4ade80;" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 style="color: #f3f4f6;" class="text-lg font-semibold">Reparaciones Entregadas</h3>
                            <p style="color: #9ca3af;" class="text-sm">{{ \Carbon\Carbon::parse($this->fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($this->fechaFin)->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead style="background-color: #111827;">
                            <tr>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">#</th>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Cliente</th>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Equipo</th>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Fecha</th>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider">Piezas</th>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider">M. Obra</th>
                                <th style="color: #9ca3af;" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($this->reparacionesEntregadas as $reparacion)
                                <tr style="border-bottom: 1px solid #374151;" class="hover:bg-gray-700/30 transition-colors">
                                    <td style="color: #9ca3af;" class="px-4 py-3 text-sm">{{ $reparacion->id }}</td>
                                    <td style="color: #f3f4f6;" class="px-4 py-3 text-sm font-medium">{{ $reparacion->nombre }}</td>
                                    <td style="color: #d1d5db;" class="px-4 py-3 text-sm">{{ $reparacion->tipo_equipo }}</td>
                                    <td style="color: #9ca3af;" class="px-4 py-3 text-sm">{{ \Carbon\Carbon::parse($reparacion->fecha_registro)->format('d/m/Y') }}</td>
                                    <td style="color: #f87171;" class="px-4 py-3 text-sm text-right font-medium">L. {{ number_format($reparacion->costo_piezas, 2) }}</td>
                                    <td style="color: #4ade80;" class="px-4 py-3 text-sm text-right font-medium">L. {{ number_format($reparacion->mano_obra, 2) }}</td>
                                    <td style="color: #f3f4f6;" class="px-4 py-3 text-sm font-bold text-right">L. {{ number_format($reparacion->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <div style="background-color: #374151;" class="rounded-full p-4 mb-4">
                                                <svg xmlns="http://www.w3.org/2000/svg" style="color: #6b7280;" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            </div>
                                            <p style="color: #9ca3af;" class="font-medium">No hay reparaciones en este rango</p>
                                            <p style="color: #6b7280;" class="text-sm mt-1">Intenta con otras fechas</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                <div style="background-color: #111827; border-top: 1px solid #374151;" class="px-6 py-3 flex justify-between items-center">
                    <span style="color: #9ca3af;" class="text-sm">Página {{ $reparacionesPage }}</span>
                    <div class="flex gap-2">
                        <button wire:click="$set('reparacionesPage', {{ max(1, $reparacionesPage - 1) }})"
                            style="background-color: #374151; border: 1px solid #4b5563; color: #d1d5db;"
                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg hover:bg-gray-600 transition-colors"
                            @if($reparacionesPage <= 1) disabled style="opacity: 0.5;" @endif>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            Anterior
                        </button>
                        <button wire:click="$set('reparacionesPage', {{ $reparacionesPage + 1 }})"
                            style="background-color: #374151; border: 1px solid #4b5563; color: #d1d5db;"
                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg hover:bg-gray-600 transition-colors">
                            Siguiente
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament::page>