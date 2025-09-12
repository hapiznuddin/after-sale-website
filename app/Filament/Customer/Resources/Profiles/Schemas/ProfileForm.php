<?php

namespace App\Filament\Customer\Resources\Profiles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->label('Nama Lengkap'),
                TextInput::make('phone')->required()->label('Nomor Telepon'),
                Select::make('cluster')->required()->label('Cluster')->options([
                    'Allura' => 'Allura',
                    'Gracia' => 'Gracia',
                    'Enchanta' => 'Enchanta',
                    'Lavisa' => 'Lavisa',
                    'Grandura' => 'Grandura',
                    'Regalia' => 'Regalia',
                ]),
                Select::make('type')->required()->label('Tipe')->options([
                    'A' => 'A',
                    'B' => 'B',
                    'C' => 'C',
                    'D' => 'D',
                    'E' => 'E',
                ]),
                Textarea::make('address')->required()->label('Alamat Detail'),
                FileUpload::make('photo')->label('Foto Profil')->image(),
                Hidden::make('user_id')
                    ->default(fn() => Auth::user()->id),
            ]);
    }
}
