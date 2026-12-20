<?php
namespace App\Filament\Resources\ProductTagResource\Pages;
use Filament\Actions\CreateAction;
use App\Filament\Resources\ProductTagResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListProductTags extends ListRecords {
    protected static string $resource = ProductTagResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
