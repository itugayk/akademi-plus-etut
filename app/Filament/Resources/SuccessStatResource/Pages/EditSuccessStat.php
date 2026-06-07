<?php

namespace App\Filament\Resources\SuccessStatResource\Pages;

use App\Filament\Resources\SuccessStatResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSuccessStat extends EditRecord
{
    protected static string $resource = SuccessStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
