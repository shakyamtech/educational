<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Filament\Resources\CourseResource\RelationManagers;
use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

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
            Section::make('Course Details')
            ->schema([Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->required(),
                Forms\Components\RichEditor::make('overview')
                    ->required(),
                Forms\Components\Group::make([
                Forms\Components\TextInput::make('duration')
                    ->placeholder('e.g. 10 Hours')
                    ->required(),
                Forms\Components\TextInput::make('price')
                    ->numeric()
                    ->prefix('$')
                    ->required(),
            ])->columns(2),

    Forms\Components\Group::make([
        Forms\Components\TextInput::make('lectures_count')
            ->label('Lectures')
            ->numeric()
            ->default(0),
        Forms\Components\TextInput::make('quizzes_count')
            ->label('Quizzes')
            ->numeric()
            ->default(0),
        Forms\Components\TextInput::make('student_limit')
            ->label('Max Students')
            ->numeric(),
    ])->columns(3),

    Forms\Components\Select::make('teacher_id')
        ->relationship('teacher', 'name')
        ->required(),


                ]),

                 Repeater::make('curriculams')
               ->grid(2)
               ->columnSpanFull()
               ->relationship('curriculams')
                  ->schema([
                    Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                     Forms\Components\TextInput::make('description')
                    ->required()
                    ->maxLength(255),
            ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image'),
                TextColumn::make('title')
                ->searchable()
                ->sortable()
                ->weight('bold'),
                TextColumn::make('teacher.name')
                ->label('Instructor')
                ->sortable(),

            TextColumn::make('duration')
                ->badge() // Puts it in a nice colored bubble
                ->color('warning'), // Yellow color to match your theme

            TextColumn::make('price')
                ->money('npr') // Formats as currency (e.g., Rs.)
                ->sortable(),

            TextColumn::make('lectures_count')
                ->label('Lectures')
                ->numeric(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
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
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}
