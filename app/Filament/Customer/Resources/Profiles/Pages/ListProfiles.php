<?php

namespace App\Filament\Customer\Resources\Profiles\Pages;

use App\Filament\Customer\Resources\Profiles\ProfileResource;
use App\Models\Customer;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListProfiles extends ListRecords
{
    protected static string $resource = ProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Profil')
                ->visible(fn () => ! Customer::where('user_id', Auth::id())->exists()),
        ];
    }
}
