<?php
namespace App\Filament\Resources\FaqQuestionResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\FaqQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditFaqQuestion extends EditRecord {
    protected static string $resource = FaqQuestionResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
