<?php

namespace App\Filament\Customer\Resources\Profiles;

use App\Filament\Customer\Resources\Profiles\Pages\CreateProfile;
use App\Filament\Customer\Resources\Profiles\Pages\EditProfile;
use App\Filament\Customer\Resources\Profiles\Pages\ListProfiles;
use App\Filament\Customer\Resources\Profiles\Schemas\ProfileForm;
use App\Filament\Customer\Resources\Profiles\Tables\ProfilesTable;
use App\Models\Customer;
use App\Models\Profile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProfileResource extends Resource
{
    protected static ?string $model = Customer::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::UserCircle;
    protected static ?string $navigationLabel = 'Profil';
    protected static ?string $pluralLabel = 'Profil';

    // protected static ?string $recordTitleAttribute = 'Customer';

    public static function form(Schema $schema): Schema
    {
        return ProfileForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProfilesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProfiles::route('/'),
            'create' => CreateProfile::route('/create'),
            'edit' => EditProfile::route('/{record}/edit'),
        ];
    }
}
