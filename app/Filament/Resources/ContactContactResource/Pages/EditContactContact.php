<?php
namespace App\Filament\Resources\ContactContactResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\ContactContactResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditContactContact extends EditRecord {
    protected static string $resource = ContactContactResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
