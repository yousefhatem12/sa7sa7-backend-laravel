<?php

namespace App\Filament\Resources\SettingResource\Pages;

use App\Filament\Resources\SettingResource;
use App\Models\Setting;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSettings extends ListRecords
{
    protected static string $resource = SettingResource::class;

    public function mount(): void
    {
        Setting::ensureWhatsBotDefaults();

        parent::mount();
    }

    protected function getHeaderActions(): array
    {
        return [
            SettingResource::makeConfigureWhatsBotAction(),
            SettingResource::makeTestWhatsBotConnectionAction(),
            Actions\CreateAction::make(),
        ];
    }
}
