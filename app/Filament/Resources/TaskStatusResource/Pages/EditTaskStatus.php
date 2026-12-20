<?php
namespace App\Filament\Resources\TaskStatusResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\TaskStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditTaskStatus extends EditRecord {
    protected static string $resource = TaskStatusResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
