<?php
namespace App\Filament\Resources\TaskTagResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\TaskTagResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditTaskTag extends EditRecord {
    protected static string $resource = TaskTagResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
