<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Product updated')
            ->body('The product has been updated successfully.');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('view_on_site')
                ->label('View on Site')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn () => route('store.product', $this->record->slug))
                ->openUrlInNewTab()
                ->color('info'),
            Actions\Action::make('view_products')
                ->label('Back to Products')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray'),
        ];
    }
}
