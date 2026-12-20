<?php
namespace App\Filament\Resources\CrmStatusResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\CrmStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditCrmStatus extends EditRecord {
    protected static string $resource = CrmStatusResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
