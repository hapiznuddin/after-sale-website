<?php

namespace App\Filament\Customer\Resources\Profiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')->label('Foto Profil')->circular(),
                TextColumn::make('name')->label('Nama Lengkap'),
                TextColumn::make('user.email')->label('Email'),
                TextColumn::make('phone')->label('Nomor Telepon'),
                TextColumn::make('cluster')->label('Cluster'),
                TextColumn::make('type')->label('Tipe'),
                TextColumn::make('address')->label('Alamat Detail'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
