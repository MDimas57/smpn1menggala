<?php

namespace App\Filament\Resources\ContactResource\Pages;

use App\Filament\Resources\ContactResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewContact extends ViewRecord
{
    protected static string $resource = ContactResource::class;
    
    // Tambahkan ini untuk menandai "sudah dibaca" saat dibuka
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (isset($data['id']) && $data['is_read'] == false) {
            $contact = \App\Models\Contact::find($data['id']);
            if ($contact) {
                $contact->update(['is_read' => true]);
            }
        }
        return $data;
    }
}