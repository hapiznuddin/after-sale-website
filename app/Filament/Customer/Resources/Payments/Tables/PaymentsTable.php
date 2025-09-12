<?php

namespace App\Filament\Customer\Resources\Payments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cluster')->label('Cluster'),
                TextColumn::make('type')->label('Tipe'),
                TextColumn::make('amount')->label('Jumlah'),
                TextColumn::make('month')->label('Bulan'),
                TextColumn::make('total_amount')->label('Total'),
                BadgeColumn::make('status')->label('Status')->colors([
                    'success' => 'Lunas',
                ]),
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
