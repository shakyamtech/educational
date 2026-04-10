<?php

namespace App\Filament\Student\Resources;

use App\Models\Video;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Student\Resources\StudentVideoResource\Pages;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class StudentVideoResource extends Resource
{
    protected static ?string $model = Video::class;

    protected static ?string $navigationLabel = 'Tutorial Videos';

    protected static ?string $navigationIcon = 'heroicon-o-play-circle';


public static function getEloquentQuery(): Builder
{
    $userId = auth()->id();

    // This finds all videos that belong to courses where the current user is enrolled
    return parent::getEloquentQuery()
        ->whereHas('course.users', function ($query) use ($userId) {
            $query->where('users.id', $userId);
        });
}

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Video Lesson')
                    ->schema([
                        Infolists\Components\TextEntry::make('title')
                            ->label('Lesson Title'),

                        Infolists\Components\ViewEntry::make('video_url')
                            ->label('Watch Now')
                            ->view('filament.resources.video.player'),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Lesson Title')
                    ->searchable(),

                Tables\Columns\TextColumn::make('course.title')
                    ->label('Course Name'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Published'),

                Tables\Columns\TextColumn::make('video_url')
                    ->label('Watch Video')
                    ->icon('heroicon-m-play-circle')
                    ->color('primary')
                    ->url(fn (Video $record): string => $record->video_url)
                    ->openUrlInNewTab(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                ->modalWidth('5xl')
            ]);
    }

    public static function getPages(): array
{
    return [
        // Ensure these point to your new resource name
        'index' => Pages\ListStudentVideos::route('/'),
        'create' => Pages\CreateStudentVideo::route('/create'),
        'edit' => Pages\EditStudentVideo::route('/{record}/edit'),
    ];
}
}
