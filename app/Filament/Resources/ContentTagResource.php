<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use App\Filament\Resources\ContentTagResource\Pages\ListContentTags;
use App\Filament\Resources\ContentTagResource\Pages\CreateContentTag;
use App\Filament\Resources\ContentTagResource\Pages\EditContentTag;
use App\Filament\Resources\ContentTagResource\Pages;
use App\Models\ContentTag;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContentTagResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = ContentTag::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-hashtag';
    protected static string | \UnitEnum | null $navigationGroup  = 'Contenu';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nom')->required()->maxLength(255),
            TextInput::make('slug')->label('Slug')->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable()->sortable(),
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
            ->defaultSort('id', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }


    public static function getExportColumns(): array
    {
        return ['id' => 'ID', 'name' => 'Nom', 'slug' => 'Slug'];
    }

    public static function getExportRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListContentTags::route('/'),
            'create' => CreateContentTag::route('/create'),
            'edit'   => EditContentTag::route('/{record}/edit'),
        ];
    }
}
