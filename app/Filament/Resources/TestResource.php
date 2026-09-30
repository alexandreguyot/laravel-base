<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use App\Filament\Resources\TestResource\Pages\ListTests;
use App\Filament\Resources\TestResource\Pages\CreateTest;
use App\Filament\Resources\TestResource\Pages\EditTest;
use App\Filament\Resources\TestResource\Pages;
use App\Models\Test;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TestResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = Test::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-clipboard-document-check';
    protected static string | \UnitEnum | null $navigationGroup  = 'Formation';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                Select::make('course_id')->label('Cours')->relationship('course','title')->searchable()->preload(),
                Select::make('lesson_id')->label('Leçon')->relationship('lesson','title')->searchable()->preload(),
                TextInput::make('title')->label('Titre')->required()->maxLength(255),
                Toggle::make('is_published')->label('Publié')->inline(false),
            ])->columns(2),
            Textarea::make('description')->label('Description')->rows(3)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->sortable(),
                TextColumn::make('course.title')->label('Cours')->badge(),
                TextColumn::make('lesson.title')->label('Leçon')->toggleable(isToggledHiddenByDefault:true),
                IconColumn::make('is_published')->label('Publié')->boolean(),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('course')->label('Cours')->relationship('course','title'),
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
        return ['id' => 'ID', 'title' => 'Titre', 'is_published' => 'Publié', 'created_at' => 'Créé le'];
    }

    public static function getExportRelations(): array
    {
        return ['course.title' => 'Cours', 'lesson.title' => 'Leçon'];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListTests::route('/'),
            'create' => CreateTest::route('/create'),
            'edit'   => EditTest::route('/{record}/edit'),
        ];
    }
}
