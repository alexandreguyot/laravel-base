<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use App\Filament\Resources\TaskResource\Pages\ListTasks;
use App\Filament\Resources\TaskResource\Pages\CreateTask;
use App\Filament\Resources\TaskResource\Pages\EditTask;
use App\Filament\Resources\TaskResource\Pages;
use App\Models\Task;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TaskResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = Task::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-check-circle';
    protected static string | \UnitEnum | null $navigationGroup  = 'Tâches';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                TextInput::make('name')->label('Tâche')->required()->maxLength(255)->columnSpanFull(),
                Select::make('status_id')->label('Statut')->relationship('status','name')->searchable()->preload(),
                Select::make('assigned_to_id')->label('Assignée à')->relationship('assignedTo','name')->searchable()->preload(),
                DatePicker::make('due_date')->label('Échéance')->displayFormat('d/m/Y'),
            ])->columns(3),
            Textarea::make('description')->label('Description')->rows(4)->columnSpanFull(),
            Select::make('tags')->label('Tags')->relationship('tag','name')->multiple()->preload(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Tâche')->searchable()->sortable(),
                TextColumn::make('status.name')->label('Statut')->badge(),
                TextColumn::make('assignedTo.name')->label('Assignée à'),
                TextColumn::make('due_date')->label('Échéance')->date('d/m/Y')->sortable(),
                TextColumn::make('created_at')->label('Créé')->dateTime('d/m/Y')->sortable()->toggleable(isToggledHiddenByDefault:true),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('status')->label('Statut')->relationship('status','name'),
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
        return ['id' => 'ID', 'name' => 'Tâche', 'description' => 'Description', 'due_date' => 'Échéance', 'created_at' => 'Créé le'];
    }

    public static function getExportRelations(): array
    {
        return ['status.name' => 'Statut', 'assignedTo.name' => 'Assignée à', 'tag.name' => 'Tags'];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListTasks::route('/'),
            'create' => CreateTask::route('/create'),
            'edit'   => EditTask::route('/{record}/edit'),
        ];
    }
}
