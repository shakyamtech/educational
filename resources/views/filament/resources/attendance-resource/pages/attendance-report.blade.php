<x-filament-panels::page>
    <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="p-6">
            <table class="w-full text-left divide-y divide-gray-200 dark:divide-white/5">
                <thead>
                    <tr class="text-sm font-semibold text-gray-500 dark:text-gray-400">
                        <th class="px-4 py-3">Roll No</th>
                        <th class="px-4 py-3">Student Name</th>
                        <th class="px-4 py-3 text-success-600">Present</th>
                        <th class="px-4 py-3 text-warning-600">Late</th>
                        <th class="px-4 py-3 text-danger-600">Absent</th>
                        <th class="px-4 py-3">Percentage</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-white/5">
                    @foreach($reportData as $data)
                        <tr class="text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/5">
                            <td class="px-4 py-3 font-medium">{{ $data['roll'] }}</td>
                            <td class="px-4 py-3">{{ $data['name'] }}</td>
                            <td class="px-4 py-3 text-success-600 font-bold">{{ $data['present'] }}</td>
                            <td class="px-4 py-3 text-warning-600 font-bold">{{ $data['late'] }}</td>
                            <td class="px-4 py-3 text-danger-600 font-bold">{{ $data['absent'] }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-gray-500 rounded-full">
                                    {{ $data['percentage'] }}%
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
