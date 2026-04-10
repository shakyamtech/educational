<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use App\Models\Student;


class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

        public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            \Filament\Forms\Components\TextInput::make('name')
                ->required(),
            \Filament\Forms\Components\TextInput::make('email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true),
            \Filament\Forms\Components\TextInput::make('password')
                ->password()
                ->required(fn (string $context): bool => $context === 'create') // Only required when creating
                ->dehydrateStateUsing(fn ($state) => \Illuminate\Support\Facades\Hash::make($state))
                ->dehydrated(fn ($state) => filled($state)),

            // THE AUTO-LINKING SELECT FIELD
            Select::make('phone')
                ->label('Link to Student Record')
                ->placeholder('Select a registered student')
                ->options(Student::all()->pluck('name', 'phone')) // Shows Name, saves Phone
                ->searchable() // Allows you to type the name to find them quickly
                ->required()
                ->helperText('Choosing a student here will automatically link their bills to this login account.'),


                // ADD THIS PART BELOW TO SHOW THE COURSE SELECT
            Forms\Components\Select::make('courses')
                ->relationship('courses', 'title') // Use 'title' because your DB uses 'title' not 'name'
                ->multiple() // This allows a user to be enrolled in many courses
                ->preload()
                ->label('Enrolled Courses'),



        ]);
}
    public static function table(Table $table): Table
{
    return $table
        ->columns([
            \Filament\Tables\Columns\TextColumn::make('name')->searchable(),
            \Filament\Tables\Columns\TextColumn::make('email')->searchable(),
            \Filament\Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ])
        // ... rest of your code (filters, actions)
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
