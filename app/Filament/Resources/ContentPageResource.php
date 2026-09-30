<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use App\Filament\Resources\ContentPageResource\Pages\ListContentPages;
use App\Filament\Resources\ContentPageResource\Pages\CreateContentPage;
use App\Filament\Resources\ContentPageResource\Pages\EditContentPage;
use App\Filament\Resources\ContentPageResource\Pages;
use App\Models\ContentPage;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContentPageResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = ContentPage::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-document-text';
    protected static string | \UnitEnum | null $navigationGroup  = 'Contenu';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                TextInput::make('title')->label('Titre')->required()->maxLength(255),
                TextInput::make('slug')->label('Slug')->maxLength(255),
                Toggle::make('use_builder')->label('Page Builder actif')->inline(false),
            ])->columns(3),
            Textarea::make('excerpt')->label('Extrait')->rows(2)->columnSpanFull(),
            RichEditor::make('page_text')->label('Contenu')->columnSpanFull(),
            Select::make('category')->label('Catégories')->relationship('category','name')->multiple()->preload(),
            Select::make('tag')->label('Tags')->relationship('tag','name')->multiple()->preload(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->sortable(),
                TextColumn::make('slug')->label('Slug')->toggleable(isToggledHiddenByDefault:true),
                IconColumn::make('use_builder')->label('Builder')->boolean(),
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
        return ['id' => 'ID', 'title' => 'Titre', 'slug' => 'Slug', 'use_builder' => 'Builder', 'created_at' => 'Créé le'];
    }

    public static function getExportRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListContentPages::route('/'),
            'create' => CreateContentPage::route('/create'),
            'edit'   => EditContentPage::route('/{record}/edit'),
        ];
    }
}
