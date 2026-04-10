<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EnquiryResource\Pages;
use App\Models\Enquiry; // Ensure this matches your Model name
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EnquiryResource extends Resource
{
    protected static ?int $navigationSort = 6;
    protected static ?string $model = Enquiry::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    public static function getNavigationBadge(): ?string
    {
        // This counts enquiries with an 'is_read' status of 0 (unread)
        return static::getModel()::where('is_read', 0)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        // Displays a warning (orange) color for new enquiries
        return 'warning';
    }

    // This fixes the "Contact Uses" label to say "Enquiries"
    protected static ?string $pluralModelLabel = 'Enquiries';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // You can leave this empty if you only want to VIEW data,
                // or add TextInput::make('name') etc. to allow editing.
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('phone_number'),
                Tables\Columns\TextColumn::make('course.title'),
                Tables\Columns\TextColumn::make('message')
                    ->limit(50),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date Received')
                    ->dateTime()
                    ->sortable(),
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
            ]);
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
            'index' => Pages\ListEnquiries::route('/'),
            'create' => Pages\CreateEnquiry::route('/create'),
            'edit' => Pages\EditEnquiry::route('/{record}/edit'),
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
