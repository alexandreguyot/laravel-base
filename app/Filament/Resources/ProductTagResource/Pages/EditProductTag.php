<?php
namespace App\Filament\Resources\ProductTagResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\ProductTagResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditProductTag extends EditRecord {
    protected static string $resource = ProductTagResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
