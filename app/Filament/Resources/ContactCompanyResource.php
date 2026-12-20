<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use App\Filament\Resources\ContactCompanyResource\Pages\ListContactCompanies;
use App\Filament\Resources\ContactCompanyResource\Pages\CreateContactCompany;
use App\Filament\Resources\ContactCompanyResource\Pages\EditContactCompany;
use App\Filament\Resources\ContactCompanyResource\Pages;
use App\Models\ContactCompany;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContactCompanyResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = ContactCompany::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-building-office';
    protected static string | \UnitEnum | null $navigationGroup  = 'Contacts';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                TextInput::make('company_name')->label('Nom')->required()->maxLength(255),
                TextInput::make('company_email')->label('Email')->email(),
                TextInput::make('company_website')->label('Site web')->url(),
                Textarea::make('company_address')->label('Adresse')->rows(2),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company_name')->label('Entreprise')->searchable()->sortable(),
                TextColumn::make('company_email')->label('Email')->searchable(),
                TextColumn::make('company_website')->label('Site web')->toggleable(isToggledHiddenByDefault:true),
                TextColumn::make('created_at')->label('Créé')->dateTime('d/m/Y')->sortable()->toggleable(isToggledHiddenByDefault:true),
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
        return ['id' => 'ID', 'company_name' => 'Entreprise', 'company_email' => 'Email', 'company_website' => 'Site', 'company_address' => 'Adresse', 'created_at' => 'Créé le'];
    }

    public static function getExportRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListContactCompanies::route('/'),
            'create' => CreateContactCompany::route('/create'),
            'edit'   => EditContactCompany::route('/{record}/edit'),
        ];
    }
}
