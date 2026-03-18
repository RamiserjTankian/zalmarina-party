<?php

namespace App\Filament\Resources\CustomerEventBalances\Pages;

use App\Filament\Resources\CustomerEventBalances\CustomerEventBalanceResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;

class ViewCustomerEventBalance extends ViewRecord
{
    protected static string $resource = CustomerEventBalanceResource::class;

    public function infolist(Schema $schema): Schema
    {
        return CustomerEventBalanceResource::infolist($schema);
    }
}
