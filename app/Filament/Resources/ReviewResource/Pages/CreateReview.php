<?php

namespace App\Filament\Resources\ReviewResource\Pages;

use App\Filament\Resources\ReviewResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

class CreateReview extends CreateRecord
{
    protected static string $resource = ReviewResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (blank($data['author_name'] ?? null) && filled($data['user_id'] ?? null)) {
            $data['author_name'] = User::find($data['user_id'])?->name;
        }

        return $data;
    }
}
