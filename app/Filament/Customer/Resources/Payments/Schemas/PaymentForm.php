<?php

namespace App\Filament\Customer\Resources\Payments\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                ])->reactive() // supaya bisa trigger perubahan
                    ->afterStateUpdated(function ($state, callable $set) {
                        $harga = match ($state) {
                            'A' => 500000,
                            'B' => 700000,
                            'C' => 900000,
                            'D' => 1100000,
                            'E' => 1300000,
                            default => 0,
                        };

                        $set('amount', $harga);
                    }),
                TextInput::make('amount')->required()->label('Jumlah Pembayaran')->numeric()->readOnly(),

                Select::make('month')->required()->label('Tagihan')->options([
                    '1 Bulan' => '1 Bulan',
                    '2 Bulan' => '2 Bulan',
                    '3 Bulan' => '3 Bulan',
                ])->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $harga = (int) $get('amount');
                        $bulan = (int) $state;

                        if ($harga > 0 && $bulan > 0) {
                            $set('total_amount', $harga * $bulan);
                        }
                    }),
                TextInput::make('total_amount')->required()->label('Total Pembayaran')->numeric()->readOnly(),

                Select::make('method')->required()->label('Pilih Pembayaran')->options([
                    'BCA - 767766655' => 'BCA - 767766655',
                    'Mandiri - 1878727881818' => 'Mandiri - 1878727881818',
                    'BRI - 16156662772622' => 'BRI - 16156662772622',
                    'BNI - 187277288282' => 'BNI - 187277288282'
                ]),
                FileUpload::make('photo')->required()->label('Upload Bukti Pembayaran')->image()->columnSpanFull(),
                Hidden::make('status')->default('Lunas'),
                // Hidden::make('customer_id')
                //     ->default(fn() => Auth::user()?->customer?->id),
            ]);
    }
}
