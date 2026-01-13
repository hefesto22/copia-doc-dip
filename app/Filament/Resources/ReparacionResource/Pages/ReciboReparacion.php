<?php

namespace App\Filament\Resources\ReparacionResource\Pages;

use App\Filament\Resources\ReparacionResource;
use App\Models\Reparacion;
use App\Models\DatosEmpresa;
use Filament\Resources\Pages\Page;

class ReciboReparacion extends Page
{
    protected static string $resource = ReparacionResource::class;

    protected static string $view = 'filament.resources.reparacion-resource.pages.recibo-reparacion';

    public Reparacion $record;
    public DatosEmpresa|null $empresa;

    public function mount(Reparacion $record): void
    {
        $this->record = $record;
        $this->empresa = DatosEmpresa::where('user_id', $record->user_id)->first();
    }
}


