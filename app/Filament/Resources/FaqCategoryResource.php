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
use App\Filament\Resources\FaqCategoryResource\Pages\ListFaqCategories;
use App\Filament\Resources\FaqCategoryResource\Pages\CreateFaqCategory;
use App\Filament\Resources\FaqCategoryResource\Pages\EditFaqCategory;
use App\Filament\Resources\FaqCategoryResource\Pages;
use App\Models\FaqCategory;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FaqCategoryResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = FaqCategory::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-folder';
    protected static string | \UnitEnum | null $navigationGroup  = 'FAQ';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('category')->label('Catégorie')->required()->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category')->label('Catégorie')->searchable()->sortable(),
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
        return ['id' => 'ID', 'category' => 'Catégorie'];
    }

    public static function getExportRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListFaqCategories::route('/'),
            'create' => CreateFaqCategory::route('/create'),
            'edit'   => EditFaqCategory::route('/{record}/edit'),
        ];
    }
}
