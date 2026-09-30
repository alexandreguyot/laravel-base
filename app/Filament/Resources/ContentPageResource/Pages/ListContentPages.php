<?php
namespace App\Filament\Resources\ContentPageResource\Pages;
use Filament\Actions\CreateAction;
use App\Filament\Resources\ContentPageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListContentPages extends ListRecords {
    protected static string $resource = ContentPageResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
