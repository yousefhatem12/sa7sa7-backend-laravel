<?php

namespace App\Filament\Resources\ContactInquiryResource\Pages;

use App\Filament\Resources\ContactInquiryResource;
use App\Models\ContactInquiry;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContactInquiry extends EditRecord
{
    protected static string $resource = ContactInquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('open_whatsapp')
                ->label('فتح واتساب')
                ->icon('heroicon-o-chat-bubble-oval-left-ellipsis')
                ->color('success')
                ->url(fn (ContactInquiry $record): ?string => $record->whatsapp_url, shouldOpenInNewTab: true)
                ->visible(fn (ContactInquiry $record): bool => filled($record->whatsapp_url)),
            Actions\DeleteAction::make(),
        ];
    }
}
