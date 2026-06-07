<?php

namespace App\Filament\Resources\SuccessStatResource\Pages;

use App\Filament\Resources\SuccessStatResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSuccessStats extends ListRecords
{
    protected static string $resource = SuccessStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
