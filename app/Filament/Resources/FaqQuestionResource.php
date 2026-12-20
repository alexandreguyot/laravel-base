<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use App\Filament\Resources\FaqQuestionResource\Pages\ListFaqQuestions;
use App\Filament\Resources\FaqQuestionResource\Pages\CreateFaqQuestion;
use App\Filament\Resources\FaqQuestionResource\Pages\EditFaqQuestion;
use App\Filament\Resources\FaqQuestionResource\Pages;
use App\Models\FaqQuestion;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FaqQuestionResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = FaqQuestion::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-question-mark-circle';
    protected static string | \UnitEnum | null $navigationGroup  = 'FAQ';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category_id')->label('Catégorie')->relationship('category','category')->searchable()->preload(),
            TextInput::make('question')->label('Question')->required()->maxLength(255)->columnSpanFull(),
            RichEditor::make('answer')->label('Réponse')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')->label('Question')->searchable()->sortable()->limit(60),
                TextColumn::make('category.category')->label('Catégorie')->badge(),
                TextColumn::make('created_at')->label('Créé')->dateTime('d/m/Y')->sortable()->toggleable(isToggledHiddenByDefault:true),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('category')->label('Catégorie')->relationship('category','category'),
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
        return ['id' => 'ID', 'question' => 'Question', 'answer' => 'Réponse', 'created_at' => 'Créé le'];
    }

    public static function getExportRelations(): array
    {
        return ['category.category' => 'Catégorie'];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListFaqQuestions::route('/'),
            'create' => CreateFaqQuestion::route('/create'),
            'edit'   => EditFaqQuestion::route('/{record}/edit'),
        ];
    }
}
