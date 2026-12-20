<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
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
use App\Filament\Resources\CrmCustomerResource\Pages\ListCrmCustomers;
use App\Filament\Resources\CrmCustomerResource\Pages\CreateCrmCustomer;
use App\Filament\Resources\CrmCustomerResource\Pages\EditCrmCustomer;
use App\Filament\Resources\CrmCustomerResource\Pages;
use App\Models\CrmCustomer;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CrmCustomerResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = CrmCustomer::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-user-group';
    protected static string | \UnitEnum | null $navigationGroup  = 'CRM';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identité')->schema([
                TextInput::make('first_name')->label('Prénom')->required(),
                TextInput::make('last_name')->label('Nom')->required(),
                Select::make('status_id')->label('Statut')->relationship('status','name')->searchable()->preload(),
            ])->columns(3),
            Section::make('Contact')->schema([
                TextInput::make('email')->label('Email')->email(),
                TextInput::make('phone')->label('Téléphone'),
                TextInput::make('skype')->label('Skype'),
                TextInput::make('website')->label('Site web')->url(),
            ])->columns(2),
            Textarea::make('address')->label('Adresse')->rows(2),
            Textarea::make('description')->label('Notes')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')->label('Prénom')->searchable()->sortable(),
                TextColumn::make('last_name')->label('Nom')->searchable()->sortable(),
                TextColumn::make('status.name')->label('Statut')->badge(),
                TextColumn::make('email')->searchable()->toggleable(isToggledHiddenByDefault:true),
                TextColumn::make('phone')->label('Tél')->toggleable(isToggledHiddenByDefault:true),
                TextColumn::make('created_at')->label('Créé')->dateTime('d/m/Y')->sortable(),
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
        return ['id' => 'ID', 'first_name' => 'Prénom', 'last_name' => 'Nom', 'email' => 'Email', 'phone' => 'Téléphone', 'address' => 'Adresse', 'created_at' => 'Créé le'];
    }

    public static function getExportRelations(): array
    {
        return ['status.name' => 'Statut'];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListCrmCustomers::route('/'),
            'create' => CreateCrmCustomer::route('/create'),
            'edit'   => EditCrmCustomer::route('/{record}/edit'),
        ];
    }
}
