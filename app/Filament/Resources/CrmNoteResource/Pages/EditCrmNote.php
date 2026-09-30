<?php
namespace App\Filament\Resources\CrmNoteResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\CrmNoteResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditCrmNote extends EditRecord {
    protected static string $resource = CrmNoteResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
