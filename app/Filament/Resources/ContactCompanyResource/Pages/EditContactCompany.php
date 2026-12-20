<?php
namespace App\Filament\Resources\ContactCompanyResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\ContactCompanyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditContactCompany extends EditRecord {
    protected static string $resource = ContactCompanyResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
