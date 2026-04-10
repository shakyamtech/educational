<?php

namespace App\Filament\Resources;

use Filament\Tables\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;
use App\Filament\Resources\StudentResource\Pages;
use App\Models\Student;
use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms\Components\DatePicker;


class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    public static function getNavigationBadge(): ?string
    {

    // return static::getModel()::where('is_read', 0)->count() ?: null;
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function getEloquentQuery(): Builder
    {
        // This tells the system to get the students faster
        return parent::getEloquentQuery();
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Student Information')
                    ->schema([
                        TextInput::make('reg_no')
                            ->label('Registration Number')
                            ->disabled()
                            ->dehydrated(false), // Prevents trying to save a disabled field

                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        DatePicker::make('dateofbirth')
                            ->required() // This ensures you don't get the error again
                            ->label('Date of Birth')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        TextInput::make('qualification')
                            ->label('Educational Qualification')
                            ->placeholder('e.g. SLC / +2 / Bachelor')
                            ->required(), // This prevents the SQL error by forcing a value

                        TextInput::make('address')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('phone')
                            ->tel()
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Academic & Payment Details')
                    ->schema([
                        Select::make('course')
                            ->options([
                                'Diploma' => 'Diploma',
                                'Ms-Office Package' => 'Ms-Office Package',
                                'Basic Computer Course' => 'Basic Computer Course',
                                'Accounting Tally Prime' => 'Accounting Tally Prime',
                                'Diploma In Computer Application' => 'Diploma In Computer Application',
                                'Graphic Design' => 'Graphic Design',
                                'Professional Video Editing' => 'Professional Video Editing',
                                'Web Development' => 'Web Development',
                                'Digital Marketing' => 'Digital Marketing',
                            ])
                            ->required()
                            ->reactive(), // Makes it react to changes

                        TextInput::make('total_amount')
                            ->label('Agreed Total Fee (NPR)')
                            ->numeric()
                            ->prefix('NPR')
                            ->helperText('Leave empty to use the standard course price. Enter a value if you bargained a different price.')
                            ->placeholder('e.g. 12000'),


                        TextInput::make('paid_amount')
                            ->label('Amount Paid (NPR)')
                            ->numeric()
                            ->prefix('NPR')
                            ->default(0)
                            ->helperText('Update this whenever the student makes a payment.'),

                        TextInput::make('class_time')
                            ->maxLength(255),

                        TextInput::make('roll')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Guardian & Media')
                    ->schema([
                        TextInput::make('guardian')
                            ->required(),

                        TextInput::make('guardiancontact')
                            ->label('Guardian Contact')
                            ->tel()
                            ->required(),

                        FileUpload::make('photo')
                            ->image()
                            ->directory('students')
                            ->disk('public')
                            ->visibility('public'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->disk('public')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('reg_no')
                    ->label('Reg No')
                    ->searchable(),

                Tables\Columns\TextColumn::make('course'),

               Tables\Columns\TextColumn::make('due_amount')
                    ->label('Remaining Due')
                    ->money('NPR')
                    ->getStateUsing(function ($record) {
                        // Optimization: Fetch all courses once and store them in memory
                        static $coursePrices;
                        $coursePrices ??= \App\Models\Course::pluck('price', 'title')->toArray();

                        // Calculate total: Use bargain price if exists, otherwise standard price
                        $standardPrice = $coursePrices[$record->course] ?? 0;
                        $total = $record->total_amount ?? $standardPrice;

                        return $total - ($record->paid_amount ?? 0);
                    })
                    ->color('danger'),

                // Column showing what they have paid
                Tables\Columns\TextColumn::make('paid_amount')
                    ->label('Paid')
                    ->money('NPR')
                    ->sortable(),



                Tables\Columns\TextColumn::make('phone')
                    ->toggleable(isToggledHiddenByDefault: true),
                ])

                ->filters([
                    Tables\Filters\Filter::make('has_due')
                        ->label('Students with Dues')
                        ->query(function (Builder $query) {
                            return $query->whereRaw('(total_amount - paid_amount) > 0');
                        }),
                ])

                ->actions([
                Action::make('downloadReceipt')
                    ->label('Bill')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(fn ($record) => static::downloadReceipt($record)),
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('whatsappReminder')
                        ->label('WhatsApp Reminder')
                        ->icon('heroicon-o-chat-bubble-bottom-center-text')
                        ->color('success')
                        ->url(function ($record) {
                                static $coursePrices;
                                $coursePrices ??= \App\Models\Course::pluck('price', 'title')->toArray();

                                $total = $record->total_amount ?? ($coursePrices[$record->course] ?? 0);
                                $paid = $record->paid_amount ?? 0;
                                $due = $total - $paid;

                            // 2. Format the phone number (Ensuring it starts with Nepal's 977)
                            $phone = preg_replace('/^0/', '', $record->phone); // Remove leading 0 if exists
                            if (!str_starts_with($phone, '977')) {
                                $phone = '977' . $phone;
                            }

                            // 3. Create the message
                            $message = "नमस्ते {$record->name}! This is a reminder from Microsoft Silverlight Institute regarding your course: {$record->course}. \n\n" .
                                    "Total Fee: NPR " . number_format($total, 2) . "\n" .
                                    "Amount Paid: NPR " . number_format($paid, 2) . "\n" .
                                    "Remaining Due: NPR " . number_format($due, 2) . "\n\n" .
                                    "Please visit the office or pay via eSewa/Khalti to clear your dues. Thank you!";

                            return "https://wa.me/{$phone}?text=" . urlencode($message);
                        })
                        ->openUrlInNewTab(), // Opens WhatsApp in a new tab so you don't lose your admin page

            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
                BulkAction::make('markPresent')
                    ->label('Mark Selected Present')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(function (Collection $records) {
                        $records->each(function ($student) {
                            \App\Models\Attendance::updateOrCreate(
                                ['student_id' => $student->id, 'attendance_date' => now()->toDateString()],
                                ['check_in_time' => now()->toTimeString(), 'status' => 'Present']
                            );
                        });
                    })
                    ->deselectRecordsAfterCompletion(),
            ]);
    }

    public static function downloadReceipt($record)
    {
        // 1. Fetch the course data
        $courseData = \App\Models\Course::where('title', $record->course)->first();

        // 2. LOGIC: Use the bargain price if it exists, otherwise use the standard price
        $total = $record->total_amount ?? ($courseData->price ?? 0);

        $paid = $record->paid_amount ?? 0;
        $due = $total - $paid;

        // 3. Pass the correct variables to the PDF view
        $pdf = Pdf::loadView('pdf.receipt', [
            'student' => $record,
            'total'   => $total,
            'paid'    => $paid,
            'due'     => $due,
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            "receipt-{$record->reg_no}.pdf"
        );
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}
