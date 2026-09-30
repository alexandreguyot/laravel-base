<?php
namespace App\Filament\Resources\ContactContactResource\Pages;
use Filament\Actions\CreateAction;
use App\Filament\Resources\ContactContactResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListContactContacts extends ListRecords {
    protected static string $resource = ContactContactResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
