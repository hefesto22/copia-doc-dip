<x-filament-panels::page>
    {{-- Botones superiores --}}
    <div class="flex justify-between no-print mb-4">
        <a href="{{ \App\Filament\Resources\ReparacionResource::getUrl() }}"
            class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-sm font-medium text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 transition">
            ← Volver
        </a>

        <x-filament::button color="primary" onclick="imprimirFactura()">
            🧾 Imprimir Recibo
        </x-filament::button>
    </div>

    {{-- Contenido imprimible --}}
    <div class="overflow-x-auto">
        <div id="factura-imprimible"
            class="max-w-4xl mx-auto bg-white dark:bg-gray-900 p-6 text-sm text-black dark:text-white border border-black dark:border-gray-700 leading-tight space-y-5"
            style="font-family: Arial, sans-serif;">
            {{-- Encabezado --}}
            <div class="flex justify-between border-b border-black pb-4">
                {{-- Información de empresa --}}
                <div class="w-2/3 space-y-1 text-[13px] leading-snug">
                    <div class="flex items-center gap-2 mb-1">
                        <img src="{{ asset('favicon.ico') }}" alt="Logo" class="h-8 w-8 object-contain">
                        <h1 class="text-2xl font-black uppercase text-black tracking-tight">
                            {{ $empresa?->nombre ?? 'Nombre empresa' }}
                        </h1>
                    </div>
                    <p class="font-bold text-[14px] leading-tight">
                        {{ $empresa?->lema ?? 'Lema de la empresa' }}
                    </p>
                    <p class="text-gray-800">{{ $empresa?->direccion }}</p>
                    <p><strong>Tel:</strong> {{ $empresa?->telefono }}</p>
                    <p><strong>RTN:</strong> {{ $empresa?->rtn }}</p>
                    <p><strong>Email:</strong> {{ $empresa?->email }}</p>
                </div>


                {{-- Info recibo --}}
                <div class="w-1/3">
                    <div class="text-xl font-bold border border-black px-3 py-1 inline-block bg-gray-100 mb-2">RECIBO
                    </div>
                    <p><span class="font-bold">No. Reparación:</span> {{ $record->id }}</p>
                    <p><span class="font-bold">Fecha:</span> {{ $record->fecha_registro->format('d/m/Y H:i') }}</p>
                    <p><span class="font-bold">Estado:</span> {{ ucfirst($record->estado) }}</p>
                </div>

            </div>

            {{-- Cliente + equipo --}}
            <div class="border border-black p-4 text-sm space-y-1">

                <div class="flex flex-wrap gap-x-6 gap-y-1">
                    <p><strong>Cliente:</strong> {{ $record->nombre }}</p>
                    <p><strong>Teléfono:</strong> {{ $record->telefono }}</p>
                </div>

                <div class="flex flex-wrap gap-x-6 gap-y-1">

                    <p><strong>Equipo:</strong> {{ $record->tipo_equipo }}</p>
                    <p><strong>Marca:</strong> {{ $record->marca->nombre ?? '—' }}</p>
                    <p><strong>Modelo:</strong> {{ $record->modelo ?? '—' }}</p>
                </div>


                <p><strong>Observaciones:</strong> {{ $record->observaciones ?? 'Ninguna' }}</p>
                <p><strong>Pieza necesaria:</strong> {{ $record->pieza_necesaria ?? 'N/A' }}</p>
            </div>

            {{-- Totales --}}
            @unless (auth()->user()?->role_id === 4)
                <div class="flex justify-end">
                    <div class="w-full md:w-1/2 border border-black p-4 space-y-1 text-sm">
                        <div class="flex justify-between">
                            <span><strong>Costo de piezas:</strong></span>
                            <span>L {{ number_format($record->costo_piezas, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span><strong>Mano de obra:</strong></span>
                            <span>L {{ number_format($record->mano_obra, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span><strong>Total:</strong></span>
                            <span>L {{ number_format($record->total, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span><strong>Anticipo:</strong></span>
                            <span>L {{ number_format($record->anticipo, 2) }}</span>
                        </div>
                        <div class="flex justify-between border-t border-black pt-1 text-base font-bold">
                            <span>Restante:</span>
                            <span>L {{ number_format($record->restante, 2) }}</span>
                        </div>
                    </div>
                </div>
            @endunless


            {{-- Pie --}}
            <div class="text-center font-bold border border-black py-2 text-sm tracking-wide">
                ¡Gracias por confiar en nosotros!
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

            #factura-imprimible th,
            #factura-imprimible td,
            #factura-imprimible div,
            #factura-imprimible p,
            #factura-imprimible h1,
            #factura-imprimible h2,
            #factura-imprimible h3 {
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
