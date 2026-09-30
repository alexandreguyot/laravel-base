<?php
namespace App\Filament\Resources\TaskTagResource\Pages;
use Filament\Actions\CreateAction;
use App\Filament\Resources\TaskTagResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListTaskTags extends ListRecords {
    protected static string $resource = TaskTagResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
