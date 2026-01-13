<?php

namespace App\Filament\Resources\FacturaResource\Pages;

use App\Filament\Resources\FacturaResource;
use App\Models\Factura;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewFactura extends ViewRecord
{
    protected static string $resource = FacturaResource::class;

    public Factura $factura;

    protected static string $view = 'filament.pages.ver-factura';

    protected function beforeFill(): void
    {
        $this->record->load(['empresa', 'productos']);
        $this->factura = $this->record;
    }

    
    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTitle(): string
    {
        return '' ;
    }
    
}
