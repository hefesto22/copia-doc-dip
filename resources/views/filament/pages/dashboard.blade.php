<x-filament-panels::page>
    @php
        $cantidadCarrito = collect($this->getCarrito())->sum('cantidad');
        $carrito = $this->getCarrito();
        $facturasRestantes = $this->facturasRestantes;
    @endphp

    {{-- Alerta de facturas restantes --}}
    @if ($facturasRestantes !== null && $facturasRestantes <= 15)
        @if ($facturasRestantes <= 0)
            <div class="mb-4 p-4 rounded-lg border bg-red-50 border-red-300 dark:bg-red-900/20 dark:border-red-700">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">🚫</span>
                    <div>
                        <h4 class="font-semibold text-red-800 dark:text-red-200">
                            Rango de facturas agotado
                        </h4>
                        <p class="text-red-700 dark:text-red-300 text-sm">
                            Ha alcanzado el límite de facturas autorizadas. Solicite un nuevo rango a la SAR para continuar facturando.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="mb-4 p-4 rounded-lg border bg-yellow-50 border-yellow-300 dark:bg-yellow-900/20 dark:border-yellow-700">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">⚠️</span>
                    <div>
                        <h4 class="font-semibold text-yellow-800 dark:text-yellow-200">
                            Facturas por agotarse
                        </h4>
                        <p class="text-yellow-700 dark:text-yellow-300 text-sm">
                            Solo le quedan <strong>{{ $facturasRestantes }}</strong> facturas disponibles en su rango autorizado. Solicite un nuevo rango a la SAR.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    @endif

    {{-- Botón "Ver carrito" con badge --}}
    <div class="flex justify-end mb-4">
        <button wire:click="$dispatch('open-modal', { id: 'carrito-modal' })"
            class="relative inline-flex items-center gap-2 px-4 py-2 text-white text-sm font-semibold rounded-md shadow transition"
            style="background-color: #32E0C4;" onmouseover="this.style.backgroundColor='#29c4ab'"
            onmouseout="this.style.backgroundColor='#32c4ab'">
            🛒 Ver carrito

            @if ($cantidadCarrito > 0)
                <span
                    class="absolute -top-2 -right-2 bg-black text-xs font-bold px-2 py-0.5 rounded-full shadow-lg ring-2 ring-white"
                    style="color: #d80d40;">
                    {{ $cantidadCarrito }}
                </span>
            @endif
        </button>
    </div>

    {{-- Tabla de computadoras --}}
    {{ $this->table }}

    {{-- modal de facturación computadoras --}}
    <x-filament::modal id="carrito-modal" width="5xl" slide-over>
        <x-slot name="header">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between px-4 sm:px-6 lg:px-8 py-4 gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-3xl text-teal-500">🛒</span>
                    <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Carrito de Compras</h2>
                </div>
                <div class="flex items-center ml-6">
                    <label class="inline-flex items-center space-x-2">
                        <input type="checkbox" wire:model.live="facturaSinCai"
                            class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500">
                        <span class="text-gray-700 dark:text-gray-300 text-sm"> Factura sin CAI</span>
                    </label>
                </div>
            </div>
        </x-slot>


        <div class="px-4 sm:px-6 lg:px-8 py-4 space-y-6 overflow-y-auto">
            
            {{-- Alerta de facturas restantes dentro del modal --}}
            @if ($facturasRestantes !== null && $facturasRestantes <= 15 && !$this->facturaSinCai)
                @if ($facturasRestantes <= 0)
                    <div class="p-3 rounded-lg border bg-red-50 border-red-300 dark:bg-red-900/20 dark:border-red-700">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">🚫</span>
                            <p class="text-red-700 dark:text-red-300 text-sm">
                                <strong>Rango agotado.</strong> No puede emitir más facturas con CAI.
                            </p>
                        </div>
                    </div>
                @else
                    <div class="p-3 rounded-lg border bg-yellow-50 border-yellow-300 dark:bg-yellow-900/20 dark:border-yellow-700">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">⚠️</span>
                            <p class="text-yellow-700 dark:text-yellow-300 text-sm">
                                <strong>{{ $facturasRestantes }}</strong> facturas restantes en su rango.
                            </p>
                        </div>
                    </div>
                @endif
            @endif

            @if (count($carrito))
                {{-- Productos --}}
                <x-filament::card class="p-4 space-y-4">
                    <div class="overflow-x-auto">
                        <table class="min-w-[600px] w-full table-auto text-sm text-gray-700 dark:text-gray-300">
                            <thead class="bg-gray-100 dark:bg-gray-800 border-b">
                                <tr>
                                    <th class="px-3 py-2 text-left">Producto</th>
                                    <th class="px-3 py-2 text-right">Precio</th>
                                    <th class="px-3 py-2 text-center">ISV</th>
                                    <th class="px-3 py-2 text-center">Cant.</th>
                                    <th class="px-3 py-2 text-right">Subtotal</th>
                                    <th class="px-3 py-2 text-right">IsvTotal</th>
                                    <th class="px-3 py-2 text-right">Total</th>
                                    <th class="px-3 py-2 text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach ($carrito as $item)
                                    @php
                                        $pct = isset($item['isv']) ? floatval($item['isv']) : 0;
                                        $sub = $item['precio'] * $item['cantidad'];
                                        $tax = $sub * ($pct / 100);
                                        $tot = $sub + $tax;
                                    @endphp

                                    @if ($item['cantidad'] > 0)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                            {{-- Producto --}}
                                            <td class="px-3 py-2">{{ $item['nombre'] }}</td>

                                            {{-- Precio unitario --}}
                                            <td class="px-3 py-2 text-right">{{ number_format($item['precio'], 2) }}
                                            </td>

                                            {{-- % ISV --}}
                                            <td class="px-3 py-2 text-center">
                                                <span
                                                    class="inline-block bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-2 py-0.5 rounded-full text-xs">
                                                    {{ number_format($pct, 0) }}%
                                                </span>
                                            </td>

                                            {{-- Cantidad --}}
                                            <td class="px-3 py-2 text-center">
                                                <div class="inline-flex items-center space-x-1">
                                                    <x-filament::button size="sm" color="gray"
                                                        wire:click="modificarCantidad('{{ $item['uid'] }}', -1)">–</x-filament::button>
                                                    <span
                                                        class="w-5 text-center font-medium">{{ $item['cantidad'] }}</span>
                                                    <x-filament::button size="sm" color="gray"
                                                        wire:click="modificarCantidad('{{ $item['uid'] }}', 1)">+</x-filament::button>
                                                </div>
                                            </td>

                                            {{-- Subtotal sin ISV --}}
                                            <td class="px-3 py-2 text-right">{{ number_format($sub, 2) }}</td>

                                            {{-- Importe ISV --}}
                                            <td class="px-3 py-2 text-right">{{ number_format($tax, 2) }}</td>

                                            {{-- Total con ISV --}}
                                            <td class="px-3 py-2 text-right font-semibold text-teal-600">
                                                {{ number_format($tot, 2) }}</td>

                                            {{-- Acción eliminar --}}
                                            <td class="px-3 py-2 text-center">
                                                <x-filament::button size="sm" color="danger"
                                                    wire:click="quitarDelCarrito('{{ $item['uid'] }}')">✕</x-filament::button>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </x-filament::card>

                {{-- Resumen y Descuento --}}
                <div class="grid grid-cols-1 gap-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <x-filament::card class="p-6 space-y-4">
                            <div class="flex justify-between text-gray-700 dark:text-gray-300">
                                <span>Subtotal (sin ISV)</span>
                                <span class="font-semibold">L {{ number_format($this->subtotalSinISV, 2) }}</span>
                            </div>
                            @php $d = $this->isvDesglosado; @endphp
                            @if ($d['isv15'] > 0)
                                <div class="flex justify-between text-gray-700 dark:text-gray-300">
                                    <span>ISV 15%</span>
                                    <span class="font-semibold">L {{ number_format($d['isv15'], 2) }}</span>
                                </div>
                            @endif
                            @if ($d['isv18'] > 0)
                                <div class="flex justify-between text-gray-700 dark:text-gray-300">
                                    <span>ISV 18%</span>
                                    <span class="font-semibold">L {{ number_format($d['isv18'], 2) }}</span>
                                </div>
                            @endif
                            <div class="border-t pt-3 flex justify-between text-gray-700 dark:text-gray-300">
                                <span>Total ISV</span>
                                <span class="font-semibold">L {{ number_format($this->totalISV, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-700 dark:text-gray-300">
                                <span>Bruto</span>
                                <span class="font-semibold">L
                                    {{ number_format($this->subtotalSinISV + $this->totalISV, 2) }}</span>
                            </div>
                        </x-filament::card>

                        <x-filament::card class="p-6 space-y-4">
                            <label class="block text-gray-700 dark:text-gray-200 font-medium">Descuento (Lps)</label>
                            <input type="number" wire:model.blur="descuento" wire:keydown.enter="$refresh"
                                wire:change="$refresh"
                                class="w-full border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-lg px-3 py-2 focus:ring-teal-500 focus:border-teal-500 transition" />
                            <div class="border-t dark:border-gray-600 pt-4 flex justify-between items-center">
                                <span class="text-lg font-semibold text-gray-800 dark:text-gray-200">Total Final</span>
                                <span class="text-2xl font-bold text-teal-600">L
                                    {{ number_format($this->totalFinal, 2) }}</span>
                            </div>
                        </x-filament::card>

                    </div>
                </div>

                {{-- Datos del Cliente --}}
                <x-filament::card class="p-6 space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">🧑‍💼 Datos del Cliente</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-200">Nombre</label>
                            <input type="text" wire:model.blur="nombre_cliente" placeholder="Juan Pérez"
                                class="w-full border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-lg px-3 py-2 focus:ring-teal-500 focus:border-teal-500 transition" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-200">RTN</label>
                            <input type="text" wire:model.blur="rtn_cliente" placeholder="0000-0000-00000"
                                class="w-full border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-lg px-3 py-2 focus:ring-teal-500 focus:border-teal-500 transition" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm text-gray-700 dark:text-gray-200">Dirección</label>
                            <textarea wire:model.blur="direccion_cliente" rows="2" placeholder="Colonia, Ciudad, País"
                                class="w-full border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-lg px-3 py-2 focus:ring-teal-500 focus:border-teal-500 resize-none transition"></textarea>
                        </div>
                    </div>
                </x-filament::card>
            @else
                <p class="text-center text-gray-500 dark:text-gray-400">El carrito está vacío.</p>
            @endif
        </div>

        <x-slot name="footer">
            <div class="flex flex-col sm:flex-row justify-end gap-3 px-4 sm:px-6 lg:px-8 py-4">
                <x-filament::button color="danger" wire:click="descartarVenta" class="w-full sm:w-auto">
                    🗑️ Descartar venta
                </x-filament::button>
                
                @if ($facturasRestantes !== null && $facturasRestantes <= 0 && !$this->facturaSinCai)
                    <x-filament::button color="gray" disabled class="w-full sm:w-auto">
                        🚫 Sin facturas disponibles
                    </x-filament::button>
                @else
                    <button type="button" 
                        wire:click="imprimirFactura"
                        wire:loading.attr="disabled"
                        wire:target="imprimirFactura"
                        class="inline-flex items-center justify-center gap-1 font-medium rounded-lg border transition-colors focus:outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset filament-button h-9 px-4 text-sm text-white shadow focus:ring-white border-transparent bg-primary-600 hover:bg-primary-500 focus:bg-primary-700 focus:ring-offset-primary-700 w-full sm:w-auto"
                        style="background-color: #10b981;">
                        <span wire:loading.remove wire:target="imprimirFactura">🧾 Imprimir factura</span>
                        <span wire:loading wire:target="imprimirFactura">⌛ Generando...</span>
                    </button>
                @endif
            </div>
        </x-slot>
    </x-filament::modal>


</x-filament-panels::page>