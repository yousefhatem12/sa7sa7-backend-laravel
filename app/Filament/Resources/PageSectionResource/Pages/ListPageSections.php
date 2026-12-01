<?php

namespace App\Filament\Resources\PageSectionResource\Pages;

use App\Filament\Resources\PageSectionResource;
use App\Support\CmsCache;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPageSections extends ListRecords
{
    protected static string $resource = PageSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    /**
     * Filament reorders with a query-builder update, which skips model events.
     * Invalidate the public API cache explicitly so the new order is visible.
     *
     * @param  array<int | string>  $order
     */
    public function reorderTable(array $order): void
    {
        parent::reorderTable($order);

        CmsCache::invalidate();
    }
}
