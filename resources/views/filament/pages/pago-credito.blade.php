<x-filament::page class="min-h-screen bg-transparent p-0">
    <div class="max-w-5xl mx-auto py-8 px-4 space-y-4">
        <div x-data="{ showAbonoModal: @entangle('showAbonoModal') }" x-cloak>
            {{-- Controles: Volver, Checkbox Abono, Pagar Cuota --}}
            {{-- Controles: Volver, Checkbox Abono, Pagar Cuota --}}
            <div class="flex justify-between items-center mb-4">
                <!-- Volver -->
                <a href="{{ \App\Filament\Resources\CreditoResource::getUrl('index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-sm font-medium text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600">
                    ← Volver
                </a>

                @if ($this->credito->saldo_actual > 0)
                    <!-- Checkbox Abono -->
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" wire:model="abono" @change="showAbonoModal = true"
                            class="form-checkbox h-5 w-5 text-primary dark:text-primary-400" />
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Abono</span>
                    </label>

                    <!-- Pagar Cuota -->
                    <x-filament::button color="primary" wire:click="pagar" wire:loading.attr="disabled"
                        wire:target="pagar" class="inline-flex items-center px-4 py-2">
                        <span wire:loading.remove wire:target="pagar">
                            Pagar Cuota
                        </span>
                        <span wire:loading wire:target="pagar">
                            ⌛ Procesando...
                        </span>
                    </x-filament::button>
                @endif

                @if ($this->credito->saldo_actual == 0)
                    <!-- Imprimir Reporte -->
                    <x-filament::button style="background-color: #ee82ee; color: white;" wire:click="generarReporte"
                        wire:loading.attr="disabled" wire:target="generarReporte"
                        class="inline-flex items-center px-4 py-2">
                        <span wire:loading.remove wire:target="generarReporte">
                            Imprimir Reporte
                        </span>
                        <span wire:loading wire:target="generarReporte">
                            ⌛ Generando...
                        </span>
                    </x-filament::button>
                @endif
            </div>


            {{-- Modal de Abono --}}
            <div x-show="showAbonoModal"
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div @click.away="showAbonoModal = false; $wire.call('closeAbonoModal')"
                    class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md">
                    <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">Monto de abono</h2>
                    <input type="number" step="0.01" wire:model.defer="montoAbono" placeholder="L. 0.00"
                        class="w-full border border-gray-300 dark:border-gray-600 rounded px-3 py-2 mb-4 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500" />
                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="showAbonoModal = false; $wire.call('closeAbonoModal')"
                            class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-500">
                            Cancelar
                        </button>
                        <button type="button" @click="showAbonoModal = false; $wire.call('confirmAbono')"
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded">
                            Guardar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal de Reporte con Mejor Diseño Profesional y Soporte Modo Oscuro/Claro --}}
        <div x-data="{ showReporteModal: @entangle('showReporteModal') }" x-cloak>
            <div x-show="showReporteModal" x-transition
                class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
                <div @click.away="showReporteModal = false"
                    class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 rounded-lg shadow-xl w-full max-w-4xl overflow-hidden">
                    {{-- Encabezado --}}
                    <div class="bg-blue-700 dark:bg-blue-800 text-white px-6 py-4">
                        <h2 class="text-2xl font-bold text-center">Reporte del Crédito</h2>
                    </div>

                    {{-- Contenido principal --}}
                    <div id="printable-content" class="p-6 space-y-6 overflow-y-auto max-h-[80vh]">

                        {{-- Sección: Datos del Crédito --}}
                        <section class="bg-gray-50 dark:bg-gray-800 p-5 rounded-md shadow">
                            <h3 class="text-lg font-semibold mb-4">Datos del Crédito</h3>
                            <ul class="list-disc list-inside space-y-2">
                                @foreach ($datosCredito as $key => $value)
                                    <li>
                                        <span class="font-medium">{{ $key }}:</span> {{ $value }}
                                    </li>
                                @endforeach
                            </ul>
                        </section>

                        {{-- Sección: Pagos Realizados --}}
                        <section class="bg-gray-50 dark:bg-gray-800 p-5 rounded-md shadow">
                            <h3 class="text-lg font-semibold mb-4">Pagos Realizados</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full table-auto border border-gray-300 dark:border-gray-700">
                                    <thead>
                                        <tr class="bg-gray-200 dark:bg-gray-700">
                                            <th class="px-4 py-2 border border-gray-300 dark:border-gray-700 text-left">
                                                Fecha de Pago</th>
                                            <th class="px-4 py-2 border border-gray-300 dark:border-gray-700 text-left">
                                                Monto Pagado</th>
                                            <th class="px-4 py-2 border border-gray-300 dark:border-gray-700 text-left">
                                                Es Cuota Normal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pagos as $pago)
                                            <tr
                                                class="odd:bg-white even:bg-gray-100 dark:odd:bg-gray-900 dark:even:bg-gray-800">
                                                <td class="px-4 py-2 border border-gray-300 dark:border-gray-700">
                                                    {{ $pago['Fecha de Pago'] }}</td>
                                                <td class="px-4 py-2 border border-gray-300 dark:border-gray-700">
                                                    {{ $pago['Monto Pagado'] }}</td>
                                                <td class="px-4 py-2 border border-gray-300 dark:border-gray-700">
                                                    {{ $pago['Es Cuota Normal'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>

                    <div class="flex justify-between items-center bg-gray-100 dark:bg-gray-800 px-6 py-4 rounded-b-lg">

                        {{-- Botón Cerrar en rojo personalizado --}}
                        <x-filament::button @click="showReporteModal = false"
                            style="background-color: #dc2626; color: white;" class="hover:brightness-90">
                            Cerrar
                        </x-filament::button>

                        {{-- Botón Imprimir en violeta personalizado --}}
                        <x-filament::button @click="printReport()" style="background-color: #ee82ee; color: white;"
                            class="hover:brightness-90">
                            Imprimir
                        </x-filament::button>

                    </div>


                </div>
            </div>
        </div>

        {{-- Script de impresión --}}
        <script>
            function printReport() {
                const printableContent = document.getElementById('printable-content').innerHTML;
                const originalContent = document.body.innerHTML;
                document.body.innerHTML = printableContent;
                window.print();
                document.body.innerHTML = originalContent;
                window.location.reload();
            }
        </script>


        {{-- aca los cambios funciona bien la imprecion --}}
        {{-- Card: Información del Cliente --}}
        <div class="overflow-x-auto space-y-4">
            {{-- Card: Detalles del Crédito --}}
            <x-filament::card class="p-6 rounded-lg shadow-lg bg-white dark:bg-gray-800">
                <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Detalles del Crédito</h2>
                <div class="overflow-x-auto">
                    <table class="table-auto w-full">
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ([
        'Nombre' => $this->credito->nombre,
        'Monto Original' => 'L. ' . number_format($this->credito->monto, 2),
        'Saldo Actual' => 'L. ' . number_format($this->credito->saldo_actual, 2),
        'Cuota Mensual' => $this->credito->cuota ? 'L. ' . number_format($this->credito->cuota, 2) : 'No calculada',
        'Periodicidad' => ucfirst($this->credito->periodicidad_pago),
        'Fecha de Pago' => optional($this->credito->fecha_pago)->format('d/m/Y') ?? '-',
        'Tasa de Interés' => $this->credito->tasa_interes . '%',
        'Cantidad de Meses' => $this->credito->meses . ' meses',
    ] as $label => $value)
                                <tr>
                                    <th
                                        class="px-4 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 text-left">
                                        {{ $label }}</th>
                                    <td class="px-4 py-2 text-lg font-semibold text-gray-900 dark:text-gray-100">
                                        {{ $value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-filament::card>

            {{-- Card: Documentos Adjuntos --}}
            @if ($this->credito->imagenes)
                <x-filament::card class="p-6 rounded-lg shadow-lg bg-white dark:bg-gray-800">
                    <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">Documentos Adjuntos</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach ([
        'ruta_cedula' => 'Cédula',
        'ruta_contrato' => 'Contrato',
        'ruta_garantia' => 'Garantía',
    ] as $field => $label)
                            @if ($this->credito->imagenes->$field)
                                <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                                    <img src="{{ asset('storage/' . $this->credito->imagenes->$field) }}"
                                        alt="{{ $label }}" class="w-full h-40 object-cover" />
                                    <div
                                        class="p-2 text-center font-medium text-gray-800 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 rounded-b">
                                        {{ $label }}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </x-filament::card>
            @endif
        </div>
    </div>
</x-filament::page>
