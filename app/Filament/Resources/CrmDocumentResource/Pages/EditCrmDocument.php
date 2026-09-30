<?php
namespace App\Filament\Resources\CrmDocumentResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\CrmDocumentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditCrmDocument extends EditRecord {
    protected static string $resource = CrmDocumentResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
