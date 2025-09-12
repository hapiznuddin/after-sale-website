<?php

namespace App\Filament\Customer\Resources\Payments;

use App\Filament\Customer\Resources\Payments\Pages\CreatePayment;
use App\Filament\Customer\Resources\Payments\Pages\EditPayment;
use App\Filament\Customer\Resources\Payments\Pages\ListPayments;
use App\Filament\Customer\Resources\Payments\Schemas\PaymentForm;
use App\Filament\Customer\Resources\Payments\Tables\PaymentsTable;
use App\Models\Payment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CreditCard;
    protected static ?string $navigationLabel = 'Iuran Kebersihan';
    protected static ?string $pluralLabel = 'Iuran Kebersihan';
    // protected static ?string $recordTitleAttribute = 'payment';

    public static function form(Schema $schema): Schema
    {
        return PaymentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentsTable::configure($table);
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
            'index' => ListPayments::route('/'),
            'create' => CreatePayment::route('/create'),
            'edit' => EditPayment::route('/{record}/edit'),
        ];
    }
}
