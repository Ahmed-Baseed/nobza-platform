<?php

namespace App\Filament\Client\Resources\ContactMessageResource\Pages;

use App\Filament\Client\Resources\ContactMessageResource;
use Filament\Resources\Pages\ListRecords;

class ListContactMessages extends ListRecords
{
    protected static string $resource = ContactMessageResource::class;
}
