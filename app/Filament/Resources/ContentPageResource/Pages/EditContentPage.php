<?php
namespace App\Filament\Resources\ContentPageResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\ContentPageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditContentPage extends EditRecord {
    protected static string $resource = ContentPageResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
