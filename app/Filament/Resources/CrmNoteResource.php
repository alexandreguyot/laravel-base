<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use App\Filament\Resources\CrmNoteResource\Pages\ListCrmNotes;
use App\Filament\Resources\CrmNoteResource\Pages\CreateCrmNote;
use App\Filament\Resources\CrmNoteResource\Pages\EditCrmNote;
use App\Filament\Resources\CrmNoteResource\Pages;
use App\Models\CrmNote;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CrmNoteResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = CrmNote::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-chat-bubble-left';
    protected static string | \UnitEnum | null $navigationGroup  = 'CRM';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('customer_id')->label('Client')->relationship('customer', 'first_name')->searchable()->preload()->required(),
            Textarea::make('note')->label('Note')->required()->rows(4)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.first_name')->label('Client')->searchable()->sortable(),
                TextColumn::make('note')->label('Note')->limit(60),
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
        return ['id' => 'ID', 'note' => 'Note', 'created_at' => 'Créé le'];
    }

    public static function getExportRelations(): array
    {
        return ['customer.first_name' => 'Client'];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListCrmNotes::route('/'),
            'create' => CreateCrmNote::route('/create'),
            'edit'   => EditCrmNote::route('/{record}/edit'),
        ];
    }
}
