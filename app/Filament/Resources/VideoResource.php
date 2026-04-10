<?php

namespace App\Filament\Resources;

use App\Models\Video;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Resources\VideoResource\Pages;

class VideoResource extends Resource
{
    protected static ?string $model = Video::class;
    protected static ?string $navigationLabel = 'Manage Videos';
    protected static ?string $navigationIcon = 'heroicon-o-video-camera';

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
                Forms\Components\TextInput::make('title')->required(),
                Forms\Components\Select::make('course_id')
                    ->relationship('course', 'title') // Change 'name' to 'title' if phpMyAdmin shows 'title'
                    ->required(),
                Forms\Components\TextInput::make('video_url')->url()->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('course.title')->label('Course'),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(), // This adds the delete button back
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVideos::route('/'),
            'create' => Pages\CreateVideo::route('/create'), // This enables the "New" button
            'edit' => Pages\EditVideo::route('/{record}/edit'),
        ];
    }
}
