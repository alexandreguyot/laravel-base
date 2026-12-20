<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use App\Filament\Resources\LessonResource\Pages\ListLessons;
use App\Filament\Resources\LessonResource\Pages\CreateLesson;
use App\Filament\Resources\LessonResource\Pages\EditLesson;
use App\Filament\Resources\LessonResource\Pages;
use App\Models\Lesson;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LessonResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = Lesson::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-book-open';
    protected static string | \UnitEnum | null $navigationGroup  = 'Formation';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                Select::make('course_id')->label('Cours')->relationship('course','title')->searchable()->preload()->required(),
                TextInput::make('title')->label('Titre')->required()->maxLength(255),
                TextInput::make('position')->label('Position')->numeric()->default(0),
                Toggle::make('is_published')->label('Publié')->inline(false),
                Toggle::make('is_free')->label('Gratuit')->inline(false),
            ])->columns(3),
            Textarea::make('short_text')->label('Résumé')->rows(2)->columnSpanFull(),
            RichEditor::make('long_text')->label('Contenu')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->sortable(),
                TextColumn::make('course.title')->label('Cours')->badge(),
                TextColumn::make('position')->label('Pos.')->sortable(),
                IconColumn::make('is_published')->label('Publié')->boolean(),
                IconColumn::make('is_free')->label('Gratuit')->boolean(),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('course')->label('Cours')->relationship('course','title'),
                TernaryFilter::make('is_published')->label('Publié'),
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
        return ['id' => 'ID', 'title' => 'Titre', 'position' => 'Position', 'is_published' => 'Publié', 'is_free' => 'Gratuit'];
    }

    public static function getExportRelations(): array
    {
        return ['course.title' => 'Cours'];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListLessons::route('/'),
            'create' => CreateLesson::route('/create'),
            'edit'   => EditLesson::route('/{record}/edit'),
        ];
    }
}
