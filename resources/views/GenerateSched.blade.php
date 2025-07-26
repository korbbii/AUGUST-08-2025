<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Schedule</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style>
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
        }
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        </style>
    </head>
<body class="min-h-screen bg-[#ddead1] flex items-center justify-center">
    <div class="fixed inset-0 bg-[#ddead1] bg-opacity-90 flex items-center justify-center z-10">
        <div class="glass rounded-2xl shadow-2xl max-w-xl w-full p-0">
            <!-- Top Info Row -->
            <div class="flex items-center justify-between px-8 pt-10 pb-6 w-full">
                <div class="flex flex-1 justify-between max-w-2xl mx-auto">
                    <div class="flex items-center space-x-4 cursor-pointer group" id="rooms-tab">
                        <!-- Users/door icon for Rooms -->
                        <svg class="w-7 h-7 text-[#75975e] group-hover:text-[#a3c585] transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 21V7.5a4.5 4.5 0 10-9 0V21M3 21h18"/></svg>
                        <div class="ml-2">
                            <div class="font-semibold text-[#75975e] group-hover:text-[#a3c585] transition">Rooms</div>
                            <div class="text-xs text-[#75975e] opacity-70">Manage rooms</div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 mx-8 cursor-pointer group" id="drafts-tab">
                        <!-- Document-text icon for Drafts -->
                        <svg class="w-7 h-7 text-[#75975e] group-hover:text-[#a3c585] transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25V6.75A2.25 2.25 0 0017.25 4.5H6.75A2.25 2.25 0 004.5 6.75v10.5A2.25 2.25 0 006.75 19.5h6.75"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 7.5h6m-6 3h6m-6 3h3"/></svg>
                        <div class="ml-2">
                            <div class="font-semibold text-[#75975e] group-hover:text-[#a3c585] transition">Drafts</div>
                            <div class="text-xs text-[#75975e] opacity-70">Save progress</div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 cursor-pointer group" id="history-tab">
                        <!-- Clock/history icon for History -->
                        <svg class="w-7 h-7 text-[#75975e] group-hover:text-[#a3c585] transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/><circle cx="12" cy="12" r="9" stroke="#a3c585" stroke-width="1.5"/></svg>
                        <div class="ml-2">
                            <div class="font-semibold text-[#75975e] group-hover:text-[#a3c585] transition">History</div>
                            <div class="text-xs text-[#75975e] opacity-70">View uploads</div>
                        </div>
                    </div>
                </div>
                <div class="w-16"></div> <!-- Placeholder for right-side space -->
            </div>
            <!-- Drop Area -->
            <div class="px-8 pb-4">
                <div id="drop-area" class="flex flex-col items-center justify-center border-4 border-dashed border-[#a3c585]/60 rounded-3xl bg-white/90 min-h-[320px] py-14 px-8 transition-all duration-200 hover:border-[#75975e] hover:bg-[#ddead1]/80 cursor-pointer shadow-xl animate-fadeIn">
                    <!-- Custom Document Upload Icon -->
                    <div class="flex items-center justify-center mb-4 relative animate-fadeIn">
                        <svg width="72" height="72" viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Document -->
                            <rect x="10" y="10" width="40" height="52" rx="6" fill="#a3c585"/>
                            <!-- Folded corner -->
                            <polygon points="50,10 62,22 50,22" fill="#ddead1"/>
                            <!-- Document lines -->
                            <rect x="18" y="22" width="24" height="3" rx="1.5" fill="white"/>
                            <rect x="18" y="30" width="24" height="3" rx="1.5" fill="white"/>
                            <rect x="18" y="38" width="18" height="3" rx="1.5" fill="white"/>
                            <!-- Upload circle -->
                            <circle cx="54" cy="54" r="15" fill="#75975e" stroke="#fff" stroke-width="3"/>
                            <!-- Upload arrow -->
                            <path d="M54 62V48M54 48l-5 5M54 48l5 5" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="text-[#75975e] font-extrabold text-2xl mb-3 animate-fadeIn">Upload Instructors Load</div>
                    <div class="text-[#444] font-bold text-xl mb-2 animate-fadeIn">Drag & drop to upload</div>
                    <div class="text-[#75975e] text-base animate-fadeIn">
                        or <button id="browse-btn" type="button" class="font-bold text-[#75975e] underline hover:text-[#a3c585] focus:outline-none focus:ring-2 focus:ring-[#a3c585] transition">browse</button>
                    </div>
                    <input id="fileElem" type="file" class="hidden" accept=".jpg,.jpeg,.png,.webp,.pdf,.docx,.xlsx" />
                </div>
                <div id="error-message" class="text-red-600 mt-4 hidden"></div>
                <div id="review-section" class="w-full flex flex-col items-center mt-6 hidden animate-fadeIn">
                    <div id="file-preview" class="w-full"></div>
                    <button id="review-btn" class="mt-8 w-full px-6 py-3 rounded-xl bg-gradient-to-r from-[#75975e] to-[#a3c585] text-white font-bold text-lg shadow-lg transition-all hover:scale-105 hover:from-[#a3c585] hover:to-[#75975e]">Review</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal for Review -->
    <div id="review-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-6xl w-full p-8 relative animate-fadeIn max-h-[80vh] flex flex-col">
            <button id="close-modal" class="absolute top-4 right-4 text-[#75975e] text-2xl font-bold opacity-60 hover:opacity-100 transition">&times;</button>
            <div class="flex-1 flex flex-col items-center justify-start w-full overflow-y-auto">
                <div id="modal-file-preview" class="w-full min-w-[1100px]"></div>
            </div>
            <!-- Fixed button group at the bottom -->
            <div class="sticky bottom-0 left-0 w-full bg-white pt-6 pb-2 flex justify-center gap-4 z-20 border-t border-[#a3c585]/40">
                <button id="generate-schedule-btn" class="px-6 py-3 rounded-lg bg-gradient-to-r from-[#75975e] to-[#a3c585] text-white font-bold shadow hover:from-[#a3c585] hover:to-[#75975e] transition">Generate Schedule</button>
                <button class="px-6 py-3 rounded-lg border-2 border-[#a3c585] text-[#75975e] font-bold bg-white hover:bg-[#ddead1] transition">Filter</button>
            </div>
        </div>
    </div>

    <!-- Simple modal for tab info -->
    <div id="tab-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-4 relative animate-fadeIn">
            <button id="close-tab-modal" class="absolute top-3 right-3 text-[#75975e] text-xl font-bold opacity-60 hover:opacity-100 transition">&times;</button>
            <div class="flex flex-col items-center">
                <div id="tab-modal-title" class="font-bold text-xl text-[#75975e] mb-3"></div>
                <div id="tab-modal-content" class="text-[#75975e] text-base text-center w-full overflow-x-auto px-2">
                    <!-- The table/list inside here will keep its width and can scroll horizontally if needed -->
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule View Modal -->
    <div id="schedule-view-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-6xl w-full p-4 relative animate-fadeIn max-h-[85vh] flex flex-col">
            <!-- Sticky Header and X Button -->
            <div class="sticky top-0 left-0 right-0 z-20 bg-white rounded-t-2xl pt-2 pb-2 px-2 flex flex-col items-center border-b border-gray-200" style="box-shadow: 0 2px 8px 0 rgba(0,0,0,0.02);">
                <button id="close-schedule-modal" class="absolute top-4 right-4 text-gray-400 text-2xl font-bold opacity-60 hover:opacity-100 transition">&times;</button>
                <div class="text-center">
                    <h1 class="text-xl font-bold text-gray-800 mb-1">GINGOOG CITY COLLEGES, INC.</h1>
                    <p class="text-gray-600 text-sm mb-1">Gingoog City, Misamis Oriental</p>
                    <div id="schedule-department" class="text-lg font-bold text-gray-800 mb-1"></div>
                    <div id="schedule-semester" class="text-base font-semibold text-gray-700 mb-1"></div>
                    <div class="text-right text-xs text-gray-600" id="schedule-date"></div>
                </div>
            </div>
            <!-- Scrollable Schedule Content -->
            <div id="schedule-content" class="space-y-4 overflow-y-auto flex-1 pt-2">
                <!-- Schedule tables will be dynamically generated here -->
            </div>
        </div>
    </div>

    <!-- Add Room Modal -->
    <div id="add-room-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 relative animate-fadeIn">
            <button id="close-add-room-modal" class="absolute top-4 right-4 text-gray-400 text-2xl font-bold opacity-60 hover:opacity-100 transition">&times;</button>
            
            <!-- Header -->
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-[#75975e] to-[#a3c585] rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Add New Room</h2>
                    <p class="text-gray-500 text-sm">Create a new room in your facility</p>
                </div>
            </div>

            <!-- Form -->
            <form id="add-room-form" class="space-y-4">
                <!-- Room Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Room Type</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="roomType" value="lab" class="sr-only" checked>
                            <div class="border-2 border-gray-200 rounded-lg p-3 text-center transition-all hover:border-blue-300 radio-selected:border-blue-500 radio-selected:bg-blue-50">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center mx-auto mb-2">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Lab Room</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="roomType" value="regular" class="sr-only">
                            <div class="border-2 border-gray-200 rounded-lg p-3 text-center transition-all hover:border-green-300 radio-selected:border-green-500 radio-selected:bg-green-50">
                                <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center mx-auto mb-2">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Regular Room</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Building Selection (for Regular Rooms) -->
                <div id="buildingSelection" class="hidden">
                    <label for="building" class="block text-sm font-medium text-gray-700 mb-2">Building</label>
                    <div class="relative">
                        <button type="button" id="buildingButton" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#a3c585] focus:border-[#a3c585] transition-colors bg-white text-left flex items-center justify-between">
                            <span id="buildingDisplay" class="text-gray-500">Select a building</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="buildingDropdown" class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-10 hidden">
                            <div class="py-1">
                                <button type="button" class="w-full px-3 py-2 text-left hover:bg-[#ddead1] hover:text-[#75975e] transition-all duration-200 rounded-lg mx-1 cursor-pointer" data-value="college">College Building</button>
                                <button type="button" class="w-full px-3 py-2 text-left hover:bg-[#ddead1] hover:text-[#75975e] transition-all duration-200 rounded-lg mx-1 cursor-pointer" data-value="annex">Annex Building</button>
                            </div>
                        </div>
                        <input type="hidden" id="building" name="building" value="">
                    </div>
                </div>

                <!-- Room Name -->
                <div id="roomNameSection" class="hidden">
                    <label for="roomName" class="block text-sm font-medium text-gray-700 mb-2">Room Name</label>
                    <div class="relative">
                        <div id="roomNamePrefix" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium hidden"></div>
                        <input type="text" id="roomName" name="roomName" placeholder="e.g., Computer Lab 102" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#a3c585] focus:border-[#a3c585] transition-colors">
                    </div>
                </div>

                <!-- Capacity -->
                <div>
                    <label for="capacity" class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                    <input type="number" id="capacity" name="capacity" placeholder="e.g., 30" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#a3c585] focus:border-[#a3c585] transition-colors">
                </div>

                <!-- Buttons -->
                <div class="flex space-x-3 pt-4">
                    <button type="button" id="cancel-add-room" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-gradient-to-r from-[#75975e] to-[#a3c585] text-white rounded-lg hover:from-[#a3c585] hover:to-[#75975e] transition-all font-medium">
                        Add Room
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Generated Schedule Modal -->
    <div id="generated-schedule-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-7xl w-full p-6 relative animate-fadeIn max-h-[90vh] flex flex-col">
            <button id="close-generated-schedule" class="absolute top-4 right-4 text-[#75975e] text-2xl font-bold opacity-60 hover:opacity-100 transition">&times;</button>
            
            <!-- Header with Edit Toggle -->
            <div class="flex items-center justify-between mb-4 pb-4 border-b border-[#a3c585]/30">
                <div class="text-center flex-1">
                    <h1 class="text-2xl font-bold text-gray-800 mb-1">GINGOOG CITY COLLEGES, INC.</h1>
                    <p class="text-gray-600 text-sm mb-1">Gingoog City, Misamis Oriental</p>
                    <div id="generated-department" class="text-lg font-bold text-gray-800 mb-1">COLLEGE OF EDUCATION</div>
                    <div id="generated-semester" class="text-base font-semibold text-gray-700 mb-1">Second SEM., S.Y 2024-2025</div>
                    <div class="text-right text-xs text-gray-600" id="generated-date">AS OF JANUARY 2025 (REVISION: 3)</div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="flex flex-col items-end space-y-2">
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-medium text-gray-700">Edit</span>
                            <label class="relative cursor-pointer">
                                <input type="checkbox" id="edit-mode-toggle" class="sr-only">
                                <div class="w-16 h-8 bg-gray-300 rounded-full border border-gray-400 transition-all duration-300 ease-in-out relative overflow-hidden">
                                    <span class="absolute left-2 top-1/2 transform -translate-y-1/2 text-xs font-semibold text-gray-600 transition-opacity duration-300">OFF</span>
                                    <span class="absolute right-2 top-1/2 transform -translate-y-1/2 text-xs font-semibold text-white opacity-0 transition-opacity duration-300">ON</span>
                                    <div class="absolute left-0.5 top-0.5 bg-white w-7 h-7 rounded-full shadow-lg border border-gray-200 transition-transform duration-300 ease-in-out transform"></div>
                                </div>
                            </label>
                        </div>
                        <button id="reset-changes-btn" class="px-3 py-1 text-xs font-medium bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors hidden">
                            Reset Changes
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Schedule Content -->
            <div id="generated-schedule-content" class="flex-1 overflow-y-auto">
                <!-- Schedule tables will be dynamically generated here -->
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-center gap-4 pt-4 border-t border-[#a3c585]/30">
                <button id="export-schedule-btn" class="px-6 py-3 rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold shadow hover:from-blue-700 hover:to-blue-800 transition">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export
                </button>
                <button id="save-draft-btn" class="px-6 py-3 rounded-lg bg-gradient-to-r from-[#75975e] to-[#a3c585] text-white font-bold shadow hover:from-[#a3c585] hover:to-[#75975e] transition">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Save Draft
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="delete-confirmation-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 relative animate-fadeIn">
            <!-- Header -->
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Delete Draft</h2>
                    <p class="text-gray-500 text-sm">Confirm deletion</p>
                </div>
            </div>

            <!-- Content -->
            <div class="mb-6">
                <p class="text-gray-700 mb-2">Are you sure you want to delete this draft?</p>
                <p class="text-sm text-gray-500">This action cannot be undone.</p>
            </div>

            <!-- Buttons -->
            <div class="flex space-x-3">
                <button id="cancel-delete" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                    Cancel
                </button>
                <button id="confirm-delete" class="flex-1 px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:from-red-600 hover:to-red-700 transition-all font-medium">
                    Delete
                </button>
            </div>
        </div>
    </div>

    <!-- SheetJS CDN for Excel preview -->
    <script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
    <script>
        // File upload logic
        let lastUploadedFile = null;
        const dropArea = document.getElementById('drop-area');
        const fileElem = document.getElementById('fileElem');
        const browseBtn = document.getElementById('browse-btn');
        const errorMessage = document.getElementById('error-message');
        const reviewSection = document.getElementById('review-section');
        const filePreview = document.getElementById('file-preview');
        const reviewBtn = document.getElementById('review-btn');
        // Modal element variables
        const reviewModal = document.getElementById('review-modal');
        const closeModal = document.getElementById('close-modal');
        const modalFilePreview = document.getElementById('modal-file-preview');
        const modalFileName = document.getElementById('modal-file-name');
        const modalFileType = document.getElementById('modal-file-type');
        const modalFileSize = document.getElementById('modal-file-size');
        
        // Schedule view modal elements
        const scheduleViewModal = document.getElementById('schedule-view-modal');
        const closeScheduleModal = document.getElementById('close-schedule-modal');
        const scheduleDepartment = document.getElementById('schedule-department');
        const scheduleSemester = document.getElementById('schedule-semester');
        const scheduleDate = document.getElementById('schedule-date');
        const scheduleContent = document.getElementById('schedule-content');
        
        // Generated schedule modal elements
        const generatedScheduleModal = document.getElementById('generated-schedule-modal');
        const closeGeneratedSchedule = document.getElementById('close-generated-schedule');
        const generatedDepartment = document.getElementById('generated-department');
        const generatedSemester = document.getElementById('generated-semester');
        const generatedDate = document.getElementById('generated-date');
        const generatedScheduleContent = document.getElementById('generated-schedule-content');
        const generateScheduleBtn = document.getElementById('generate-schedule-btn');
        const exportScheduleBtn = document.getElementById('export-schedule-btn');
        const saveDraftBtn = document.getElementById('save-draft-btn');
        const editModeToggle = document.getElementById('edit-mode-toggle');
        const editStatus = document.getElementById('edit-status');
        const resetChangesBtn = document.getElementById('reset-changes-btn');
        
        // Global variables for schedule generation
        let currentOrganizedData = null;
        let isEditMode = false;
        let originalScheduleData = null;
        let currentScheduleData = null;
        const allowedTypes = [
            'image/jpeg', 'image/png', 'image/webp',
            'application/pdf',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
            'text/plain', 'text/csv', 'application/csv', 'text/comma-separated-values'
        ];
        const maxFiles = 1;

        function showError(msg) {
            errorMessage.textContent = msg;
            errorMessage.classList.remove('hidden');
            setTimeout(() => errorMessage.classList.add('hidden'), 3000);
        }

        function resetDropArea() {
            reviewSection.classList.add('hidden');
            dropArea.classList.remove('hidden');
            filePreview.innerHTML = '';
        }

        function getFileIcon(file) {
            if (file.type.includes('pdf')) {
                return `<svg class='w-12 h-12 text-red-400' fill='none' viewBox='0 0 24 24' stroke='currentColor'><rect width='100%' height='100%' rx='8' fill='#fee2e2'/><text x='50%' y='60%' text-anchor='middle' fill='#b91c1c' font-size='1.2em' font-family='Arial' dy='.3em'>PDF</text></svg>`;
            } else if (file.type.includes('word')) {
                return `<svg class='w-12 h-12 text-blue-400' fill='none' viewBox='0 0 24 24' stroke='currentColor'><rect width='100%' height='100%' rx='8' fill='#dbeafe'/><text x='50%' y='60%' text-anchor='middle' fill='#1d4ed8' font-size='1.2em' font-family='Arial' dy='.3em'>DOCX</text></svg>`;
            } else if (file.type.includes('sheet')) {
                return `<svg class='w-12 h-12 text-green-400' fill='none' viewBox='0 0 24 24' stroke='currentColor'><rect width='100%' height='100%' rx='8' fill='#dcfce7'/><text x='50%' y='60%' text-anchor='middle' fill='#166534' font-size='1.2em' font-family='Arial' dy='.3em'>XLSX</text></svg>`;
            }
            return '';
        }

        function formatBytes(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function showPreview(file) {
            filePreview.innerHTML = '';
            let preview;
            if (file.type.startsWith('image/')) {
                preview = document.createElement('div');
                preview.className = 'flex flex-col items-center w-full';
                const img = document.createElement('img');
                img.className = 'w-40 h-40 object-cover rounded-2xl shadow mb-4 border-4 border-[#a3c585]';
                const reader = new FileReader();
                reader.onload = (e) => { img.src = e.target.result; };
                reader.readAsDataURL(file);
                preview.appendChild(img);
            } else {
                preview = document.createElement('div');
                preview.className = 'flex items-center w-full bg-[#eaf6e3] rounded-2xl p-4 shadow mb-2';
                preview.innerHTML = getFileIcon(file);
            }
            // Info and remove
            const info = document.createElement('div');
            info.className = 'flex-1 ml-4 min-w-0';
            info.innerHTML = `<div class='font-semibold text-[#75975e] truncate' title='${file.name}'>${file.name}</div><div class='text-sm text-[#75975e]'>${file.type} &middot; ${formatBytes(file.size)}</div>`;
            preview.appendChild(info);
            // Remove button
            const removeBtn = document.createElement('button');
            removeBtn.className = 'ml-4 p-2 rounded-full bg-[#ddead1] hover:bg-[#a3c585] transition text-[#75975e] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#a3c585]';
            removeBtn.innerHTML = `<svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M6 18L18 6M6 6l12 12'/></svg>`;
            removeBtn.title = 'Remove';
            removeBtn.onclick = () => {
                resetDropArea();
                fileElem.value = '';
            };
            preview.appendChild(removeBtn);
            filePreview.appendChild(preview);
        }

        function handleFiles(files) {
            if (files.length > maxFiles) {
                showError(`You can upload only 1 file at a time.`);
                return;
            }
            const file = files[0];
            if (!allowedTypes.includes(file.type)) {
                showError(`Unsupported file type: ${file.name}`);
                return;
            }
            dropArea.classList.add('hidden');
            reviewSection.classList.remove('hidden');
            showPreview(file);
            lastUploadedFile = file;
        }

        dropArea.addEventListener('click', (e) => {
            if (e.target !== browseBtn) fileElem.click();
        });
        browseBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            fileElem.click();
        });
        dropArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropArea.classList.add('border-[#75975e]', 'bg-[#ddead1]');
        });
        dropArea.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropArea.classList.remove('border-[#75975e]', 'bg-[#ddead1]');
        });
        dropArea.addEventListener('drop', (e) => {
            e.preventDefault();
            dropArea.classList.remove('border-[#75975e]', 'bg-[#ddead1]');
            handleFiles(e.dataTransfer.files);
        });
        fileElem.addEventListener('change', (e) => {
            handleFiles(e.target.files);
        });
        reviewBtn.addEventListener('click', () => {
            if (lastUploadedFile) {
                // Show loader on button
                reviewBtn.disabled = true;
                const originalText = reviewBtn.textContent;
                reviewBtn.innerHTML = `<svg class='inline mr-2 w-5 h-5 animate-spin text-white' fill='none' viewBox='0 0 24 24'><circle class='opacity-25' cx='12' cy='12' r='10' stroke='currentColor' stroke-width='4'></circle><path class='opacity-75' fill='currentColor' d='M4 12a8 8 0 018-8v8z'></path></svg>Reading file...`;
                setTimeout(() => showModal(lastUploadedFile, () => {
                    reviewBtn.disabled = false;
                    reviewBtn.textContent = originalText;
                }), 100); // slight delay for UI update
            }
        });
        closeModal.addEventListener('click', () => {
            reviewModal.classList.add('hidden');
        });
        
        // Close review modal when clicking outside
        reviewModal.addEventListener('click', (e) => {
            if (e.target === reviewModal) {
                reviewModal.classList.add('hidden');
            }
        });
        
        // Schedule view modal event listeners
        closeScheduleModal.addEventListener('click', () => {
            scheduleViewModal.classList.add('hidden');
            tabModal.classList.remove('hidden'); // Show history modal again
        });
        // Close schedule modal when clicking outside
        scheduleViewModal.addEventListener('click', (e) => {
            if (e.target === scheduleViewModal) {
                scheduleViewModal.classList.add('hidden');
                tabModal.classList.remove('hidden'); // Show history modal again
            }
        });
        // Save the last uploaded file for modal
        function showModal(file, onDone) {
            modalFilePreview.innerHTML = '';
            
            // Excel preview using SheetJS
            if (file.name.endsWith('.xlsx') || file.type === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, {type: 'array'});
                    const sheetName = workbook.SheetNames[0];
                    const sheet = workbook.Sheets[sheetName];
                    const json = XLSX.utils.sheet_to_json(sheet, {header:1});
                    
                    // Process and organize the data
                    const organizedData = processExcelData(json);
                    displayOrganizedPreview(organizedData);
                    if (onDone) onDone();
                };
                reader.readAsArrayBuffer(file);
            } else if (file.type.startsWith('text/') || file.name.endsWith('.csv')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    let content = e.target.result;
                    if (file.name.endsWith('.csv') || file.type.includes('csv')) {
                        const rows = content.split(/\r?\n/);
                        const organizedData = processCSVData(rows);
                        displayOrganizedPreview(organizedData);
                    } else {
                        // Plain text preview
                        content = content.length > 2000 ? content.slice(0, 2000) + '\n... (truncated)' : content;
                        modalFilePreview.innerHTML = `<pre class="bg-[#f6fbf2] rounded-xl p-4 text-[#75975e] max-h-[70vh] overflow-auto text-base whitespace-pre-line">${content.replace(/</g, '&lt;')}</pre>`;
                    }
                    if (onDone) onDone();
                };
                reader.readAsText(file);
            } else if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.className = 'w-60 h-60 object-cover rounded-xl shadow mb-2 border-4 border-[#a3c585]';
                const reader = new FileReader();
                reader.onload = (e) => { img.src = e.target.result; };
                reader.readAsDataURL(file);
                modalFilePreview.appendChild(img);
                if (onDone) onDone();
            } else {
                modalFilePreview.innerHTML = `<svg width='72' height='72' viewBox='0 0 72 72' fill='none' xmlns='http://www.w3.org/2000/svg'><rect x='10' y='10' width='40' height='52' rx='6' fill='#a3c585'/><polygon points='50,10 62,22 50,22' fill='#ddead1'/><rect x='18' y='22' width='24' height='3' rx='1.5' fill='white'/><rect x='18' y='30' width='24' height='3' rx='1.5' fill='white'/><rect x='18' y='38' width='18' height='3' rx='1.5' fill='white'/><circle cx='54' cy='54' r='15' fill='#75975e' stroke='#fff' stroke-width='3'/><path d='M54 62V48M54 48l-5 5M54 48l5 5' stroke='white' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'/></svg><div class='text-[#75975e] mt-4'>Preview not available for this file type.</div>`;
                if (onDone) onDone();
            }
            reviewModal.classList.remove('hidden');
        }

        // Process Excel data to extract organized information
        function processExcelData(json) {
            // Find the header row (usually after title rows)
            let headerRowIdx = 0;
            for (let i = 0; i < json.length; i++) {
                const row = json[i];
                if (row && row.some(cell => cell && String(cell).trim() !== '')) {
                    // Check if this row contains typical header keywords
                    const rowText = row.map(cell => String(cell || '').toLowerCase()).join(' ');
                    if (rowText.includes('name') || rowText.includes('course') || rowText.includes('subject') || rowText.includes('unit') || rowText.includes('dept')) {
                        headerRowIdx = i;
                        break;
                    }
                }
            }

            // Extract data rows
            const dataRows = [];
            for (let i = headerRowIdx + 1; i < json.length; i++) {
                const row = json[i];
                if (row && row.some(cell => cell && String(cell).trim() !== '')) {
                    dataRows.push(row);
                }
            }

            return processDataRows(dataRows);
        }

        // Process CSV data
        function processCSVData(rows) {
            // Find header row
            let headerRowIdx = 0;
            for (let i = 0; i < rows.length; i++) {
                if (rows[i].trim() !== '') {
                    const rowText = rows[i].toLowerCase();
                    if (rowText.includes('name') || rowText.includes('course') || rowText.includes('subject') || rowText.includes('unit') || rowText.includes('dept')) {
                        headerRowIdx = i;
                        break;
                    }
                }
            }

            // Extract data rows
            const dataRows = [];
            for (let i = headerRowIdx + 1; i < rows.length; i++) {
                if (rows[i].trim() !== '') {
                    const cols = rows[i].split(',');
                    dataRows.push(cols);
                }
            }

            return processDataRows(dataRows);
        }

        // Process data rows to extract organized information
        function processDataRows(dataRows) {
            const instructors = new Set();
            const subjects = new Set();
            const departments = new Set();
            const fullTimeCount = { count: 0, instructors: [] };
            const partTimeCount = { count: 0, instructors: [] };
            const organizedRows = [];

            dataRows.forEach(row => {
                if (row.length >= 5) {
                    const name = String(row[0] || '').trim();
                    const courseCode = String(row[1] || '').trim();
                    const subject = String(row[2] || '').trim();
                    const unit = String(row[3] || '').trim();
                    const dept = String(row[4] || '').trim();

                    // Skip empty rows or rows that are just "FULL-TIME"
                    if (name && name !== 'FULL-TIME' && name !== 'PART-TIME' && courseCode && subject) {
                        instructors.add(name);
                        subjects.add(subject);
                        if (dept) departments.add(dept);

                        // Determine if full-time or part-time (you might need to adjust this logic)
                        const isFullTime = name.includes('FULL-TIME') || dept.includes('FULL-TIME');
                        if (isFullTime) {
                            fullTimeCount.count++;
                            if (!fullTimeCount.instructors.includes(name)) {
                                fullTimeCount.instructors.push(name);
                            }
                        } else {
                            partTimeCount.count++;
                            if (!partTimeCount.instructors.includes(name)) {
                                partTimeCount.instructors.push(name);
                            }
                        }

                        organizedRows.push({
                            name: name,
                            courseCode: courseCode,
                            subject: subject,
                            unit: unit,
                            dept: dept
                        });
                    }
                }
            });

            return {
                instructors: Array.from(instructors),
                subjects: Array.from(subjects),
                departments: Array.from(departments),
                fullTime: fullTimeCount,
                partTime: partTimeCount,
                rows: organizedRows
            };
        }

        // Display organized preview with clean table
        function displayOrganizedPreview(data) {
            // Store the data for schedule generation
            currentOrganizedData = data;
            
            const tableHtml = `
                <div class="bg-white rounded-xl border border-[#a3c585]/30 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-[#f6fbf2]">
                                <tr>
                                    <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Instructor Name</th>
                                    <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Course Code</th>
                                    <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Subject</th>
                                    <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Units</th>
                                    <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Department</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.rows.map((row, index) => `
                                    <tr class="${index % 2 === 0 ? 'bg-white' : 'bg-[#f9fcf7]'} hover:bg-[#eaf6e3] transition-colors">
                                        <td class="px-4 py-3 border-b border-[#a3c585]/20 font-medium text-gray-800">${row.name}</td>
                                        <td class="px-4 py-3 border-b border-[#a3c585]/20 text-gray-700">${row.courseCode}</td>
                                        <td class="px-4 py-3 border-b border-[#a3c585]/20 text-gray-700">${row.subject}</td>
                                        <td class="px-4 py-3 border-b border-[#a3c585]/20 text-gray-700">${row.unit}</td>
                                        <td class="px-4 py-3 border-b border-[#a3c585]/20 text-gray-700">${row.dept}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;

            modalFilePreview.innerHTML = tableHtml;
        }
        
        // Schedule Generation Functions
        function generateSchedule() {
            if (!currentOrganizedData || !currentOrganizedData.rows.length) {
                alert('No data available to generate schedule');
                return;
            }
            
            // Show loading state
            generateScheduleBtn.disabled = true;
            generateScheduleBtn.innerHTML = `<svg class='inline mr-2 w-5 h-5 animate-spin text-white' fill='none' viewBox='0 0 24 24'><circle class='opacity-25' cx='12' cy='12' r='10' stroke='currentColor' stroke-width='4'></circle><path class='opacity-75' fill='currentColor' d='M4 12a8 8 0 018-8v8z'></path></svg>Generating...`;
            
            setTimeout(() => {
                const generatedSchedule = createScheduleFromData(currentOrganizedData);
                displayGeneratedSchedule(generatedSchedule);
                
                // Reset button
                generateScheduleBtn.disabled = false;
                generateScheduleBtn.textContent = 'Generate Schedule';
                
                // Close preview modal and show generated schedule
                reviewModal.classList.add('hidden');
                generatedScheduleModal.classList.remove('hidden');
            }, 1000);
        }
        
        function createScheduleFromData(data) {
            // Shuffle the data for demo purposes
            const shuffledData = [...data.rows].sort(() => Math.random() - 0.5);
            
            // Group by departments
            const departmentGroups = {};
            shuffledData.forEach(row => {
                const dept = row.dept || 'General';
                if (!departmentGroups[dept]) {
                    departmentGroups[dept] = [];
                }
                departmentGroups[dept].push(row);
            });
            
            // Create schedule sections
            const sections = [];
            Object.keys(departmentGroups).forEach((dept, index) => {
                const subjects = departmentGroups[dept];
                const sectionSubjects = [];
                
                subjects.forEach(subject => {
                    const units = parseInt(subject.unit) || 3;
                    const hours = calculateHoursFromUnits(units);
                    
                    // Generate random schedule times
                    const schedule = generateRandomSchedule(hours);
                    
                    sectionSubjects.push({
                        code: subject.courseCode,
                        description: subject.subject,
                        units: subject.unit,
                        instructor: subject.name,
                        day: schedule.day,
                        time: schedule.time,
                        room: generateRandomRoom()
                    });
                });
                
                sections.push({
                    title: `${dept}`,
                    subjects: sectionSubjects
                });
            });
            
            return {
                department: 'COLLEGE OF EDUCATION',
                semester: 'Second SEM., S.Y 2024-2025',
                date: 'AS OF JANUARY 2025 (REVISION: 3)',
                sections: sections
            };
        }
        
        function calculateHoursFromUnits(units) {
            // Convert units to hours (1 unit = 1 hour typically)
            // For demo: 5 units = 5 hours, can be split into 2 classes of 2.5 hours each
            return units;
        }
        
        function generateRandomSchedule(hours) {
            const days = ['MTH', 'TFri', 'SAT'];
            const timeSlots = [
                '7:30-9:00 AM', '9:00-10:30 AM', '10:30-12:00 NN',
                '1:00-2:30 PM', '2:30-4:00 PM', '4:00-5:30 PM'
            ];
            
            const day = days[Math.floor(Math.random() * days.length)];
            const timeSlot = timeSlots[Math.floor(Math.random() * timeSlots.length)];
            
            // If hours > 3, split into multiple time slots
            if (hours > 3) {
                const splitHours = hours / 2;
                const time1 = timeSlots[Math.floor(Math.random() * timeSlots.length)];
                const time2 = timeSlots[Math.floor(Math.random() * timeSlots.length)];
                return {
                    day: day,
                    time: `${time1}, ${time2}`
                };
            }
            
            return {
                day: day,
                time: timeSlot
            };
        }
        
        function generateRandomRoom() {
            const rooms = ['COL301', 'COL302', 'COL303', 'LAB15', 'LAB16', 'LAB17', 'LAB20'];
            return rooms[Math.floor(Math.random() * rooms.length)];
        }
        
        function displayGeneratedSchedule(schedule) {
            // Store original data for reset functionality
            originalScheduleData = JSON.parse(JSON.stringify(schedule));
            currentScheduleData = JSON.parse(JSON.stringify(schedule));
            
            // Update header information
            generatedDepartment.textContent = schedule.department;
            generatedSemester.textContent = schedule.semester;
            generatedDate.textContent = schedule.date;
            
            // Generate schedule tables
            generatedScheduleContent.innerHTML = '';
            schedule.sections.forEach((section, sectionIndex) => {
                const sectionDiv = document.createElement('div');
                sectionDiv.className = 'mb-6';
                
                // Section title
                const titleDiv = document.createElement('div');
                titleDiv.className = 'bg-green-800 text-white font-bold text-center py-2 px-4 rounded-t-lg text-sm';
                titleDiv.textContent = section.title;
                sectionDiv.appendChild(titleDiv);
                
                // Table
                const table = document.createElement('table');
                table.className = 'w-full border-collapse border border-gray-300';
                table.style.tableLayout = 'fixed';
                
                // Table header
                const thead = document.createElement('thead');
                thead.innerHTML = `
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold text-gray-700" style="width: 15%;">Course Code</th>
                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold text-gray-700" style="width: 35%;">Course Description</th>
                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold text-gray-700" style="width: 8%;">Units</th>
                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold text-gray-700" style="width: 20%;">Instructor</th>
                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold text-gray-700" style="width: 10%;">Day</th>
                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold text-gray-700" style="width: 12%;">Time</th>
                        <th class="border border-gray-300 px-3 py-2 text-xs font-bold text-gray-700" style="width: 10%;">Room</th>
                    </tr>
                `;
                table.appendChild(thead);
                
                // Table body
                const tbody = document.createElement('tbody');
                section.subjects.forEach((subject, index) => {
                    const row = document.createElement('tr');
                    row.className = index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
                    row.innerHTML = `
                        <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 font-medium">
                            <span class="editable-field" data-section="${sectionIndex}" data-index="${index}" data-field="code">${subject.code}</span>
                        </td>
                        <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700">
                            <span class="editable-field" data-section="${sectionIndex}" data-index="${index}" data-field="description">${subject.description}</span>
                        </td>
                        <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 text-center">
                            <span class="editable-field" data-section="${sectionIndex}" data-index="${index}" data-field="units">${subject.units}</span>
                        </td>
                        <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700">
                            <span class="editable-field" data-section="${sectionIndex}" data-index="${index}" data-field="instructor">${subject.instructor}</span>
                        </td>
                        <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 text-center">
                            <span class="editable-field" data-section="${sectionIndex}" data-index="${index}" data-field="day">${subject.day}</span>
                        </td>
                        <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700 text-center">
                            <span class="editable-field" data-section="${sectionIndex}" data-index="${index}" data-field="time">${subject.time}</span>
                        </td>
                        <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 text-center">
                            <span class="editable-field" data-section="${sectionIndex}" data-index="${index}" data-field="room">${subject.room}</span>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
                table.appendChild(tbody);
                
                sectionDiv.appendChild(table);
                generatedScheduleContent.appendChild(sectionDiv);
            });
        }
        
        // Event Listeners for Generated Schedule Modal
        generateScheduleBtn.addEventListener('click', generateSchedule);
        
        closeGeneratedSchedule.addEventListener('click', () => {
            generatedScheduleModal.classList.add('hidden');
        });
        
        generatedScheduleModal.addEventListener('click', (e) => {
            if (e.target === generatedScheduleModal) {
                generatedScheduleModal.classList.add('hidden');
            }
        });
        
        exportScheduleBtn.addEventListener('click', () => {
            // Demo export functionality
            alert('Export functionality would save the schedule as PDF/Excel in a real application');
        });
        
        saveDraftBtn.addEventListener('click', () => {
            // Demo save draft functionality
            alert('Draft saved successfully! (Demo mode)');
        });
        
        editModeToggle.addEventListener('change', (e) => {
            isEditMode = e.target.checked;
            const toggleTrack = e.target.nextElementSibling;
            const toggleSlider = toggleTrack.querySelector('div:last-child');
            const offLabel = toggleTrack.querySelector('span:first-of-type');
            const onLabel = toggleTrack.querySelector('span:last-of-type');
            
            if (isEditMode) {
                toggleTrack.classList.remove('bg-gray-300');
                toggleTrack.classList.add('bg-[#a3c585]');
                toggleSlider.style.transform = 'translateX(2rem)';
                offLabel.style.opacity = '0';
                onLabel.style.opacity = '1';
                resetChangesBtn.classList.remove('hidden');
                enableEditMode();
            } else {
                toggleTrack.classList.remove('bg-[#a3c585]');
                toggleTrack.classList.add('bg-gray-300');
                toggleSlider.style.transform = 'translateX(0)';
                offLabel.style.opacity = '1';
                onLabel.style.opacity = '0';
                resetChangesBtn.classList.add('hidden');
                disableEditMode();
            }
        });
        
        resetChangesBtn.addEventListener('click', () => {
            if (confirm('Are you sure you want to reset all changes? This cannot be undone.')) {
                resetToOriginal();
            }
        });
        
        function enableEditMode() {
            const editableFields = document.querySelectorAll('.editable-field');
            editableFields.forEach(field => {
                field.style.cursor = 'pointer';
                field.style.backgroundColor = '#f0f9ff';
                field.style.padding = '2px 4px';
                field.style.borderRadius = '4px';
                field.style.border = '1px solid #3b82f6';
                field.contentEditable = true;
                
                field.addEventListener('click', handleFieldClick);
                field.addEventListener('blur', handleFieldBlur);
                field.addEventListener('keydown', handleFieldKeydown);
            });
        }
        
        function disableEditMode() {
            const editableFields = document.querySelectorAll('.editable-field');
            editableFields.forEach(field => {
                field.style.cursor = 'default';
                field.style.backgroundColor = '';
                field.style.padding = '';
                field.style.borderRadius = '';
                field.style.border = '';
                field.contentEditable = false;
                
                field.removeEventListener('click', handleFieldClick);
                field.removeEventListener('blur', handleFieldBlur);
                field.removeEventListener('keydown', handleFieldKeydown);
            });
        }
        
        function handleFieldClick(e) {
            if (!isEditMode) return;
            e.target.focus();
        }
        
        function handleFieldBlur(e) {
            if (!isEditMode) return;
            
            const field = e.target;
            const sectionIndex = parseInt(field.dataset.section);
            const subjectIndex = parseInt(field.dataset.index);
            const fieldName = field.dataset.field;
            const newValue = field.textContent.trim();
            
            // Update the current data
            if (currentScheduleData && currentScheduleData.sections[sectionIndex] && 
                currentScheduleData.sections[sectionIndex].subjects[subjectIndex]) {
                currentScheduleData.sections[sectionIndex].subjects[subjectIndex][fieldName] = newValue;
            }
        }
        
        function handleFieldKeydown(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.target.blur();
            }
        }
        
        function resetToOriginal() {
            if (originalScheduleData) {
                currentScheduleData = JSON.parse(JSON.stringify(originalScheduleData));
                displayGeneratedSchedule(currentScheduleData);
                
                // Re-enable edit mode if it was active
                if (isEditMode) {
                    enableEditMode();
                }
                
                alert('All changes have been reset to original values.');
            }
        }
        
        // Tab modal logic
        const tabModal = document.getElementById('tab-modal');
        const closeTabModal = document.getElementById('close-tab-modal');
        const tabModalTitle = document.getElementById('tab-modal-title');
        const tabModalContent = document.getElementById('tab-modal-content');
        document.getElementById('rooms-tab').onclick = function() {
            tabModalTitle.textContent = 'Rooms';
            tabModalContent.innerHTML = `
                <div class="w-full">
                    <!-- Header with Search, Filter, and Add -->
                    <div class="mb-3 pb-2 border-b border-gray-200">
                        <!-- Title Row -->
                        <div class="flex items-center space-x-2 mb-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-[#75975e] to-[#a3c585] rounded-md flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-bold text-gray-800">Room Management</h2>
                            </div>
                        </div>
                        
                        <!-- Search, Filter, Add Row -->
                        <div class="flex items-center space-x-2">
                            <!-- Search -->
                            <div class="flex-1 relative">
                                <input type="text" id="room-search" placeholder="Search by room name..." class="w-full px-3 py-1.5 text-xs border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#a3c585] focus:border-transparent">
                                <svg class="absolute right-2 top-1/2 transform -translate-y-1/2 w-3 h-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            
                            <!-- Filter Button -->
                            <button type="button" onclick="toggleFilterPanel()" class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium hover:bg-gray-200 transition-colors border border-gray-300 relative">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"/>
                                </svg>
                                Filter
                                <span id="filter-count" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold hidden">0</span>
                            </button>
                            
                            <!-- Add Room Button -->
                            <button type="button" onclick="openAddRoomModal()" class="px-3 py-1.5 bg-gradient-to-r from-[#75975e] to-[#a3c585] text-white rounded-lg text-xs font-medium hover:from-[#a3c585] hover:to-[#75975e] transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Add
                            </button>
                        </div>
                        
                        <!-- Filter Panel (Hidden by default) -->
                        <div id="filter-panel" class="hidden mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="grid grid-cols-3 gap-3">
                                <!-- Room Type Filter -->
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Room Type</label>
                                    <select id="room-type-filter" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-[#a3c585]">
                                        <option value="">All Types</option>
                                        <option value="lab">Lab</option>
                                        <option value="regular">Regular</option>
                                    </select>
                                </div>
                                
                                <!-- Building Filter -->
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Building</label>
                                    <select id="building-filter" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-[#a3c585]">
                                        <option value="">All Buildings</option>
                                        <option value="college">College</option>
                                        <option value="annex">Annex</option>
                                    </select>
                                </div>
                                
                                <!-- Capacity Filter -->
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Capacity</label>
                                    <select id="capacity-filter" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-[#a3c585]">
                                        <option value="">All Capacities</option>
                                        <option value="0-20">0-20</option>
                                        <option value="21-50">21-50</option>
                                        <option value="51-100">51-100</option>
                                        <option value="100+">100+</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Filter Actions -->
                            <div class="flex items-center justify-end space-x-2 mt-3 pt-2 border-t border-gray-200">
                                <button type="button" onclick="clearFilters()" class="px-2 py-1 text-xs text-gray-600 hover:text-gray-800 transition-colors">
                                    Clear
                                </button>
                                <button type="button" onclick="applyFilters()" class="px-3 py-1 text-xs bg-[#a3c585] text-white rounded hover:bg-[#75975e] transition-colors">
                                    Apply
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Room Table -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-3 py-2 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-5 h-5 bg-gradient-to-br from-[#75975e] to-[#a3c585] rounded-md flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-gray-800">All Rooms</h3>
                                    </div>
                                </div>
                                <span class="bg-[#a3c585] text-white text-xs font-medium px-2 py-0.5 rounded-full">10</span>
                            </div>
                        </div>
                        <div class="p-2">
                            <div id="rooms-container" class="grid grid-cols-2 gap-2 relative">
                                <!-- Vertical divider between columns -->
                                <div class="absolute left-1/2 top-0 bottom-0 w-px bg-gray-300 transform -translate-x-1/2"></div>
                                <!-- Lab Rooms -->
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                                            <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800 text-xs">Computer Lab 101</h4>
                                            <p class="text-gray-500 text-xs">LAB-001</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800">30</span>
                                        <p class="text-gray-500 text-xs">cap</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                                            <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800 text-xs">Science Lab 201</h4>
                                            <p class="text-gray-500 text-xs">LAB-002</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800">25</span>
                                        <p class="text-gray-500 text-xs">cap</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                                            <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800 text-xs">Engineering Lab 301</h4>
                                            <p class="text-gray-500 text-xs">LAB-003</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800">20</span>
                                        <p class="text-gray-500 text-xs">cap</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                                            <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800 text-xs">Chemistry Lab 401</h4>
                                            <p class="text-gray-500 text-xs">LAB-004</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800">15</span>
                                        <p class="text-gray-500 text-xs">cap</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                                            <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800 text-xs">Physics Lab 501</h4>
                                            <p class="text-gray-500 text-xs">LAB-005</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800">18</span>
                                        <p class="text-gray-500 text-xs">cap</p>
                                    </div>
                                </div>

                                <!-- Regular Rooms -->
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                                            <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800 text-xs">Lecture Hall A</h4>
                                            <p class="text-gray-500 text-xs">REG-001</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800">100</span>
                                        <p class="text-gray-500 text-xs">cap</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                                            <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800 text-xs">Conference Room 1</h4>
                                            <p class="text-gray-500 text-xs">REG-002</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800">50</span>
                                        <p class="text-gray-500 text-xs">cap</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                                            <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800 text-xs">Seminar Room 101</h4>
                                            <p class="text-gray-500 text-xs">REG-003</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800">40</span>
                                        <p class="text-gray-500 text-xs">cap</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                                            <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800 text-xs">Classroom 201</h4>
                                            <p class="text-gray-500 text-xs">REG-004</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800">35</span>
                                        <p class="text-gray-500 text-xs">cap</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                                            <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-800 text-xs">Study Room 301</h4>
                                            <p class="text-gray-500 text-xs">REG-005</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-gray-800">12</span>
                                        <p class="text-gray-500 text-xs">cap</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="bg-gray-50 px-3 py-2 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="text-xs text-gray-600">
                                    Showing <span id="showing-start">1</span> to <span id="showing-end">10</span> of <span id="total-rooms">10</span> rooms
                                </div>
                                <div class="flex items-center space-x-1">
                                    <button id="prev-page" class="px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                        Previous
                                    </button>
                                    <div class="flex items-center space-x-1">
                                        <button class="page-btn px-2 py-1 text-xs bg-[#a3c585] text-white rounded border border-[#a3c585] hover:bg-[#75975e] transition-colors" data-page="1">1</button>
                                        <button class="page-btn px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 transition-colors" data-page="2">2</button>
                                    </div>
                                    <button id="next-page" class="px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                        Next
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            tabModal.classList.remove('hidden');
            
            // Initialize pagination after content is loaded
            setTimeout(() => {
                initializePagination();
            }, 100);
        };
        document.getElementById('drafts-tab').onclick = function() {
            tabModalTitle.textContent = 'Drafts';
            tabModalContent.innerHTML = `
                <div class="w-full">
                    <!-- Header with Search and Filter -->
                    <div class="mb-3 pb-2 border-b border-gray-200">
                        <!-- Title Row -->
                        <div class="flex items-center space-x-2 mb-3">
                            <div class="w-6 h-6 bg-gradient-to-br from-[#75975e] to-[#a3c585] rounded-md flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25V6.75A2.25 2.25 0 0017.25 4.5H6.75A2.25 2.25 0 004.5 6.75v10.5A2.25 2.25 0 006.75 19.5h6.75"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7.5h6m-6 3h6m-6 3h3"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-bold text-gray-800">Draft Management</h2>
                            </div>
                        </div>
                        
                        <!-- Search and Filter Row -->
                        <div class="flex items-center space-x-2">
                            <!-- Search -->
                            <div class="flex-1 relative">
                                <input type="text" id="draft-search" placeholder="Search by draft name..." class="w-full px-3 py-1.5 text-xs border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#a3c585] focus:border-transparent">
                                <svg class="absolute right-2 top-1/2 transform -translate-y-1/2 w-3 h-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            
                            <!-- Filter Button -->
                            <button type="button" onclick="toggleDraftFilterPanel()" class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium hover:bg-gray-200 transition-colors border border-gray-300 relative">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"/>
                                </svg>
                                Filter
                                <span id="draft-filter-count" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold hidden">0</span>
                            </button>
                        </div>
                        
                        <!-- Filter Panel (Hidden by default) -->
                        <div id="draft-filter-panel" class="hidden mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="grid grid-cols-2 gap-3">
                                <!-- Department Filter -->
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Department</label>
                                    <select id="draft-department-filter" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-[#a3c585]">
                                        <option value="">All Departments</option>
                                        <option value="Computer Science">Computer Science</option>
                                        <option value="Information Technology">Information Technology</option>
                                        <option value="Business Administration">Business Administration</option>
                                    </select>
                                </div>
                                
                                <!-- Date Range Filter -->
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Date Range</label>
                                    <select id="draft-date-filter" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-[#a3c585]">
                                        <option value="">All Dates</option>
                                        <option value="today">Today</option>
                                        <option value="week">This Week</option>
                                        <option value="month">This Month</option>
                                        <option value="year">This Year</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Filter Actions -->
                            <div class="flex items-center justify-end space-x-2 mt-3 pt-2 border-t border-gray-200">
                                <button type="button" onclick="clearDraftFilters()" class="px-2 py-1 text-xs text-gray-600 hover:text-gray-800 transition-colors">
                                    Clear
                                </button>
                                <button type="button" onclick="applyDraftFilters()" class="px-3 py-1 text-xs bg-[#a3c585] text-white rounded hover:bg-[#75975e] transition-colors">
                                    Apply
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Drafts Table -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-3 py-2 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-5 h-5 bg-gradient-to-br from-[#75975e] to-[#a3c585] rounded-md flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25V6.75A2.25 2.25 0 0017.25 4.5H6.75A2.25 2.25 0 004.5 6.75v10.5A2.25 2.25 0 006.75 19.5h6.75"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7.5h6m-6 3h6m-6 3h3"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-gray-800">Saved Drafts</h3>
                                    </div>
                                </div>
                                <span class="bg-[#a3c585] text-white text-xs font-medium px-2 py-0.5 rounded-full">1</span>
                            </div>
                        </div>
                        
                        <!-- Table Header -->
                        <div class="bg-gray-50 px-3 py-2 border-b border-gray-200">
                            <div class="grid grid-cols-4 gap-2 text-xs font-bold text-gray-700">
                                <div>Draft Name</div>
                                <div>Department</div>
                                <div>Date</div>
                                <div>Action</div>
                            </div>
                        </div>
                        
                        <!-- Table Body -->
                        <div class="p-2">
                            <div id="drafts-container" class="space-y-1">
                                <!-- Sample Draft Items -->
                                <div class="grid grid-cols-4 gap-2 p-2 bg-white rounded-md hover:bg-gray-50 transition-colors border border-gray-100">
                                    <div class="text-xs font-medium text-gray-800">CS 1st Year Schedule</div>
                                    <div class="text-xs text-gray-600">Computer Science</div>
                                    <div class="text-xs text-gray-600">Dec 15, 2024</div>
                                    <div class="flex space-x-1">
                                        <button onclick="viewDraft('draft-1')" class="px-2 py-1 text-xs bg-[#a3c585] text-white rounded hover:bg-[#75975e] transition-colors">
                                            View
                                        </button>
                                        <button onclick="deleteDraft('draft-1')" class="px-2 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600 transition-colors">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="bg-gray-50 px-3 py-2 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="text-xs text-gray-600">
                                    Showing <span id="draft-showing-start">1</span> to <span id="draft-showing-end">1</span> of <span id="total-drafts">1</span> drafts
                                </div>
                                <div class="flex items-center space-x-1">
                                    <button id="draft-prev-page" class="px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                        Previous
                                    </button>
                                    <div class="flex items-center space-x-1">
                                        <button class="draft-page-btn px-2 py-1 text-xs bg-[#a3c585] text-white rounded border border-[#a3c585] hover:bg-[#75975e] transition-colors" data-page="1">1</button>
                                    </div>
                                    <button id="draft-next-page" class="px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                        Next
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            tabModal.classList.remove('hidden');
            
            // Initialize draft pagination after content is loaded
            setTimeout(() => {
                initializeDraftPagination();
            }, 100);
        };
        document.getElementById('history-tab').onclick = function() {
            tabModalTitle.textContent = '';
            tabModalContent.innerHTML = `
                <div class="w-full">
                    <!-- Header with Search and Filter -->
                    <div class="mb-3 pb-2 border-b border-gray-200">
                        <!-- Title Row -->
                        <div class="flex items-center space-x-2 mb-3">
                            <div>
                                <h2 class="text-base font-bold text-gray-800"></h2>
                            </div>
                        </div>
                        
                        <!-- Search and Filter Row -->
                        <div class="flex items-center space-x-2">
                            <!-- Search -->
                            <div class="flex-1 relative">
                                <input type="text" id="history-search" placeholder="Search by department..." class="w-full px-3 py-1.5 text-xs border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#a3c585] focus:border-transparent">
                                <svg class="absolute right-2 top-1/2 transform -translate-y-1/2 w-3 h-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            
                            <!-- Filter Button -->
                            <button type="button" onclick="toggleHistoryFilterPanel()" class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium hover:bg-gray-200 transition-colors border border-gray-300 relative">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"/>
                                </svg>
                                Filter
                                <span id="history-filter-count" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold hidden">0</span>
                            </button>
                        </div>
                        
                        <!-- Filter Panel (Hidden by default) -->
                        <div id="history-filter-panel" class="hidden mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="grid grid-cols-3 gap-3">
                                <!-- School Year Filter -->
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">School Year</label>
                                    <select id="school-year-filter" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-[#a3c585]">
                                        <option value="">All Years</option>
                                        <option value="2024-2025">2024-2025</option>
                                        <option value="2023-2024">2023-2024</option>
                                        <option value="2022-2023">2022-2023</option>
                                    </select>
                                </div>
                                
                                <!-- Year Level Filter -->
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Year Level</label>
                                    <select id="year-level-filter" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-[#a3c585]">
                                        <option value="">All Levels</option>
                                        <option value="1st Year">1st Year</option>
                                        <option value="2nd Year">2nd Year</option>
                                        <option value="3rd Year">3rd Year</option>
                                        <option value="4th Year">4th Year</option>
                                    </select>
                                </div>
                                
                                <!-- Semester Filter -->
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Semester</label>
                                    <select id="semester-filter" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-[#a3c585]">
                                        <option value="">All Semesters</option>
                                        <option value="1st Semester">1st Semester</option>
                                        <option value="2nd Semester">2nd Semester</option>
                                        <option value="Summer">Summer</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Filter Actions -->
                            <div class="flex items-center justify-end space-x-2 mt-3 pt-2 border-t border-gray-200">
                                <button type="button" onclick="clearHistoryFilters()" class="px-2 py-1 text-xs text-gray-600 hover:text-gray-800 transition-colors">
                                    Clear
                                </button>
                                <button type="button" onclick="applyHistoryFilters()" class="px-3 py-1 text-xs bg-[#a3c585] text-white rounded hover:bg-[#75975e] transition-colors">
                                    Apply
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- History Table -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-3 py-2 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-5 h-5 bg-gradient-to-br from-[#75975e] to-[#a3c585] rounded-md flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-gray-800">Generated Schedules</h3>
                                    </div>
                                </div>
                                <span class="bg-[#a3c585] text-white text-xs font-medium px-2 py-0.5 rounded-full">1</span>
                            </div>
                        </div>
                        
                        <!-- Table Header -->
                        <div class="bg-gray-50 px-3 py-2 border-b border-gray-200">
                            <div class="grid grid-cols-6 gap-2 text-xs font-bold text-gray-700">
                                <div>Department</div>
                                <div>School Year</div>
                                <div>Year Level & Semester</div>
                                <div>Number of Blocks</div>
                                <div>Date</div>
                                <div>Action</div>
                            </div>
                        </div>
                        
                        <!-- Table Body -->
                        <div class="p-2">
                            <div id="history-container" class="space-y-1">
                                                        <!-- Sample History Items -->
                        <div class="grid grid-cols-6 gap-2 p-2 bg-white rounded-md hover:bg-gray-50 transition-colors border border-gray-100">
                            <div class="text-xs font-medium text-gray-800">Computer Science</div>
                            <div class="text-xs text-gray-600">2024-2025</div>
                            <div class="text-xs text-gray-600">1st Year, 1st Semester</div>
                            <div class="text-xs text-gray-600">5</div>
                            <div class="text-xs text-gray-600">Dec 15, 2024</div>
                            <div>
                                <button onclick="viewSchedule('CS-2024-1st-1st')" class="px-2 py-1 text-xs bg-[#a3c585] text-white rounded hover:bg-[#75975e] transition-colors">
                                    View
                                </button>
                            </div>
                        </div>
                            </div>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="bg-gray-50 px-3 py-2 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="text-xs text-gray-600">
                                    Showing <span id="history-showing-start">1</span> to <span id="history-showing-end">1</span> of <span id="total-history">1</span> schedules
                                </div>
                                <div class="flex items-center space-x-1">
                                    <button id="history-prev-page" class="px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                        Previous
                                    </button>
                                    <div class="flex items-center space-x-1">
                                        <button class="history-page-btn px-2 py-1 text-xs bg-[#a3c585] text-white rounded border border-[#a3c585] hover:bg-[#75975e] transition-colors" data-page="1">1</button>
                                    </div>
                                    <button id="history-next-page" class="px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                        Next
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            tabModal.classList.remove('hidden');
            
            // Initialize history pagination after content is loaded
            setTimeout(() => {
                initializeHistoryPagination();
            }, 100);
        };
        closeTabModal.onclick = function() {
            tabModal.classList.add('hidden');
        };

        // Close modal when clicking outside
        tabModal.onclick = function(e) {
            if (e.target === tabModal) {
                tabModal.classList.add('hidden');
            }
        };

        // Add Room Modal functionality
        const addRoomModal = document.getElementById('add-room-modal');
        const closeAddRoomModal = document.getElementById('close-add-room-modal');
        const cancelAddRoom = document.getElementById('cancel-add-room');
        const addRoomForm = document.getElementById('add-room-form');
        const roomTypeRadios = document.querySelectorAll('input[name="roomType"]');

        // Function to open add room modal
        function openAddRoomModal() {
            addRoomModal.classList.remove('hidden');
            // Reset form
            addRoomForm.reset();
            // Set default room type
            document.querySelector('input[value="lab"]').checked = true;
            updateRoomTypeSelection();
        }

        // Function to close add room modal
        function closeAddRoomModalFunc() {
            addRoomModal.classList.add('hidden');
        }

        // Function to update room type selection styling
        function updateRoomTypeSelection() {
            const roomNameSection = document.getElementById('roomNameSection');
            const roomNameInput = document.getElementById('roomName');
            const roomNamePrefix = document.getElementById('roomNamePrefix');
            const buildingSelection = document.getElementById('buildingSelection');
            const buildingInput = document.getElementById('building');
            
            roomTypeRadios.forEach(radio => {
                const label = radio.closest('label');
                const div = label.querySelector('div');
                if (radio.checked) {
                    div.classList.add('border-blue-500', 'bg-blue-50');
                    div.classList.remove('border-gray-200');
                    
                    // Show/hide building selection and room name based on room type
                    if (radio.value === 'lab') {
                        buildingSelection.classList.add('hidden');
                        roomNameSection.classList.remove('hidden');
                        roomNamePrefix.classList.remove('hidden');
                        roomNamePrefix.textContent = 'LAB |';
                        roomNameInput.style.paddingLeft = '4rem';
                        roomNameInput.placeholder = 'e.g., 102';
                    } else {
                        buildingSelection.classList.remove('hidden');
                        roomNameSection.classList.add('hidden');
                        roomNamePrefix.classList.add('hidden');
                        roomNameInput.style.paddingLeft = '0.75rem';
                        roomNameInput.placeholder = 'e.g., Lecture Hall A';
                    }
                } else {
                    div.classList.remove('border-blue-500', 'bg-blue-50');
                    div.classList.add('border-gray-200');
                }
            });
        }

        // Function to update prefix based on building selection
        function updateBuildingPrefix() {
            const roomNameSection = document.getElementById('roomNameSection');
            const buildingInput = document.getElementById('building');
            const roomNameInput = document.getElementById('roomName');
            const roomNamePrefix = document.getElementById('roomNamePrefix');
            const selectedRoomType = document.querySelector('input[name="roomType"]:checked');
            
            if (selectedRoomType && selectedRoomType.value === 'regular' && buildingInput.value) {
                roomNameSection.classList.remove('hidden');
                roomNamePrefix.classList.remove('hidden');
                roomNameInput.style.paddingLeft = '4rem';
                
                if (buildingInput.value === 'college') {
                    roomNamePrefix.textContent = 'COL |';
                    roomNameInput.placeholder = 'e.g., 101';
                } else if (buildingInput.value === 'annex') {
                    roomNamePrefix.textContent = 'ANX |';
                    roomNameInput.placeholder = 'e.g., 201';
                }
            } else if (selectedRoomType && selectedRoomType.value === 'regular') {
                roomNameSection.classList.add('hidden');
                roomNamePrefix.classList.add('hidden');
                roomNameInput.style.paddingLeft = '0.75rem';
                roomNameInput.placeholder = 'e.g., Lecture Hall A';
            }
        }

        // Event listeners for add room modal
        closeAddRoomModal.onclick = closeAddRoomModalFunc;
        cancelAddRoom.onclick = closeAddRoomModalFunc;

        // Close modal when clicking outside
        addRoomModal.onclick = function(e) {
            if (e.target === addRoomModal) {
                closeAddRoomModalFunc();
            }
        };

        // Handle room type selection
        roomTypeRadios.forEach(radio => {
            radio.onchange = updateRoomTypeSelection;
        });

        // Handle building selection
        const buildingButton = document.getElementById('buildingButton');
        const buildingDropdown = document.getElementById('buildingDropdown');
        const buildingDisplay = document.getElementById('buildingDisplay');
        const buildingInput = document.getElementById('building');
        const buildingOptions = document.querySelectorAll('#buildingDropdown button');

        // Toggle dropdown
        buildingButton.onclick = function(e) {
            e.stopPropagation();
            const isOpen = !buildingDropdown.classList.contains('hidden');
            
            if (isOpen) {
                buildingDropdown.classList.add('hidden');
                buildingButton.querySelector('svg').style.transform = 'rotate(0deg)';
            } else {
                buildingDropdown.classList.remove('hidden');
                buildingButton.querySelector('svg').style.transform = 'rotate(180deg)';
            }
        };

        // Handle option selection
        buildingOptions.forEach(option => {
            option.onclick = function() {
                const value = this.getAttribute('data-value');
                const text = this.textContent;
                
                buildingInput.value = value;
                buildingDisplay.textContent = text;
                buildingDisplay.className = 'text-gray-800';
                
                buildingDropdown.classList.add('hidden');
                buildingButton.querySelector('svg').style.transform = 'rotate(0deg)';
                
                updateBuildingPrefix();
            };
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!buildingButton.contains(e.target) && !buildingDropdown.contains(e.target)) {
                buildingDropdown.classList.add('hidden');
                buildingButton.querySelector('svg').style.transform = 'rotate(0deg)';
            }
        });

        // Handle form submission
        addRoomForm.onsubmit = function(e) {
            e.preventDefault();
            
            const formData = new FormData(addRoomForm);
            const roomType = formData.get('roomType');
            const roomNameInput = formData.get('roomName');
            const building = formData.get('building');
            
            // Add prefix to room name based on type and building
            let roomName;
            if (roomType === 'lab') {
                roomName = `LAB-${roomNameInput}`;
            } else if (roomType === 'regular' && building) {
                if (building === 'college') {
                    roomName = `COL-${roomNameInput}`;
                } else if (building === 'annex') {
                    roomName = `ANX-${roomNameInput}`;
                } else {
                    roomName = roomNameInput;
                }
            } else {
                roomName = roomNameInput;
            }
            
            const roomData = {
                type: roomType,
                building: building,
                name: roomName,
                capacity: formData.get('capacity')
            };

            // Validate form
            if (!roomData.name || !roomData.capacity) {
                alert('Please fill in all required fields');
                return;
            }
            
            // Additional validation for regular rooms
            if (roomType === 'regular' && !building) {
                alert('Please select a building for regular rooms');
                return;
            }

            // Here you would typically send the data to your backend
            console.log('Adding room:', roomData);
            
            // For now, just show a success message and close modal
            alert('Room added successfully!');
            closeAddRoomModalFunc();
        };

        // Animation for fade-in
        const style = document.createElement('style');
        style.innerHTML = `
            @keyframes fadeIn { 
                from { opacity: 0; transform: translateY(10px);} 
                to { opacity: 1; transform: none;} 
            } 
            .animate-fadeIn { animation: fadeIn 0.5s ease; }
            
            /* Custom dropdown styling */
            select#building {
                background-image: none !important;
            }
            
            /* Remove default dropdown styling */
            select#building::-ms-expand {
                display: none;
            }
            
            /* Style the dropdown list container */
            select#building:focus {
                outline: none;
            }
            
            /* Target the dropdown options list */
            select#building option {
                background-color: white !important;
                color: #374151 !important;
                padding: 8px 12px !important;
                border: none !important;
                border-radius: 8px !important;
                margin: 2px !important;
            }
            
            select#building option:hover {
                background-color: #f3f4f6 !important;
            }
            
            select#building option:checked {
                background-color: #d1fae5 !important;
                color: #065f46 !important;
                font-weight: 500 !important;
            }
            
            select#building:focus option:checked {
                background-color: #a3c585 !important;
                color: white !important;
            }
            
            /* Remove the dropdown list border */
            select#building:focus {
                border-color: #a3c585 !important;
            }
            
            /* Additional styling to remove browser defaults */
            select#building {
                -webkit-appearance: none !important;
                -moz-appearance: none !important;
                appearance: none !important;
            }
        `;
        document.head.appendChild(style);

        // Pagination functionality
        let currentPage = 1;
                    const roomsPerPage = 12;

        // Filter and search state
        let filteredRooms = [];
        let searchTerm = '';
        let activeFilters = {
            roomType: '',
            building: '',
            capacity: ''
        };

        function initializePagination() {
            const allRooms = document.querySelectorAll('#rooms-container > div');
            // Filter out the vertical divider
            const actualRooms = Array.from(allRooms).filter(room => !room.classList.contains('absolute'));
            const totalRooms = actualRooms.length;
            const totalPages = Math.ceil(totalRooms / roomsPerPage);

            // Initialize pagination
            showUnifiedPage(1, actualRooms, totalPages);

            // Event listeners for pagination
            document.getElementById('prev-page').addEventListener('click', () => {
                if (currentPage > 1) {
                    const visibleRooms = getVisibleRooms();
                    const totalPages = Math.ceil(visibleRooms.length / roomsPerPage);
                    showUnifiedPage(currentPage - 1, visibleRooms, totalPages);
                }
            });

            document.getElementById('next-page').addEventListener('click', () => {
                const visibleRooms = getVisibleRooms();
                const totalPages = Math.ceil(visibleRooms.length / roomsPerPage);
                if (currentPage < totalPages) {
                    showUnifiedPage(currentPage + 1, visibleRooms, totalPages);
                }
            });

            // Initialize search and filter functionality
            initializeSearchAndFilters();
        }

        // Unified pagination function that works for both filtered and unfiltered results
        function showUnifiedPage(page, visibleRooms, totalPages) {
            const startIndex = (page - 1) * roomsPerPage;
            const endIndex = startIndex + roomsPerPage;
            
            // Hide all rooms first (excluding the divider)
            const allRooms = document.querySelectorAll('#rooms-container > div');
            allRooms.forEach(room => {
                if (!room.classList.contains('absolute')) {
                    room.style.display = 'none';
                }
            });
            
            // Show only rooms for current page
            visibleRooms.forEach((room, index) => {
                if (index >= startIndex && index < endIndex) {
                    room.style.display = 'flex';
                }
            });
            
            // Update pagination info
            document.getElementById('showing-start').textContent = visibleRooms.length > 0 ? startIndex + 1 : 0;
            document.getElementById('showing-end').textContent = Math.min(endIndex, visibleRooms.length);
            document.getElementById('total-rooms').textContent = visibleRooms.length;
            
            // Update page buttons
            updatePageButtons(totalPages);
            
            // Update navigation buttons
            document.getElementById('prev-page').disabled = page === 1;
            document.getElementById('next-page').disabled = page === totalPages;
            
            currentPage = page;
        }

        // Helper function to get currently visible rooms
        function getVisibleRooms() {
            const allRooms = document.querySelectorAll('#rooms-container > div');
            const visibleRooms = [];
            
            allRooms.forEach(room => {
                // Skip the vertical divider div
                if (room.classList.contains('absolute')) {
                    return;
                }
                
                const roomName = room.querySelector('h4').textContent.toLowerCase();
                const roomId = room.querySelector('p').textContent;
                const capacity = parseInt(room.querySelector('.text-right span').textContent);
                
                // Check search term
                const matchesSearch = searchTerm === '' || roomName.includes(searchTerm);
                
                // Check room type filter
                let matchesRoomType = true;
                if (activeFilters.roomType) {
                    if (activeFilters.roomType === 'lab') {
                        matchesRoomType = roomId.startsWith('LAB-');
                    } else if (activeFilters.roomType === 'regular') {
                        matchesRoomType = roomId.startsWith('REG-');
                    }
                }
                
                // Check building filter
                let matchesBuilding = true;
                if (activeFilters.building) {
                    if (activeFilters.building === 'college') {
                        matchesBuilding = roomId.startsWith('COL-');
                    } else if (activeFilters.building === 'annex') {
                        matchesBuilding = roomId.startsWith('ANX-');
                    }
                }
                
                // Check capacity filter
                let matchesCapacity = true;
                if (activeFilters.capacity) {
                    const [min, max] = activeFilters.capacity.split('-').map(Number);
                    if (activeFilters.capacity === '100+') {
                        matchesCapacity = capacity >= 100;
                    } else if (max) {
                        matchesCapacity = capacity >= min && capacity <= max;
                    } else {
                        matchesCapacity = capacity >= min;
                    }
                }
                
                if (matchesSearch && matchesRoomType && matchesBuilding && matchesCapacity) {
                    visibleRooms.push(room);
                }
            });
            
            return visibleRooms;
        }

        // Function to update filter count indicator
        function updateFilterCount() {
            const filterCountElement = document.getElementById('filter-count');
            let activeFilterCount = 0;
            
            // Count active filters (excluding search)
            if (activeFilters.roomType) activeFilterCount++;
            if (activeFilters.building) activeFilterCount++;
            if (activeFilters.capacity) activeFilterCount++;
            
            // Update the count display
            if (activeFilterCount > 0) {
                filterCountElement.textContent = activeFilterCount;
                filterCountElement.classList.remove('hidden');
            } else {
                filterCountElement.classList.add('hidden');
            }
        }

        // Search and Filter Functions
        function initializeSearchAndFilters() {
            // Search functionality
            const searchInput = document.getElementById('room-search');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    searchTerm = this.value.toLowerCase();
                    applySearchAndFilters();
                    updateFilterCount();
                });
            }
        }

        function toggleFilterPanel() {
            const filterPanel = document.getElementById('filter-panel');
            filterPanel.classList.toggle('hidden');
        }

        function clearFilters() {
            // Reset filter dropdowns
            document.getElementById('room-type-filter').value = '';
            document.getElementById('building-filter').value = '';
            document.getElementById('capacity-filter').value = '';
            
            // Reset search
            document.getElementById('room-search').value = '';
            
            // Clear state
            searchTerm = '';
            activeFilters = {
                roomType: '',
                building: '',
                capacity: ''
            };
            
            // Get all rooms and reset pagination using unified system
            const allRooms = document.querySelectorAll('#rooms-container > div');
            // Filter out the vertical divider
            const actualRooms = Array.from(allRooms).filter(room => !room.classList.contains('absolute'));
            const totalPages = Math.ceil(actualRooms.length / roomsPerPage);
            
            // Use unified pagination to show first page
            showUnifiedPage(1, actualRooms, totalPages);
            
            // Update filter count
            updateFilterCount();
        }

        function applyFilters() {
            activeFilters.roomType = document.getElementById('room-type-filter').value;
            activeFilters.building = document.getElementById('building-filter').value;
            activeFilters.capacity = document.getElementById('capacity-filter').value;
            
            applySearchAndFilters();
            
            // Hide filter panel after applying
            document.getElementById('filter-panel').classList.add('hidden');
            
            // Update filter count
            updateFilterCount();
        }

        function applySearchAndFilters() {
            const visibleRooms = getVisibleRooms();
            const totalPages = Math.ceil(visibleRooms.length / roomsPerPage);
            
            // Use unified pagination to show first page of filtered results
            showUnifiedPage(1, visibleRooms, totalPages);
        }

        function updatePageButtons(totalPages) {
            const pageButtonsContainer = document.querySelector('.flex.items-center.space-x-1');
            if (pageButtonsContainer) {
                // Clear existing page buttons
                const existingButtons = pageButtonsContainer.querySelectorAll('.page-btn');
                existingButtons.forEach(btn => btn.remove());
                
                // Create new page buttons
                for (let i = 1; i <= totalPages; i++) {
                    const button = document.createElement('button');
                    button.className = `page-btn px-2 py-1 text-xs rounded border transition-colors ${i === 1 ? 'bg-[#a3c585] text-white border-[#a3c585]' : 'bg-white border-gray-300 hover:bg-gray-50'}`;
                    button.setAttribute('data-page', i);
                    button.textContent = i;
                    button.addEventListener('click', () => {
                        const visibleRooms = getVisibleRooms();
                        showUnifiedPage(i, visibleRooms, totalPages);
                    });
                    pageButtonsContainer.appendChild(button);
                }
            }
            
            // Update navigation buttons
            document.getElementById('prev-page').disabled = currentPage === 1;
            document.getElementById('next-page').disabled = currentPage === totalPages;
        }

        // History functionality
        let currentHistoryPage = 1;
        const historyPerPage = 8;
        let historySearchTerm = '';
        let historyActiveFilters = {
            schoolYear: '',
            yearLevel: '',
            semester: ''
        };

        function initializeHistoryPagination() {
            const allHistoryItems = document.querySelectorAll('#history-container > div');
            const totalHistoryItems = allHistoryItems.length;
            const totalHistoryPages = Math.ceil(totalHistoryItems / historyPerPage);

            // Initialize history pagination
            showHistoryPage(1, allHistoryItems, totalHistoryPages);

            // Event listeners for history pagination
            document.getElementById('history-prev-page').addEventListener('click', () => {
                if (currentHistoryPage > 1) {
                    const visibleHistoryItems = getVisibleHistoryItems();
                    const totalHistoryPages = Math.ceil(visibleHistoryItems.length / historyPerPage);
                    showHistoryPage(currentHistoryPage - 1, visibleHistoryItems, totalHistoryPages);
                }
            });

            document.getElementById('history-next-page').addEventListener('click', () => {
                const visibleHistoryItems = getVisibleHistoryItems();
                const totalHistoryPages = Math.ceil(visibleHistoryItems.length / historyPerPage);
                if (currentHistoryPage < totalHistoryPages) {
                    showHistoryPage(currentHistoryPage + 1, visibleHistoryItems, totalHistoryPages);
                }
            });

            // Initialize history search and filter functionality
            initializeHistorySearchAndFilters();
        }

        function showHistoryPage(page, visibleHistoryItems, totalHistoryPages) {
            const startIndex = (page - 1) * historyPerPage;
            const endIndex = startIndex + historyPerPage;
            
            // Hide all history items first
            const allHistoryItems = document.querySelectorAll('#history-container > div');
            allHistoryItems.forEach(item => {
                item.style.display = 'none';
            });
            
            // Show only history items for current page
            visibleHistoryItems.forEach((item, index) => {
                if (index >= startIndex && index < endIndex) {
                    item.style.display = 'grid';
                }
            });
            
            // Update pagination info
            document.getElementById('history-showing-start').textContent = visibleHistoryItems.length > 0 ? startIndex + 1 : 0;
            document.getElementById('history-showing-end').textContent = Math.min(endIndex, visibleHistoryItems.length);
            document.getElementById('total-history').textContent = visibleHistoryItems.length;
            
            // Update page buttons
            updateHistoryPageButtons(totalHistoryPages);
            
            // Update navigation buttons
            document.getElementById('history-prev-page').disabled = page === 1;
            document.getElementById('history-next-page').disabled = page === totalHistoryPages;
            
            currentHistoryPage = page;
        }

        function getVisibleHistoryItems() {
            const allHistoryItems = document.querySelectorAll('#history-container > div');
            const visibleHistoryItems = [];
            
            allHistoryItems.forEach(item => {
                const department = item.querySelector('div:nth-child(1)').textContent.toLowerCase();
                const schoolYear = item.querySelector('div:nth-child(2)').textContent;
                const yearLevelSemester = item.querySelector('div:nth-child(3)').textContent;
                
                // Check search term
                const matchesSearch = historySearchTerm === '' || department.includes(historySearchTerm);
                
                // Check school year filter
                let matchesSchoolYear = true;
                if (historyActiveFilters.schoolYear) {
                    matchesSchoolYear = schoolYear === historyActiveFilters.schoolYear;
                }
                
                // Check year level filter
                let matchesYearLevel = true;
                if (historyActiveFilters.yearLevel) {
                    matchesYearLevel = yearLevelSemester.includes(historyActiveFilters.yearLevel);
                }
                
                // Check semester filter
                let matchesSemester = true;
                if (historyActiveFilters.semester) {
                    matchesSemester = yearLevelSemester.includes(historyActiveFilters.semester);
                }
                
                if (matchesSearch && matchesSchoolYear && matchesYearLevel && matchesSemester) {
                    visibleHistoryItems.push(item);
                }
            });
            
            return visibleHistoryItems;
        }

        function updateHistoryFilterCount() {
            const filterCountElement = document.getElementById('history-filter-count');
            let activeFilterCount = 0;
            
            // Count active filters (excluding search)
            if (historyActiveFilters.schoolYear) activeFilterCount++;
            if (historyActiveFilters.yearLevel) activeFilterCount++;
            if (historyActiveFilters.semester) activeFilterCount++;
            
            // Update the count display
            if (activeFilterCount > 0) {
                filterCountElement.textContent = activeFilterCount;
                filterCountElement.classList.remove('hidden');
            } else {
                filterCountElement.classList.add('hidden');
            }
        }

        function initializeHistorySearchAndFilters() {
            // Search functionality
            const searchInput = document.getElementById('history-search');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    historySearchTerm = this.value.toLowerCase();
                    applyHistorySearchAndFilters();
                    updateHistoryFilterCount();
                });
            }
        }

        function toggleHistoryFilterPanel() {
            const filterPanel = document.getElementById('history-filter-panel');
            filterPanel.classList.toggle('hidden');
        }

        function clearHistoryFilters() {
            // Reset filter dropdowns
            document.getElementById('school-year-filter').value = '';
            document.getElementById('year-level-filter').value = '';
            document.getElementById('semester-filter').value = '';
            
            // Reset search
            document.getElementById('history-search').value = '';
            
            // Clear state
            historySearchTerm = '';
            historyActiveFilters = {
                schoolYear: '',
                yearLevel: '',
                semester: ''
            };
            
            // Get all history items and reset pagination
            const allHistoryItems = document.querySelectorAll('#history-container > div');
            const totalHistoryPages = Math.ceil(allHistoryItems.length / historyPerPage);
            
            // Use history pagination to show first page
            showHistoryPage(1, allHistoryItems, totalHistoryPages);
            
            // Update filter count
            updateHistoryFilterCount();
        }

        function applyHistoryFilters() {
            historyActiveFilters.schoolYear = document.getElementById('school-year-filter').value;
            historyActiveFilters.yearLevel = document.getElementById('year-level-filter').value;
            historyActiveFilters.semester = document.getElementById('semester-filter').value;
            
            applyHistorySearchAndFilters();
            
            // Hide filter panel after applying
            document.getElementById('history-filter-panel').classList.add('hidden');
            
            // Update filter count
            updateHistoryFilterCount();
        }

        function applyHistorySearchAndFilters() {
            const visibleHistoryItems = getVisibleHistoryItems();
            const totalHistoryPages = Math.ceil(visibleHistoryItems.length / historyPerPage);
            
            // Use history pagination to show first page of filtered results
            showHistoryPage(1, visibleHistoryItems, totalHistoryPages);
        }

        function updateHistoryPageButtons(totalHistoryPages) {
            const pageButtonsContainer = document.querySelector('#history-container').parentElement.parentElement.querySelector('.flex.items-center.space-x-1');
            if (pageButtonsContainer) {
                // Clear existing page buttons
                const existingButtons = pageButtonsContainer.querySelectorAll('.history-page-btn');
                existingButtons.forEach(btn => btn.remove());
                
                // Create new page buttons
                for (let i = 1; i <= totalHistoryPages; i++) {
                    const button = document.createElement('button');
                    button.className = `history-page-btn px-2 py-1 text-xs rounded border transition-colors ${i === 1 ? 'bg-[#a3c585] text-white border-[#a3c585]' : 'bg-white border-gray-300 hover:bg-gray-50'}`;
                    button.setAttribute('data-page', i);
                    button.textContent = i;
                    button.addEventListener('click', () => {
                        const visibleHistoryItems = getVisibleHistoryItems();
                        showHistoryPage(i, visibleHistoryItems, totalHistoryPages);
                    });
                    pageButtonsContainer.appendChild(button);
                }
            }
            
            // Update navigation buttons
            document.getElementById('history-prev-page').disabled = currentHistoryPage === 1;
            document.getElementById('history-next-page').disabled = currentHistoryPage === totalHistoryPages;
        }

        function viewSchedule(scheduleId) {
            // Close the history modal first
            tabModal.classList.add('hidden');
            
            // Show the schedule view modal
            scheduleViewModal.classList.remove('hidden');
            
            // Load schedule data based on the ID
            loadScheduleData(scheduleId);
        }

        function loadScheduleData(scheduleId) {
            // Sample schedule data - in a real application, this would come from the backend
            const scheduleData = {
                'CS-2024-1st-1st': {
                    department: 'COMPUTER SCIENCE DEPARTMENT',
                    semester: 'FIRST SEMESTER SY 2024-2025',
                    date: 'as of January 14, 2025',
                    sections: [
                        {
                            title: 'FIRST YEAR - A',
                            subjects: [
                                { code: 'GE 4', description: 'Mathematics in the Modern World', units: '3', instructor: 'Arl Kheem Galario', day: 'MTH', time: '7:30-9:00 AM', room: 'COL101' },
                                { code: 'GE 5', description: 'Purposive Communication', units: '3', instructor: 'Reajun Artajo', day: 'TFri', time: '9:00-10:30 AM', room: 'COL102' },
                                { code: 'HCI 101', description: 'Intro to Human Computer Interaction', units: '5', instructor: 'Rolan Jay Isabida', day: 'MTH', time: '10:30-12:00 NN', room: 'LAB1' },
                                { code: 'CC 102', description: 'Intermediate Programming', units: '5', instructor: 'Dexter Raut-raut', day: 'TFri', time: '2:30-4:00 PM', room: 'LAB2' },
                                { code: 'ELECT 1', description: 'Electronics Basic', units: '5', instructor: 'Rud Albert Abao', day: 'SAT', time: '8:00-10:00 AM', room: 'LAB3' },
                                { code: 'IT 10', description: 'Program Logic Formulation', units: '3', instructor: 'Adam Tuyac', day: 'MTH', time: '4:00-5:30 PM', room: 'COL103' },
                                { code: 'PE 1', description: 'PATH-FIT1: Movement Competency Training', units: '2', instructor: 'Arlaine Joy Ke-e', day: 'TFri', time: '5:30-7:00 PM', room: 'ANX101' },
                                { code: 'NSTP 1', description: 'National Service Training Program 1', units: '3', instructor: 'Maria Fely Caduyac', day: 'SAT', time: '10:00-12:00 NN', room: 'ANX102' }
                            ]
                        },
                        {
                            title: 'FIRST YEAR - B',
                            subjects: [
                                { code: 'GE 4', description: 'Mathematics in the Modern World', units: '3', instructor: 'Irene Danuco', day: 'MTH', time: '7:30-9:00 AM', room: 'COL104' },
                                { code: 'GE 5', description: 'Purposive Communication', units: '3', instructor: 'Jeremias Maraveles', day: 'TFri', time: '9:00-10:30 AM', room: 'COL105' },
                                { code: 'HCI 101', description: 'Intro to Human Computer Interaction', units: '5', instructor: 'Rolan Jay Isabida', day: 'MTH', time: '10:30-12:00 NN', room: 'LAB4' },
                                { code: 'CC 102', description: 'Intermediate Programming', units: '5', instructor: 'Dexter Raut-raut', day: 'TFri', time: '2:30-4:00 PM', room: 'LAB5' },
                                { code: 'ELECT 1', description: 'Electronics Basic', units: '5', instructor: 'Rud Albert Abao', day: 'SAT', time: '8:00-10:00 AM', room: 'LAB6' },
                                { code: 'IT 10', description: 'Program Logic Formulation', units: '3', instructor: 'Adam Tuyac', day: 'MTH', time: '4:00-5:30 PM', room: 'COL106' },
                                { code: 'PE 1', description: 'PATH-FIT1: Movement Competency Training', units: '2', instructor: 'Arlaine Joy Ke-e', day: 'TFri', time: '5:30-7:00 PM', room: 'ANX103' },
                                { code: 'NSTP 1', description: 'National Service Training Program 1', units: '3', instructor: 'Maria Fely Caduyac', day: 'SAT', time: '10:00-12:00 NN', room: 'ANX104' }
                            ]
                        },
                        {
                            title: 'FIRST YEAR - C',
                            subjects: [
                                { code: 'HCI 101', description: 'Intro to Human Computer Interaction', units: '5', instructor: 'Rolan Jay Isabida', day: 'MTH', time: '10:30-12:00 NN', room: 'LAB7' },
                                { code: 'CC 102', description: 'Intermediate Programming', units: '5', instructor: 'Dexter Raut-raut', day: 'TFri', time: '2:30-4:00 PM', room: 'LAB8' },
                                { code: 'ELECT 1', description: 'Electronics Basic', units: '5', instructor: 'Rud Albert Abao', day: 'SAT', time: '8:00-10:00 AM', room: 'LAB9' }
                            ]
                        },
                        {
                            title: 'SECOND YEAR - A',
                            subjects: [
                                { code: 'GE 7', description: 'Ethics', units: '3', instructor: 'Arl Kheem Galario', day: 'MTH', time: '7:30-9:00 AM', room: 'COL201' },
                                { code: 'Elect 3', description: 'IT Project Management', units: '3', instructor: 'Reajun Artajo', day: 'TFri', time: '9:00-10:30 AM', room: 'COL202' },
                                { code: 'CC 104', description: 'Information Management', units: '5', instructor: 'Rolan Jay Isabida', day: 'MTH', time: '10:30-12:00 NN', room: 'LAB10' },
                                { code: 'PF 102', description: 'Event Driven Programming', units: '5', instructor: 'Dexter Raut-raut', day: 'TFri', time: '2:30-4:00 PM', room: 'LAB11' },
                                { code: 'NET 101', description: 'Fundamentals of Networking', units: '5', instructor: 'Rud Albert Abao', day: 'MTH', time: '4:00-5:30 PM', room: 'LAB12' },
                                { code: 'WS 101', description: 'Web Systems and Technologies 1', units: '5', instructor: 'Adam Tuyac', day: 'TFri', time: '5:30-7:00 PM', room: 'LAB13' },
                                { code: 'IPT 101', description: 'Integrative Programming and Technologies', units: '5', instructor: 'Irene Danuco', day: 'SAT', time: '8:00-10:00 AM', room: 'LAB14' },
                                { code: 'PE 4', description: 'PATH-FIT4: Sports', units: '2', instructor: 'Arlaine Joy Ke-e', day: 'SAT', time: '10:00-12:00 NN', room: 'ANX201' }
                            ]
                        }
                    ]
                },
                'IT-2024-2nd-1st': {
                    department: 'INFORMATION TECHNOLOGY DEPARTMENT',
                    semester: 'FIRST SEMESTER SY 2024-2025',
                    date: 'as of January 14, 2025',
                    sections: [
                        {
                            title: 'FIRST YEAR - A',
                            subjects: [
                                { code: 'GE 4', description: 'Mathematics in the Modern World', units: '3', instructor: 'Jeremias Maraveles', day: 'MTH', time: '7:30-9:00 AM', room: 'COL301' },
                                { code: 'GE 5', description: 'Purposive Communication', units: '3', instructor: 'Arl Kheem Galario', day: 'TFri', time: '9:00-10:30 AM', room: 'COL302' },
                                { code: 'HCI 101', description: 'Intro to Human Computer Interaction', units: '5', instructor: 'Rolan Jay Isabida', day: 'MTH', time: '10:30-12:00 NN', room: 'LAB15' },
                                { code: 'CC 102', description: 'Intermediate Programming', units: '5', instructor: 'Dexter Raut-raut', day: 'TFri', time: '2:30-4:00 PM', room: 'LAB16' },
                                { code: 'ELECT 1', description: 'Electronics Basic', units: '5', instructor: 'Rud Albert Abao', day: 'SAT', time: '8:00-10:00 AM', room: 'LAB17' },
                                { code: 'IT 10', description: 'Program Logic Formulation', units: '3', instructor: 'Adam Tuyac', day: 'MTH', time: '4:00-5:30 PM', room: 'COL303' }
                            ]
                        }
                    ]
                }
            };

            const schedule = scheduleData[scheduleId];
            if (!schedule) {
                alert('Schedule not found');
                return;
            }

            // Update header information
            scheduleDepartment.textContent = schedule.department;
            scheduleSemester.textContent = schedule.semester;
            scheduleDate.textContent = schedule.date;

            // Generate schedule tables
            scheduleContent.innerHTML = '';
            schedule.sections.forEach(section => {
                const sectionDiv = document.createElement('div');
                sectionDiv.className = 'mb-4';
                
                // Section title
                const titleDiv = document.createElement('div');
                titleDiv.className = 'bg-green-800 text-white font-bold text-center py-1 px-3 rounded-t-lg text-sm';
                titleDiv.textContent = section.title;
                sectionDiv.appendChild(titleDiv);
                
                // Table
                const table = document.createElement('table');
                table.className = 'w-full border-collapse border border-gray-300';
                table.style.tableLayout = 'fixed'; // Enforce fixed layout
                // Table header
                const thead = document.createElement('thead');
                thead.innerHTML = `
                    <tr class="bg-green-800 text-white font-bold text-xs">
                        <th class="border border-gray-300 px-2 py-1 text-center" style="width: 8%">CODE</th>
                        <th class="border border-gray-300 px-2 py-1 text-left" style="width: 28%">DESCRIPTION</th>
                        <th class="border border-gray-300 px-2 py-1 text-center" style="width: 6%">UNITS</th>
                        <th class="border border-gray-300 px-2 py-1 text-left" style="width: 18%">INSTRUCTOR</th>
                        <th class="border border-gray-300 px-2 py-1 text-center" colspan="3" style="width: 40%">SCHED</th>
                    </tr>
                    <tr class="bg-green-800 text-white font-bold text-xs">
                        <th class="border border-gray-300 px-2 py-1"></th>
                        <th class="border border-gray-300 px-2 py-1"></th>
                        <th class="border border-gray-300 px-2 py-1"></th>
                        <th class="border border-gray-300 px-2 py-1"></th>
                        <th class="border border-gray-300 px-2 py-1 text-center" style="width: 13%">DAY</th>
                        <th class="border border-gray-300 px-2 py-1 text-center" style="width: 13%">TIME</th>
                        <th class="border border-gray-300 px-2 py-1 text-center" style="width: 14%">ROOM</th>
                    </tr>
                `;
                table.appendChild(thead);
                
                // Table body
                const tbody = document.createElement('tbody');
                section.subjects.forEach(subject => {
                    const row = document.createElement('tr');
                    // Add yellow background for 5-unit subjects
                    if (subject.units === '5') {
                        row.className = 'bg-yellow-200';
                    }
                    
                    row.innerHTML = `
                        <td class="border border-gray-300 px-2 py-1 text-center font-medium text-xs">${subject.code}</td>
                        <td class="border border-gray-300 px-2 py-1 text-left text-xs">${subject.description}</td>
                        <td class="border border-gray-300 px-2 py-1 text-center text-xs">${subject.units}</td>
                        <td class="border border-gray-300 px-2 py-1 text-left text-xs">${subject.instructor}</td>
                        <td class="border border-gray-300 px-2 py-1 text-center text-xs">${subject.day}</td>
                        <td class="border border-gray-300 px-2 py-1 text-center text-xs">${subject.time}</td>
                        <td class="border border-gray-300 px-2 py-1 text-center text-xs">${subject.room}</td>
                    `;
                    tbody.appendChild(row);
                });
                table.appendChild(tbody);
                
                sectionDiv.appendChild(table);
                scheduleContent.appendChild(sectionDiv);
            });
        }

        // Draft functionality
        let currentDraftPage = 1;
        const draftsPerPage = 8;
        let draftSearchTerm = '';
        let draftActiveFilters = {
            department: '',
            dateRange: ''
        };

        function initializeDraftPagination() {
            const allDraftItems = document.querySelectorAll('#drafts-container > div');
            const totalDraftItems = allDraftItems.length;
            const totalDraftPages = Math.ceil(totalDraftItems / draftsPerPage);

            // Initialize draft pagination
            showDraftPage(1, allDraftItems, totalDraftPages);

            // Event listeners for draft pagination
            document.getElementById('draft-prev-page').addEventListener('click', () => {
                if (currentDraftPage > 1) {
                    const visibleDraftItems = getVisibleDraftItems();
                    const totalDraftPages = Math.ceil(visibleDraftItems.length / draftsPerPage);
                    showDraftPage(currentDraftPage - 1, visibleDraftItems, totalDraftPages);
                }
            });

            document.getElementById('draft-next-page').addEventListener('click', () => {
                const visibleDraftItems = getVisibleDraftItems();
                const totalDraftPages = Math.ceil(visibleDraftItems.length / draftsPerPage);
                if (currentDraftPage < totalDraftPages) {
                    showDraftPage(currentDraftPage + 1, visibleDraftItems, totalDraftPages);
                }
            });

            // Initialize draft search and filter functionality
            initializeDraftSearchAndFilters();
        }

        function showDraftPage(page, visibleDraftItems, totalDraftPages) {
            const startIndex = (page - 1) * draftsPerPage;
            const endIndex = startIndex + draftsPerPage;
            
            // Hide all draft items first
            const allDraftItems = document.querySelectorAll('#drafts-container > div');
            allDraftItems.forEach(item => {
                item.style.display = 'none';
            });
            
            // Show only draft items for current page
            visibleDraftItems.forEach((item, index) => {
                if (index >= startIndex && index < endIndex) {
                    item.style.display = 'grid';
                }
            });
            
            // Update pagination info
            document.getElementById('draft-showing-start').textContent = visibleDraftItems.length > 0 ? startIndex + 1 : 0;
            document.getElementById('draft-showing-end').textContent = Math.min(endIndex, visibleDraftItems.length);
            document.getElementById('total-drafts').textContent = visibleDraftItems.length;
            
            // Update page buttons
            updateDraftPageButtons(totalDraftPages);
            
            // Update navigation buttons
            document.getElementById('draft-prev-page').disabled = page === 1;
            document.getElementById('draft-next-page').disabled = page === totalDraftPages;
            
            currentDraftPage = page;
        }

        function getVisibleDraftItems() {
            const allDraftItems = document.querySelectorAll('#drafts-container > div');
            const visibleDraftItems = [];
            
            allDraftItems.forEach(item => {
                const draftName = item.querySelector('div:nth-child(1)').textContent.toLowerCase();
                const department = item.querySelector('div:nth-child(2)').textContent;
                const date = item.querySelector('div:nth-child(3)').textContent;
                
                // Check search term
                const matchesSearch = draftSearchTerm === '' || draftName.includes(draftSearchTerm);
                
                // Check department filter
                let matchesDepartment = true;
                if (draftActiveFilters.department) {
                    matchesDepartment = department === draftActiveFilters.department;
                }
                
                // Check date range filter
                let matchesDateRange = true;
                if (draftActiveFilters.dateRange) {
                    const draftDate = new Date(date);
                    const today = new Date();
                    const diffTime = Math.abs(today - draftDate);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    switch (draftActiveFilters.dateRange) {
                        case 'today':
                            matchesDateRange = diffDays === 0;
                            break;
                        case 'week':
                            matchesDateRange = diffDays <= 7;
                            break;
                        case 'month':
                            matchesDateRange = diffDays <= 30;
                            break;
                        case 'year':
                            matchesDateRange = diffDays <= 365;
                            break;
                    }
                }
                
                if (matchesSearch && matchesDepartment && matchesDateRange) {
                    visibleDraftItems.push(item);
                }
            });
            
            return visibleDraftItems;
        }

        function updateDraftFilterCount() {
            const filterCountElement = document.getElementById('draft-filter-count');
            let activeFilterCount = 0;
            
            // Count active filters (excluding search)
            if (draftActiveFilters.department) activeFilterCount++;
            if (draftActiveFilters.dateRange) activeFilterCount++;
            
            // Update the count display
            if (activeFilterCount > 0) {
                filterCountElement.textContent = activeFilterCount;
                filterCountElement.classList.remove('hidden');
            } else {
                filterCountElement.classList.add('hidden');
            }
        }

        function initializeDraftSearchAndFilters() {
            // Search functionality
            const searchInput = document.getElementById('draft-search');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    draftSearchTerm = this.value.toLowerCase();
                    applyDraftSearchAndFilters();
                    updateDraftFilterCount();
                });
            }
        }

        function toggleDraftFilterPanel() {
            const filterPanel = document.getElementById('draft-filter-panel');
            filterPanel.classList.toggle('hidden');
        }

        function clearDraftFilters() {
            // Reset filter dropdowns
            document.getElementById('draft-department-filter').value = '';
            document.getElementById('draft-date-filter').value = '';
            
            // Reset search
            document.getElementById('draft-search').value = '';
            
            // Clear state
            draftSearchTerm = '';
            draftActiveFilters = {
                department: '',
                dateRange: ''
            };
            
            // Get all draft items and reset pagination
            const allDraftItems = document.querySelectorAll('#drafts-container > div');
            const totalDraftPages = Math.ceil(allDraftItems.length / draftsPerPage);
            
            // Use draft pagination to show first page
            showDraftPage(1, allDraftItems, totalDraftPages);
            
            // Update filter count
            updateDraftFilterCount();
        }

        function applyDraftFilters() {
            draftActiveFilters.department = document.getElementById('draft-department-filter').value;
            draftActiveFilters.dateRange = document.getElementById('draft-date-filter').value;
            
            applyDraftSearchAndFilters();
            
            // Hide filter panel after applying
            document.getElementById('draft-filter-panel').classList.add('hidden');
            
            // Update filter count
            updateDraftFilterCount();
        }

        function applyDraftSearchAndFilters() {
            const visibleDraftItems = getVisibleDraftItems();
            const totalDraftPages = Math.ceil(visibleDraftItems.length / draftsPerPage);
            
            // Use draft pagination to show first page of filtered results
            showDraftPage(1, visibleDraftItems, totalDraftPages);
        }

        function updateDraftPageButtons(totalDraftPages) {
            const pageButtonsContainer = document.querySelector('#drafts-container').parentElement.parentElement.querySelector('.flex.items-center.space-x-1');
            if (pageButtonsContainer) {
                // Clear existing page buttons
                const existingButtons = pageButtonsContainer.querySelectorAll('.draft-page-btn');
                existingButtons.forEach(btn => btn.remove());
                
                // Create new page buttons
                for (let i = 1; i <= totalDraftPages; i++) {
                    const button = document.createElement('button');
                    button.className = `draft-page-btn px-2 py-1 text-xs rounded border transition-colors ${i === 1 ? 'bg-[#a3c585] text-white border-[#a3c585]' : 'bg-white border-gray-300 hover:bg-gray-50'}`;
                    button.setAttribute('data-page', i);
                    button.textContent = i;
                    button.addEventListener('click', () => {
                        const visibleDraftItems = getVisibleDraftItems();
                        showDraftPage(i, visibleDraftItems, totalDraftPages);
                    });
                    pageButtonsContainer.appendChild(button);
                }
            }
            
            // Update navigation buttons
            document.getElementById('draft-prev-page').disabled = currentDraftPage === 1;
            document.getElementById('draft-next-page').disabled = currentDraftPage === totalDraftPages;
        }

        function viewDraft(draftId) {
            // Close the drafts modal first
            tabModal.classList.add('hidden');
            
            // Show the schedule view modal
            scheduleViewModal.classList.remove('hidden');
            
            // Load draft data based on the ID
            loadDraftData(draftId);
        }

        function loadDraftData(draftId) {
            // Sample draft data - in a real application, this would come from the backend
            const draftData = {
                'draft-1': {
                    department: 'COMPUTER SCIENCE DEPARTMENT',
                    semester: 'FIRST SEMESTER SY 2024-2025 (DRAFT)',
                    date: 'as of December 15, 2024',
                    sections: [
                        {
                            title: 'FIRST YEAR - A (DRAFT)',
                            subjects: [
                                { code: 'GE 4', description: 'Mathematics in the Modern World', units: '3', instructor: 'Arl Kheem Galario', day: 'MTH', time: '7:30-9:00 AM', room: 'COL101' },
                                { code: 'GE 5', description: 'Purposive Communication', units: '3', instructor: 'Reajun Artajo', day: 'TFri', time: '9:00-10:30 AM', room: 'COL102' },
                                { code: 'HCI 101', description: 'Intro to Human Computer Interaction', units: '5', instructor: 'Rolan Jay Isabida', day: 'MTH', time: '10:30-12:00 NN', room: 'LAB1' }
                            ]
                        }
                    ]
                },
                'draft-2': {
                    department: 'INFORMATION TECHNOLOGY DEPARTMENT',
                    semester: 'SECOND SEMESTER SY 2024-2025 (DRAFT)',
                    date: 'as of December 14, 2024',
                    sections: [
                        {
                            title: 'SECOND YEAR - A (DRAFT)',
                            subjects: [
                                { code: 'GE 7', description: 'Ethics', units: '3', instructor: 'Arl Kheem Galario', day: 'MTH', time: '7:30-9:00 AM', room: 'COL201' },
                                { code: 'Elect 3', description: 'IT Project Management', units: '3', instructor: 'Reajun Artajo', day: 'TFri', time: '9:00-10:30 AM', room: 'COL202' },
                                { code: 'CC 104', description: 'Information Management', units: '5', instructor: 'Rolan Jay Isabida', day: 'MTH', time: '10:30-12:00 NN', room: 'LAB10' }
                            ]
                        }
                    ]
                },
                'draft-3': {
                    department: 'BUSINESS ADMINISTRATION DEPARTMENT',
                    semester: 'THIRD SEMESTER SY 2024-2025 (DRAFT)',
                    date: 'as of December 13, 2024',
                    sections: [
                        {
                            title: 'THIRD YEAR - A (DRAFT)',
                            subjects: [
                                { code: 'BA 301', description: 'Business Management', units: '3', instructor: 'John Smith', day: 'MTH', time: '7:30-9:00 AM', room: 'COL301' },
                                { code: 'BA 302', description: 'Marketing Principles', units: '3', instructor: 'Jane Doe', day: 'TFri', time: '9:00-10:30 AM', room: 'COL302' },
                                { code: 'BA 303', description: 'Financial Accounting', units: '5', instructor: 'Mike Johnson', day: 'MTH', time: '10:30-12:00 NN', room: 'LAB20' }
                            ]
                        }
                    ]
                }
            };

            const draft = draftData[draftId];
            if (!draft) {
                alert('Draft not found');
                return;
            }

            // Update header information
            scheduleDepartment.textContent = draft.department;
            scheduleSemester.textContent = draft.semester;
            scheduleDate.textContent = draft.date;

            // Generate schedule tables
            scheduleContent.innerHTML = '';
            draft.sections.forEach(section => {
                const sectionDiv = document.createElement('div');
                sectionDiv.className = 'mb-4';
                
                // Section title
                const titleDiv = document.createElement('div');
                titleDiv.className = 'bg-green-800 text-white font-bold text-center py-1 px-3 rounded-t-lg text-sm';
                titleDiv.textContent = section.title;
                sectionDiv.appendChild(titleDiv);
                
                // Table
                const table = document.createElement('table');
                table.className = 'w-full border-collapse border border-gray-300';
                table.style.tableLayout = 'fixed'; // Enforce fixed layout
                // Table header
                const thead = document.createElement('thead');
                thead.innerHTML = `
                    <tr class="bg-green-800 text-white font-bold text-xs">
                        <th class="border border-gray-300 px-2 py-1 text-center" style="width: 8%">CODE</th>
                        <th class="border border-gray-300 px-2 py-1 text-left" style="width: 28%">DESCRIPTION</th>
                        <th class="border border-gray-300 px-2 py-1 text-center" style="width: 6%">UNITS</th>
                        <th class="border border-gray-300 px-2 py-1 text-left" style="width: 18%">INSTRUCTOR</th>
                        <th class="border border-gray-300 px-2 py-1 text-center" colspan="3" style="width: 40%">SCHED</th>
                    </tr>
                    <tr class="bg-green-800 text-white font-bold text-xs">
                        <th class="border border-gray-300 px-2 py-1"></th>
                        <th class="border border-gray-300 px-2 py-1"></th>
                        <th class="border border-gray-300 px-2 py-1"></th>
                        <th class="border border-gray-300 px-2 py-1"></th>
                        <th class="border border-gray-300 px-2 py-1 text-center" style="width: 13%">DAY</th>
                        <th class="border border-gray-300 px-2 py-1 text-center" style="width: 13%">TIME</th>
                        <th class="border border-gray-300 px-2 py-1 text-center" style="width: 14%">ROOM</th>
                    </tr>
                `;
                table.appendChild(thead);
                
                // Table body
                const tbody = document.createElement('tbody');
                section.subjects.forEach(subject => {
                    const row = document.createElement('tr');
                    // Add yellow background for 5-unit subjects
                    if (subject.units === '5') {
                        row.className = 'bg-yellow-200';
                    }
                    
                    row.innerHTML = `
                        <td class="border border-gray-300 px-2 py-1 text-center font-medium text-xs">${subject.code}</td>
                        <td class="border border-gray-300 px-2 py-1 text-left text-xs">${subject.description}</td>
                        <td class="border border-gray-300 px-2 py-1 text-center text-xs">${subject.units}</td>
                        <td class="border border-gray-300 px-2 py-1 text-left text-xs">${subject.instructor}</td>
                        <td class="border border-gray-300 px-2 py-1 text-center text-xs">${subject.day}</td>
                        <td class="border border-gray-300 px-2 py-1 text-center text-xs">${subject.time}</td>
                        <td class="border border-gray-300 px-2 py-1 text-center text-xs">${subject.room}</td>
                    `;
                    tbody.appendChild(row);
                });
                table.appendChild(tbody);
                
                sectionDiv.appendChild(table);
                scheduleContent.appendChild(sectionDiv);
            });
        }

        function deleteDraft(draftId) {
            // Store the draft ID for deletion
            window.draftToDelete = draftId;
            
            // Show the delete confirmation modal
            const deleteModal = document.getElementById('delete-confirmation-modal');
            deleteModal.classList.remove('hidden');
        }

        // Delete confirmation modal event listeners
        document.addEventListener('DOMContentLoaded', function() {
            const deleteModal = document.getElementById('delete-confirmation-modal');
            const cancelDelete = document.getElementById('cancel-delete');
            const confirmDelete = document.getElementById('confirm-delete');

            // Cancel button
            cancelDelete.addEventListener('click', function() {
                deleteModal.classList.add('hidden');
                window.draftToDelete = null;
            });

            // Confirm delete button
            confirmDelete.addEventListener('click', function() {
                const draftId = window.draftToDelete;
                if (draftId) {
                    // In a real application, this would send a request to the backend to delete the draft
                    console.log('Deleting draft:', draftId);
                    
                    // Remove the draft item from the DOM
                    const draftItem = document.querySelector(`[onclick="deleteDraft('${draftId}')"]`).closest('.grid');
                    if (draftItem) {
                        draftItem.remove();
                        
                        // Update the count
                        const countElement = document.querySelector('.bg-\\[\\#a3c585\\] .text-xs');
                        if (countElement) {
                            const currentCount = parseInt(countElement.textContent);
                            countElement.textContent = currentCount - 1;
                        }
                        
                        // Reinitialize pagination
                        setTimeout(() => {
                            initializeDraftPagination();
                        }, 100);
                    }
                    
                    // Show success message
                    showSuccessMessage('Draft deleted successfully!');
                }
                
                // Hide the modal
                deleteModal.classList.add('hidden');
                window.draftToDelete = null;
            });

            // Close modal when clicking outside
            deleteModal.addEventListener('click', function(e) {
                if (e.target === deleteModal) {
                    deleteModal.classList.add('hidden');
                    window.draftToDelete = null;
                }
            });
        });

        function showSuccessMessage(message) {
            // Create a temporary success message
            const successDiv = document.createElement('div');
            successDiv.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fadeIn';
            successDiv.textContent = message;
            document.body.appendChild(successDiv);
            
            // Remove after 3 seconds
            setTimeout(() => {
                successDiv.remove();
            }, 3000);
        }
    </script>
    </body>
</html>
