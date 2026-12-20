<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use App\Filament\Resources\CrmDocumentResource\Pages\ListCrmDocuments;
use App\Filament\Resources\CrmDocumentResource\Pages\CreateCrmDocument;
use App\Filament\Resources\CrmDocumentResource\Pages\EditCrmDocument;
use App\Filament\Resources\CrmDocumentResource\Pages;
use App\Models\CrmDocument;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CrmDocumentResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = CrmDocument::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-paper-clip';
    protected static string | \UnitEnum | null $navigationGroup  = 'CRM';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('customer_id')->label('Client')->relationship('customer','first_name')->searchable()->preload()->required(),
            TextInput::make('name')->label('Nom du document')->required()->maxLength(255),
            FileUpload::make('document')->label('Fichier')->disk('public')->directory('crm-documents'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.first_name')->label('Client')->searchable()->sortable(),
                TextColumn::make('name')->label('Nom')->searchable(),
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
        return ['id' => 'ID', 'name' => 'Nom document', 'created_at' => 'Créé le'];
    }

    public static function getExportRelations(): array
    {
        return ['customer.first_name' => 'Client'];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListCrmDocuments::route('/'),
            'create' => CreateCrmDocument::route('/create'),
            'edit'   => EditCrmDocument::route('/{record}/edit'),
        ];
    }
}
