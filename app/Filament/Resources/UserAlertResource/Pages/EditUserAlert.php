<?php
namespace App\Filament\Resources\UserAlertResource\Pages;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use App\Filament\Resources\UserAlertResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
class EditUserAlert extends EditRecord {
    protected static string $resource = UserAlertResource::class;
    protected function getHeaderActions(): array {
        return [DeleteAction::make(), ForceDeleteAction::make(), RestoreAction::make()];
    }
}
