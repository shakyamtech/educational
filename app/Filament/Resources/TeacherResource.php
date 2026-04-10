<?php


namespace App\Filament\Resources;
use Filament\Forms\Components\Section;
use App\Filament\Resources\TeacherResource\Pages;
use App\Models\Teacher;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;

class TeacherResource extends Resource
{
   protected static ?string $model = Teacher::class;
   protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    // Add this inside your TeacherResource class
        public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }


    protected static ?string $slug = 'teachers';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()::make()->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('roll')->label('Designation/Roll'),
                    TextInput::make('specialist')->label('Specialization'),
                    TextInput::make('qualification'),
                    TextInput::make('phone')->tel(),
                    TextInput::make('address'),
                    DatePicker::make('joineddate'),
                    FileUpload::make('photo')->directory('teachers-photos'),
                ])->columns(2)
            ]);
    }

    public static function getPages(): array
{
    return [
        'index' => Pages\ListTeachers::route('/'),
        'create' => Pages\CreateTeacher::route('/create'),
        'edit' => Pages\EditTeacher::route('/{record}/edit'),
    ];
}
public static function table(Tables\Table $table): Tables\Table
{
    return $table
        ->columns([
            Tables\Columns\ImageColumn::make('photo')
                ->circular(),
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('roll')
                ->label('Designation'),
            Tables\Columns\TextColumn::make('specialist'),
            Tables\Columns\TextColumn::make('phone'),
        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
}
}
