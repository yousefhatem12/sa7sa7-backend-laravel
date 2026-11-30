<?php

namespace App\Filament\Resources\CommentResource\Pages;

use App\Filament\Resources\CommentResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

class CreateComment extends CreateRecord
{
    protected static string $resource = CommentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (blank($data['author_name'] ?? null) && filled($data['user_id'] ?? null)) {
            $data['author_name'] = User::find($data['user_id'])?->name;
        }

        if (($data['status'] ?? null) === 'approved' && blank($data['approved_at'] ?? null)) {
            $data['approved_at'] = now();
        }

        return $data;
    }
}
