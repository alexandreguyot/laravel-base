<?php
namespace App\Filament\Resources;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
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
use App\Filament\Resources\ContactContactResource\Pages\ListContactContacts;
use App\Filament\Resources\ContactContactResource\Pages\CreateContactContact;
use App\Filament\Resources\ContactContactResource\Pages\EditContactContact;
use App\Filament\Resources\ContactContactResource\Pages;
use App\Models\ContactContact;
use Filament\Forms;
use App\Filament\Concerns\HasExportAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContactContactResource extends Resource
{
    use HasExportAction;

    protected static ?string $model            = ContactContact::class;
    protected static string | \BackedEnum | null $navigationIcon   = 'heroicon-o-user';
    protected static string | \UnitEnum | null $navigationGroup  = 'Contacts';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                Select::make('company_id')->label('Entreprise')->relationship('company','company_name')->searchable()->preload(),
                TextInput::make('contact_first_name')->label('Prénom')->required(),
                TextInput::make('contact_last_name')->label('Nom')->required(),
            ])->columns(3),
            Section::make('Coordonnées')->schema([
                TextInput::make('contact_email')->label('Email')->email(),
                TextInput::make('contact_phone_1')->label('Téléphone 1'),
                TextInput::make('contact_phone_2')->label('Téléphone 2'),
                TextInput::make('contact_skype')->label('Skype'),
                Textarea::make('contact_address')->label('Adresse')->rows(2)->columnSpan(2),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('contact_first_name')->label('Prénom')->searchable()->sortable(),
                TextColumn::make('contact_last_name')->label('Nom')->searchable()->sortable(),
                TextColumn::make('company.company_name')->label('Entreprise')->badge(),
                TextColumn::make('contact_email')->label('Email')->searchable()->toggleable(isToggledHiddenByDefault:true),
                TextColumn::make('created_at')->label('Créé')->dateTime('d/m/Y')->sortable()->toggleable(isToggledHiddenByDefault:true),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('company')->label('Entreprise')->relationship('company','company_name'),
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
        return ['id' => 'ID', 'contact_first_name' => 'Prénom', 'contact_last_name' => 'Nom', 'contact_email' => 'Email', 'contact_phone_1' => 'Téléphone', 'created_at' => 'Créé le'];
    }

    public static function getExportRelations(): array
    {
        return ['company.company_name' => 'Entreprise'];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListContactContacts::route('/'),
            'create' => CreateContactContact::route('/create'),
            'edit'   => EditContactContact::route('/{record}/edit'),
        ];
    }
}
