<x-filament-panels::page>
    @forelse($this->getBills() as $bill)
        <x-filament::section class="mb-6">
            <x-slot name="heading">
                Official Payment Receipt: {{ $bill->course->name ?? 'Course' }}
            </x-slot>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 p-6 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm">
                {{-- Student Info --}}
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Student Name</p>
                    <p class="text-lg font-bold text-primary-600">{{ $bill->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Registration Number</p>
                    <p class="text-lg font-bold">{{ $bill->reg_no ?? 'Not Assigned' }}</p>
                </div>

                {{-- Add this section inside your grid to show the date --}}
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Admission Date</p>
                    <p class="text-lg font-bold">
                        {{-- This formats the date to something like: Jan 15, 2026 --}}
                        {{ \Carbon\Carbon::parse($bill->admissiondate)->format('M d, Y') }}
                    </p>
                </div>

                 <div>
                    <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Fee Payment Date</p>
                    <p class="text-lg font-bold text-success-600">
                        {{-- This shows the date of the most recent update to the payment record --}}
                        {{ \Carbon\Carbon::parse($bill->updated_at)->format('M d, Y') }}
                    </p>
                </div>

                {{-- Course Info --}}
                <div class="md:col-span-2 border-t border-gray-100 dark:border-gray-800 pt-4">
                    <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Enrolled Course</p>
                    <p class="text-md font-medium">{{ $bill->course }}</p>
                </div>

                {{-- Financials --}}
                <div class="grid grid-cols-1 md:grid-cols-3 md:col-span-2 gap-4 mt-2">
                    <div>
                        <p class="text-xs text-gray-400 uppercase">Course Price</p>
                        <p class="text-lg font-bold text-primary-600">NPR {{-- If total_amount (Agreed Fee) is set, use it. Otherwise, pull from course relationship --}}
       NPR {{ number_format($bill->total_amount > 0 ? $bill->total_amount : ($bill->course_rel->price ?? 0), 2) }}
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase">Amount Paid</p>
                        <p class="font-bold text-success-600">NPR {{ number_format($bill->paid_amount ?? 0, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase text-danger-500">Remaining Due</p>
                            @php
                                // Logic to calculate due based on Agreed Fee vs Paid Amount
                                $totalFee = $bill->total_amount ?? ($bill->course_rel->price ?? 0);
                                $remainingDue = $totalFee - ($bill->paid_amount ?? 0);
                            @endphp
                            <p class="font-bold text-danger-600">NPR {{ number_format($remainingDue, 2) }}</p>
                    </div>
                </div>

                {{-- Status Indicator --}}
                <div class="md:col-span-2 mt-2">
                    <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Current Status</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-success-500"></span>
                        </span>
                        <p class="font-bold text-success-600">Registered (Batch 2083)</p>
                    </div>
                </div>
            </div>

            {{-- Footer & Download --}}
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 border-t border-gray-100 dark:border-gray-800 pt-6">
                <p class="text-sm text-gray-500 italic">Please keep this digital receipt for your official records at Microsoft Silverlight Institute.</p>

                <x-filament::button
                    wire:click="downloadReceipt({{ $bill->id }})"
                    icon="heroicon-m-arrow-down-tray"
                    color="success">
                    Download Official PDF
                </x-filament::button>
            </div>
        </x-filament::section>
    @empty
        <x-filament::section>
            <div class="text-center py-12">
                <p class="text-gray-500">No course registrations found for your phone number.</p>
            </div>
        </x-filament::section>
    @endforelse
</x-filament-panels::page>
