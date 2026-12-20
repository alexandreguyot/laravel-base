<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use App\Filament\Resources\UserAlertResource\Pages\ListUserAlerts;
use App\Filament\Resources\UserAlertResource\Pages\CreateUserAlert;
use App\Filament\Resources\UserAlertResource\Pages\EditUserAlert;
use App\Filament\Resources\UserAlertResource\Pages;
use App\Models\UserAlert;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserAlertResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = UserAlert::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-bell';
    protected static string | \UnitEnum | null $navigationGroup  = 'Utilisateurs';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('message')->label('Message')->required()->rows(3)->columnSpanFull(),
            TextInput::make('link')->label('Lien')->url()->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('message')->label('Message')->limit(60)->searchable(),
                TextColumn::make('link')->label('Lien')->url(fn (UserAlert $record): ?string => $record->link, shouldOpenInNewTab: true)->toggleable(isToggledHiddenByDefault:true),
                TextColumn::make('created_at')->label('Créé')->dateTime('d/m/Y')->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),

            ])
            ->headerActions([static::getExportAction()])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([
                DeleteBulkAction::make(),
                ForceDeleteBulkAction::make(),
                RestoreBulkAction::make(),
            ])])
            ->defaultSort('created_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }


    public static function getExportColumns(): array
    {
        return ['id' => 'ID', 'message' => 'Message', 'link' => 'Lien', 'created_at' => 'Créé le'];
    }

    public static function getExportRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListUserAlerts::route('/'),
            'create' => CreateUserAlert::route('/create'),
            'edit'   => EditUserAlert::route('/{record}/edit'),
        ];
    }
}
