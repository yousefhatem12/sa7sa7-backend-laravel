<?php

namespace App\Filament\Resources\CommentResource\Pages;

use App\Filament\Resources\CommentResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditComment extends EditRecord
{
    protected static string $resource = CommentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (blank($data['author_name'] ?? null) && filled($data['user_id'] ?? null)) {
            $data['author_name'] = User::find($data['user_id'])?->name;
        }

        if (($data['status'] ?? null) === 'approved' && blank($data['approved_at'] ?? null)) {
            $data['approved_at'] = now();
        } elseif (($data['status'] ?? null) !== 'approved') {
            $data['approved_at'] = null;
        }

        return $data;
    }
}
