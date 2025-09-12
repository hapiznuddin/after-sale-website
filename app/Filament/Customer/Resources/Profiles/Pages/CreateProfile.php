<?php

namespace App\Filament\Customer\Resources\Profiles\Pages;

use App\Filament\Customer\Resources\Profiles\ProfileResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProfile extends CreateRecord
{
    protected static ?string $title = 'Buat Profil';
    protected static string $resource = ProfileResource::class;
}
