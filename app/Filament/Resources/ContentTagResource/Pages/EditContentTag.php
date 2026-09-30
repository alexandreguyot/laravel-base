<?php
namespace App\Filament\Resources\ContentTagResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\ContentTagResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditContentTag extends EditRecord {
    protected static string $resource = ContentTagResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
