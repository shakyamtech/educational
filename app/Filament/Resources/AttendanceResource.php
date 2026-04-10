<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use App\Filament\Resources\AttendanceResource\Pages;
use App\Filament\Resources\AttendanceResource\Pages\AttendanceReport;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-group';


    public static function getNavigationBadge(): ?string
    {
        // This counts how many attendance records were created today
        return static::getModel()::whereDate('created_at', Carbon::today())->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        // Makes the badge a different color (e.g., success/green or warning/orange)
        return 'success';
    }

    // We will use 'Attendance' (Singular) to match your sidebar
    protected static ?string $navigationGroup = 'Attendance';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('student_id')
                    ->label('Student Name')
                    ->relationship('student', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->name} ({$record->roll})")
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\DatePicker::make('attendance_date')
                    ->default(now())
                    ->required(),
                Forms\Components\TimePicker::make('check_in_time')
                    ->default(now())
                    ->required(),
                Forms\Components\Select::make('status')
                    ->options([
                        'Present' => 'Present',
                        'Late' => 'Late',
                        'Absent' => 'Absent',
                    ])
                    ->default('Present')
                    ->required(),
            ]);
    }

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Present' => 'success',
                    'Late' => 'warning',
                    'Absent' => 'danger',
                    default => 'gray',
                }),
            Tables\Columns\TextColumn::make('student.roll')
                ->label('Roll No')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('student.name')
                ->label('Student Name')
                ->searchable(),
            Tables\Columns\TextColumn::make('attendance_date')
                ->label('Date')
                ->date()
                ->sortable(),
            Tables\Columns\TextColumn::make('check_in_time')
                ->label('Check-in Time')
                ->time('h:i A'),
        ])
        ->filters([
            Tables\Filters\Filter::make('today')
                ->query(fn ($query) => $query->where('attendance_date', now()->toDateString()))
                ->default(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
                BulkAction::make('markPresent')
                    ->label('Mark Selected Present')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(function (Collection $records) {
                        $records->each(function ($record) {
                            Attendance::updateOrCreate(
                                [
                                    'student_id' => $record->student_id ?? $record->id,
                                    'attendance_date' => now()->toDateString()
                                ],
                                [
                                    'check_in_time' => now()->toTimeString(),
                                    'status' => 'Present'
                                ]
                            );
                        });
                    })
                    ->deselectRecordsAfterCompletion(),
            ]),
        ])
        ->selectable(); // Fixed: changed "-selectable()" to "->selectable()"
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
            'report' => Pages\AttendanceReport::route('/report'),
        ];
    }

    public static function getNavigationItems(): array
{
    return [
        ...parent::getNavigationItems(),
        \Filament\Navigation\NavigationItem::make('Monthly Report')
            ->url(static::getUrl('report'))
            ->icon('heroicon-o-document-chart-bar')
            ->group('Attendance') // This keeps it grouped with the main menu
            ->sort(2),
    ];
}
}
