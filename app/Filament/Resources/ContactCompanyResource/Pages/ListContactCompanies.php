<?php
namespace App\Filament\Resources\ContactCompanyResource\Pages;
use Filament\Actions\CreateAction;
use App\Filament\Resources\ContactCompanyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListContactCompanies extends ListRecords {
    protected static string $resource = ContactCompanyResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
