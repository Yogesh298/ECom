<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\Filament\Resources\CategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Category updated')
            ->body('The category has been updated successfully.');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete Category')
                ->modalDescription('Are you sure you want to delete this category? Products in this category will not be deleted.')
                ->modalSubmitActionLabel('Yes, delete it'),
            Actions\Action::make('view_on_site')
                ->label('View on Site')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn () => route('store.category', $this->record->slug))
                ->openUrlInNewTab()
                ->color('info'),
            Actions\Action::make('view_categories')
                ->label('Back to Categories')
                ->url(static::getResource()::getUrl('index'))
                ->color('gray'),
        ];
    }
}
