<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Schedule - GINGOOG CITY COLLEGES, INC.</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 20px; }
            .schedule-container { box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-white">
    <!-- Export Options Bar -->
    <div class="no-print bg-white shadow-sm border-b border-gray-200 p-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <h1 class="text-xl font-bold text-gray-800">Export Schedule</h1>
                <span class="text-gray-500">|</span>
                <span class="text-sm text-gray-600">{{ $scheduleGroup->department ?? 'General' }} - {{ $scheduleGroup->school_year ?? 'N/A' }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <button id="printBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    <span>Print</span>
                </button>
                <button id="xlsxBtn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Excel</span>
                </button>
                <button id="pdfBtn" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <span>PDF</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Schedule Content -->
    <div id="scheduleContent" class="max-w-7xl mx-auto p-6">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-white text-gray-800 p-6 border-b border-gray-200">
                <div class="text-center">
                    <h1 class="text-3xl font-bold mb-2">GINGOOG CITY COLLEGES, INC.</h1>
                    <p class="text-lg text-gray-600">Gingoog City, Misamis Oriental</p>
                    <div class="mt-4 text-center">
                        <h2 class="text-2xl font-semibold mb-1 text-gray-800">{{ $scheduleGroup->department ?? 'General' }}</h2>
                        <p class="text-lg text-gray-700">{{ $scheduleGroup->semester ?? 'N/A' }} Semester, S.Y {{ $scheduleGroup->school_year ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500 mt-1">AS OF JANUARY 2025 (REVISION: 3)</p>
                    </div>
                </div>
            </div>

            <!-- Schedule Tables -->
            <div class="p-6">
                @foreach($groupedSchedules as $yearLevelBlock => $entries)
                    <div class="mb-8">
                        <div class="bg-[#2e6731] text-white px-6 py-3 rounded-t-lg">
                            <h3 class="text-xl font-semibold">{{ $yearLevelBlock }}</h3>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse border border-gray-300" style="table-layout: fixed;">
                                <thead>
                                    <tr class="bg-[#2e6731] text-white">
                                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold" style="width: 15%;">Course Code</th>
                                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold" style="width: 35%;">Course Description</th>
                                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold" style="width: 8%;">Units</th>
                                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold" style="width: 20%;">Instructor</th>
                                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold" style="width: 10%;">Day</th>
                                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold" style="width: 12%;">Time</th>
                                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold" style="width: 10%;">Room</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($entries as $index => $entry)
                                        <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}">
                                            <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 font-medium">{{ $entry->subject_code }}</td>
                                            <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700">{{ $entry->subject_description }}</td>
                                            <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 text-center">{{ $entry->unit }}</td>
                                            <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700">{{ $entry->instructor }}</td>
                                            <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700 text-center">{{ $entry->day }}</td>
                                            <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700 text-center">
                                                @if($entry->start_time && $entry->end_time)
                                                    {{ \Carbon\Carbon::parse($entry->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($entry->end_time)->format('g:i A') }}
                                                @elseif($entry->start_time)
                                                    {{ \Carbon\Carbon::parse($entry->start_time)->format('g:i A') }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 text-center">{{ $entry->room->room_name ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        // Print functionality
        document.getElementById('printBtn').addEventListener('click', function() {
            window.print();
        });

        // Excel export functionality
        document.getElementById('xlsxBtn').addEventListener('click', function() {
            const workbook = XLSX.utils.book_new();
            
            @foreach($groupedSchedules as $yearLevelBlock => $entries)
                const data{{ $loop->index }} = [
                    ['Course Code', 'Course Description', 'Units', 'Instructor', 'Day', 'Time', 'Room'],
                    @foreach($entries as $entry)
                        ['{{ $entry->subject_code }}', '{{ $entry->subject_description }}', '{{ $entry->unit }}', '{{ $entry->instructor }}', '{{ $entry->day }}', 
                         @if($entry->start_time && $entry->end_time)
                             '{{ \Carbon\Carbon::parse($entry->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($entry->end_time)->format('g:i A') }}'
                         @elseif($entry->start_time)
                             '{{ \Carbon\Carbon::parse($entry->start_time)->format('g:i A') }}'
                         @else
                             'N/A'
                         @endif, 
                         '{{ $entry->room->room_name ?? 'N/A' }}'],
                    @endforeach
                ];
                
                const worksheet{{ $loop->index }} = XLSX.utils.aoa_to_sheet(data{{ $loop->index }});
                XLSX.utils.book_append_sheet(workbook, worksheet{{ $loop->index }}, '{{ $yearLevelBlock }}');
            @endforeach
            
            XLSX.writeFile(workbook, 'Schedule_{{ $scheduleGroup->department ?? 'General' }}_{{ $scheduleGroup->school_year ?? 'N/A' }}.xlsx');
        });

        // PDF export functionality
        document.getElementById('pdfBtn').addEventListener('click', function() {
            const element = document.getElementById('scheduleContent');
            const opt = {
                margin: 1,
                filename: 'Schedule_{{ $scheduleGroup->department ?? 'General' }}_{{ $scheduleGroup->school_year ?? 'N/A' }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
            };
            
            html2pdf().set(opt).from(element).save();
        });
    </script>
</body>
</html>
