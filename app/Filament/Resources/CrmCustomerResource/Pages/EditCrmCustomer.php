<?php
namespace App\Filament\Resources\CrmCustomerResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\CrmCustomerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditCrmCustomer extends EditRecord {
    protected static string $resource = CrmCustomerResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
