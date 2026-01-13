<x-filament-panels::page>
    {{-- Botones superiores --}}
    <div class="flex justify-between no-print mb-4">
        <a href="{{ route('filament.admin.pages.dashboard') }}"
            class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-sm font-medium text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 transition">
            ← Volver
        </a>


        <x-filament::button color="primary" onclick="imprimirFactura()">
            🧾 Imprimir Factura
        </x-filament::button>
    </div>

    {{-- Contenido imprimible --}}
    <div class="overflow-x-auto">
        <div id="factura-imprimible"
            class="max-w-4xl mx-auto bg-white dark:bg-gray-900 p-6 text-xs text-black dark:text-white border border-black dark:border-gray-700 leading-tight space-y-3"
            style="font-family: Arial, sans-serif;">

            {{-- Encabezado --}}
            <div class="flex justify-between gap-8 border-b border-black pb-3">
                <div class="w-1/2 space-y-1">
                    {{-- Logo + Nombre alineados horizontalmente --}}
                    <div class="flex items-center gap-2 mb-2">
                        <img src="{{ asset('favicon.ico') }}" alt="Logo" class="h-8 w-8 object-contain">
                        <h1
                            class="text-xl font-extrabold bg-gradient-to-r from-green-500 via-black to-cyan-500 text-transparent bg-clip-text uppercase tracking-wide">
                            {{ $this->factura->empresa?->nombre ?? '—' }}
                        </h1>
                    </div>

                    <p class="font-bold">{{ $this->factura->empresa?->lema ?? '—' }}</p>
                    <p>{{ $this->factura->empresa?->direccion ?? '—' }}</p>
                    <p>Tel: {{ $this->factura->empresa?->telefono ?? '—' }}</p>
                    <p>RTN: {{ $this->factura->empresa?->rtn ?? '—' }}</p>
                    <p>Email: {{ $this->factura->empresa?->email ?? '—' }}</p>
                </div>

                <div class="w-1/2 text-right space-y-1">
                    <div class="text-xl font-extrabold border border-black px-4 py-1 inline-block">FACTURA</div>

                    <p><strong>CAI:</strong> {{ $this->factura->cai }}</p>
                    <p><strong>No. Factura:</strong> {{ $this->factura->numero_factura }}</p>
                    <p><strong>Fecha:</strong> {{ optional($this->factura->fecha_emision)->format('d/m/Y') }}</p>

                    <p><strong>Rango autorizado:</strong>
                        @if ($this->factura->cai === '---')
                            ---
                        @else
                            {{ $this->factura->empresa?->rango_desde }} al {{ $this->factura->empresa?->rango_hasta }}
                        @endif
                    </p>

                    <p><strong>Fecha límite de emisión:</strong>
                        @if ($this->factura->cai === '---')
                            ---
                        @else
                            {{ optional($this->factura->empresa?->fecha_limite_emision)->format('d/m/Y') }}
                        @endif
                    </p>
                </div>


            </div>


            {{-- Cliente --}}
            <div class="border border-black p-3 space-y-1">
                <p><strong>Cliente:</strong> {{ $this->factura->cliente_nombre ?? '---' }}</p>
                <p><strong>RTN:</strong> {{ $this->factura->cliente_rtn ?? '---' }}</p>
                <p><strong>Dirección:</strong> {{ $this->factura->cliente_direccion ?? '---' }}</p>
            </div>

            {{-- Tabla productos --}}
            <div class="overflow-x-auto">
                <table class="w-full border border-black dark:border-gray-700 border-collapse text-[11px]">
                    <thead class="bg-gray-100 dark:bg-gray-800 text-xs text-gray-800 dark:text-gray-200">
                        <tr>
                            <th class="border border-black dark:border-gray-700 px-1 py-1">CÓDIGO</th>
                            <th class="border border-black dark:border-gray-700 px-1 py-1">PRODUCTO</th>
                            <th class="border border-black dark:border-gray-700 px-1 py-1 text-right">PRECIO</th>
                            <th class="border border-black dark:border-gray-700 px-1 py-1 text-center">CANTIDAD</th>
                            <th class="border border-black dark:border-gray-700 px-1 py-1 text-center">ISV</th>
                            <th class="border border-black dark:border-gray-700 px-1 py-1 text-right">SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($this->factura->productos as $detalle)
                            @php
                                $modelo = match ($detalle->tipo) {
                                    'computadora' => \App\Models\Computadora::find($detalle->referencia_id),
                                    'consola' => \App\Models\Consola::find($detalle->referencia_id),
                                    'producto' => \App\Models\Producto::find($detalle->referencia_id),
                                    default => null,
                                };
                            @endphp
                            <tr class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                                <td class="border border-black dark:border-gray-700 px-1 py-0.5 text-center">
                                    {{ $modelo?->id ?? '--' }}</td>
                                <td class="border border-black dark:border-gray-700 px-1 py-0.5">
                                    {{ $modelo?->nombre ?? 'Desconocido' }}</td>
                                <td class="border border-black dark:border-gray-700 px-1 py-0.5 text-right">L
                                    {{ number_format($detalle->precio_unitario, 2) }}</td>
                                <td class="border border-black dark:border-gray-700 px-1 py-0.5 text-center">
                                    {{ $detalle->cantidad }}</td>
                                <td class="border border-black dark:border-gray-700 px-1 py-0.5 text-center">
                                    {{ $detalle->porcentaje_isv }}%</td>
                                <td class="border border-black dark:border-gray-700 px-1 py-0.5 text-right">L
                                    {{ number_format($detalle->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            {{-- Totales --}}
            @php
                $isv15 = $this->factura->productos->where('porcentaje_isv', 15)->sum('total_isv');
                $isv18 = $this->factura->productos->where('porcentaje_isv', 18)->sum('total_isv');
            @endphp

            <div class="flex justify-between gap-6 mt-4">
                <div class="w-1/2 text-xs border border-black p-2 space-y-1">
                    <p><strong>Orden Compra Exenta:</strong> __________________</p>
                    <p><strong>Constancia Reg. Exonerado:</strong> ___________</p>
                    <p><strong>Identificación Reg. SAG:</strong> ______________</p>
                </div>
                <div class="w-1/2 text-sm space-y-0.5 text-right">
                    <p><strong>Subtotal:</strong> L {{ number_format($this->factura->subtotal_sin_isv, 2) }}</p>
                    @if ($isv15 > 0)
                        <p><strong>ISV 15%:</strong> L {{ number_format($isv15, 2) }}</p>
                    @endif
                    @if ($isv18 > 0)
                        <p><strong>ISV 18%:</strong> L {{ number_format($isv18, 2) }}</p>
                    @endif
                    @php
                        $exento = $factura->productos->where('porcentaje_isv', 0.0)->sum('subtotal');
                    @endphp

                    <p><strong>Exento:</strong> L {{ number_format($exento, 2) }}</p>



                    <p><strong>Descuento:</strong> L {{ number_format($this->factura->descuento, 2) }}</p>
                    <p class="text-lg font-bold border-t border-black pt-1">TOTAL: L
                        {{ number_format($this->factura->total_final, 2) }}</p>
                </div>
            </div>

            {{-- Pie --}}
            <div class="text-center text-sm mt-6 font-bold tracking-wide">
                ¡LA FACTURA ES BENEFICIO DE TODOS, EXÍJALA!
            </div>
        </div>
    </div>

    {{-- Estilos impresión --}}
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #factura-imprimible,
            #factura-imprimible * {
                visibility: visible;
            }

            #factura-imprimible {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 0;
                margin: 0;
                background: white !important;
                color: black !important;
                border-color: black !important;
            }

            /* Forzar también los textos y bordes internos */
            #factura-imprimible th,
            #factura-imprimible td,
            #factura-imprimible div,
            #factura-imprimible p,
            #factura-imprimible h1,
            #factura-imprimible h2,
            #factura-imprimible h3,
            #factura-imprimible h4,
            #factura-imprimible h5,
            #factura-imprimible h6 {
                background: white !important;
                color: black !important;
                border-color: black !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>


    {{-- Script impresión --}}
    <script>
        function imprimirFactura() {
            window.print();
        }
    </script>
</x-filament-panels::page>
