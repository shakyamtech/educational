<?php

namespace App\Filament\Resources;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use App\Filament\Resources\ContactMessageResource\Pages;
use App\Filament\Resources\ContactMessageResource\RelationManagers;
use App\Models\ContactUs;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Collection;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;


class ContactMessageResource extends Resource

{
    protected static ?int $navigationSort = 5;
    protected static ?string $model = ContactUs::class;


    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';


        public static function getNavigationBadge(): ?string
        {
            // Adjust 'is_read' to match the column name in your contact_messages table
            return static::getModel()::where('is_read', 0)->count() ?: null;
        }

        public static function getNavigationBadgeColor(): ?string
        {
            // Displays a danger (red) color to highlight new messages
            return 'danger';
        }

public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('name')
                ->disabled(), // Makes it read-only
            Forms\Components\TextInput::make('address')
                ->disabled(),
            Forms\Components\TextInput::make('phone')
                ->disabled(),
            Forms\Components\TextInput::make('subject')
                ->disabled(),
            Forms\Components\Textarea::make('message')
                ->disabled(),
            // The toggle button is removed from here
        ]);

}

 public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->url(fn ($record) => static::getUrl('view', ['record' => $record])),
                Tables\Columns\TextColumn::make('address'),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('subject'),
                Tables\Columns\TextColumn::make('message'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date Received')
                    ->dateTime(),
                Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                'new' => 'warning',
                'contacted' => 'success',
                default => 'gray',
                }),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
            ->options([
            'new' => 'New Inquiries',
            'contacted' => 'Already Contacted',
            ]),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('markAsRead')
                        ->label('Mark as Contacted')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn (\Illuminate\Database\Eloquent\Collection $records) => $records->each->update(['status' => 'contacted'])),
                ]),
            ]); // Added a semicolon here and fixed the bracket order
    }



    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactMessages::route('/'),
            'view' => Pages\ViewContactMessage::route('/{record}'),

        ];
    }
    public static function canCreate(): bool
{
    return false; // This removes the "New" button entirely from the dashboard
}
public static function canEdit($record): bool
{
    return false; // This globally disables editing for this resource
}
}
