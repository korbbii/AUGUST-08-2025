class NotificationManager {
    constructor() {
        this.notifications = [];
        this.container = document.getElementById('notification-container');
    }

    show(message, type = 'success', duration = 5000, isLoading = false) {
        const notification = this.createNotification(message, type);
        
        // Add loading class if specified
        if (isLoading) {
            notification.classList.add('loading-notification');
        }
        
        this.notifications.push(notification);
        this.container.appendChild(notification);
        
        // Ensure notification fits within viewport
        this.ensureNotificationFits(notification);
        
        // Add enter animation
        setTimeout(() => {
            notification.classList.add('notification-enter');
        }, 10);

        // Auto remove after duration
        setTimeout(() => {
            this.remove(notification);
        }, duration);

        return notification;
    }

    createNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `notification-item rounded-lg shadow-lg p-4 transform translate-x-full opacity-0`;
        notification.style.maxWidth = '280px';
        notification.style.width = '100%';
        notification.style.boxSizing = 'border-box';
        
        // Set background color based on type
        const bgColors = {
            success: 'bg-green-500',
            error: 'bg-red-500',
            warning: 'bg-yellow-500',
            info: 'bg-blue-500'
        };
        
        const iconColors = {
            success: 'text-white',
            error: 'text-white',
            warning: 'text-white',
            info: 'text-white'
        };

        const icons = {
            success: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>`,
            error: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>`,
            warning: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>`,
            info: `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>`
        };

        notification.innerHTML = `
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0 ${iconColors[type]}">
                    ${icons[type]}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white">${message}</p>
                </div>
                <div class="flex-shrink-0">
                    <button class="text-white/80 hover:text-white transition-colors" onclick="notificationManager.remove(this.parentElement.parentElement.parentElement)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        `;

        // Add background color
        notification.classList.add(bgColors[type]);
        
        return notification;
    }

    remove(notification) {
        if (!notification || !this.container.contains(notification)) return;
        
        // Add exit animation
        notification.classList.remove('notification-enter');
        notification.classList.add('notification-exit');
        
        // Remove from DOM after animation
        setTimeout(() => {
            if (this.container.contains(notification)) {
                this.container.removeChild(notification);
            }
            // Remove from notifications array
            const index = this.notifications.indexOf(notification);
            if (index > -1) {
                this.notifications.splice(index, 1);
            }
            // Slide up remaining notifications
            this.slideUpNotifications();
        }, 300);
    }

    slideUpNotifications() {
        // Recalculate positions for remaining notifications
        const remainingNotifications = Array.from(this.container.children);
        remainingNotifications.forEach((notification, index) => {
            if (index === 0) {
                notification.style.transform = 'translateY(0)';
            } else {
                const previousNotification = remainingNotifications[index - 1];
                const previousHeight = previousNotification.offsetHeight;
                const margin = 8; // space-y-2 = 8px
                const newTop = (index * (previousHeight + margin));
                notification.style.transform = `translateY(-${newTop}px)`;
            }
        });
    }

    ensureNotificationFits(notification) {
        // Get viewport width
        const viewportWidth = window.innerWidth;
        const containerRight = 288; // 18rem = 288px
        const maxNotificationWidth = Math.min(280, viewportWidth - containerRight - 576); // 576px for extra padding
        
        notification.style.maxWidth = `${maxNotificationWidth}px`;
        notification.style.width = '100%';
    }

    clear() {
        this.notifications.forEach(notification => {
            this.remove(notification);
        });
    }
}

// Initialize notification manager
const notificationManager = new NotificationManager();

// Handle window resize to ensure notifications fit
document.addEventListener('DOMContentLoaded', function() {
    window.addEventListener('resize', function() {
        notificationManager.notifications.forEach(notification => {
            notificationManager.ensureNotificationFits(notification);
        });
    });
    
    // Force reposition notifications on load to ensure they're visible
    setTimeout(() => {
        notificationManager.notifications.forEach(notification => {
            notificationManager.ensureNotificationFits(notification);
        });
    }, 100);
});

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
const exportScheduleViewBtn = document.getElementById('export-schedule-view-btn');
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

let currentScheduleGroupId = null;
let currentViewedScheduleId = null;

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
            
            // Use a more robust approach to handle merged cells
            const json = XLSX.utils.sheet_to_json(sheet, {
                header: 1,
                defval: '', // Use empty string for empty cells
                raw: false  // Convert all values to strings
            });
            
            console.log('Raw Excel data:', json);
            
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
    // Extract School Year and Semester from the original raw data first
    let extractedSchoolYear = '';
    let extractedSemester = '';
    
    // Look for School Year and Semester in the first 20 rows of raw data
    for (let i = 0; i < Math.min(20, json.length); i++) {
        const row = json[i];
        if (row && row.length > 0) {
            const rowText = row.map(cell => String(cell || '')).join(' ').toLowerCase();
            
            // Extract School Year (patterns like "2024-2025", "SY 2024-2025", "School Year 2024-2025")
            if (!extractedSchoolYear) {
                const schoolYearMatch = rowText.match(/(?:school year|sy|academic year|ay)\s*:?\s*(\d{4}-\d{4})/i);
                if (schoolYearMatch) {
                    extractedSchoolYear = schoolYearMatch[1];
                    console.log('Extracted School Year from raw data:', extractedSchoolYear);
                } else {
                    // Look for just the year pattern
                    const yearMatch = rowText.match(/(\d{4}-\d{4})/);
                    if (yearMatch) {
                        extractedSchoolYear = yearMatch[1];
                        console.log('Extracted School Year (pattern) from raw data:', extractedSchoolYear);
                    }
                }
            }
            
            // Extract Semester (patterns like "1st Semester", "2nd Semester", "Summer")
            if (!extractedSemester) {
                // More comprehensive semester detection
                const semesterPatterns = [
                    { pattern: /1st\s*semester|first\s*semester|semester\s*1|semester\s*i/i, value: '1st Semester' },
                    { pattern: /2nd\s*semester|second\s*semester|semester\s*2|semester\s*ii/i, value: '2nd Semester' },
                    { pattern: /summer|summer\s*semester|summer\s*term/i, value: 'Summer' }
                ];
                
                for (const { pattern, value } of semesterPatterns) {
                    if (pattern.test(rowText)) {
                        extractedSemester = value;
                        console.log('Extracted Semester from raw data:', extractedSemester, 'from text:', rowText);
                        break;
                    }
                }
                
                // Also check individual cells for semester information
                if (!extractedSemester) {
                    for (let cellIndex = 0; cellIndex < row.length; cellIndex++) {
                        const cellText = String(row[cellIndex] || '').toLowerCase().trim();
                        for (const { pattern, value } of semesterPatterns) {
                            if (pattern.test(cellText)) {
                                extractedSemester = value;
                                console.log('Extracted Semester from raw data cell:', extractedSemester, 'cell text:', cellText);
                                break;
                            }
                        }
                        if (extractedSemester) break;
                    }
                }
            }
        }
    }
    
    // Set defaults if not found
    if (!extractedSchoolYear) {
        const currentYear = new Date().getFullYear();
        extractedSchoolYear = `${currentYear}-${currentYear + 1}`;
        console.log('Using default School Year:', extractedSchoolYear);
    }
    if (!extractedSemester) {
        extractedSemester = '2nd Semester';
        console.log('Using default Semester:', extractedSemester);
    }
    
    // Store the extracted values globally for use in schedule generation
    window.extractedSchoolYear = extractedSchoolYear;
    window.extractedSemester = extractedSemester;
    
    // Debug: Log the extracted values
    console.log('=== EXTRACTED VALUES FROM RAW DATA ===');
    console.log('School Year:', extractedSchoolYear);
    console.log('Semester:', extractedSemester);
    console.log('=== END EXTRACTED VALUES ===');
    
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

    // Extract data rows and preprocess to handle merged cells
    const dataRows = [];
    let currentInstructor = '';
    
    for (let i = headerRowIdx + 1; i < json.length; i++) {
        const row = json[i];
        if (row && row.some(cell => cell && String(cell).trim() !== '')) {
            // Check if this row has an instructor name (first column)
            const instructorName = String(row[0] || '').trim();
            if (instructorName && instructorName.length > 0) {
                currentInstructor = instructorName;
            }
            
            // Create a new row with the current instructor name if it's missing
            const processedRow = [...row];
            if (!processedRow[0] || String(processedRow[0]).trim() === '') {
                processedRow[0] = currentInstructor;
            }
            
            dataRows.push(processedRow);
        }
    }

    console.log('Preprocessed data rows:', dataRows);
    
    // Debug: Log the first few rows to see the structure
    console.log('=== RAW DATA STRUCTURE ===');
    dataRows.slice(0, 5).forEach((row, index) => {
        console.log(`Row ${index}:`, row.map((cell, colIndex) => `Col${colIndex}: "${cell}"`).join(', '));
    });
    console.log('=== END RAW DATA ===');
    
    return processDataRows(dataRows);
}

// Process CSV data
function processCSVData(rows) {
    // Extract School Year and Semester from the original raw data first
    let extractedSchoolYear = '';
    let extractedSemester = '';
    
    // Look for School Year and Semester in the first 20 rows of raw data
    for (let i = 0; i < Math.min(20, rows.length); i++) {
        const rowText = rows[i].toLowerCase();
        
        // Extract School Year (patterns like "2024-2025", "SY 2024-2025", "School Year 2024-2025")
        if (!extractedSchoolYear) {
            const schoolYearMatch = rowText.match(/(?:school year|sy|academic year|ay)\s*:?\s*(\d{4}-\d{4})/i);
            if (schoolYearMatch) {
                extractedSchoolYear = schoolYearMatch[1];
                console.log('Extracted School Year from CSV raw data:', extractedSchoolYear);
            } else {
                // Look for just the year pattern
                const yearMatch = rowText.match(/(\d{4}-\d{4})/);
                if (yearMatch) {
                    extractedSchoolYear = yearMatch[1];
                    console.log('Extracted School Year (pattern) from CSV raw data:', extractedSchoolYear);
                }
            }
        }
        
        // Extract Semester (patterns like "1st Semester", "2nd Semester", "Summer")
        if (!extractedSemester) {
            // More comprehensive semester detection
            const semesterPatterns = [
                { pattern: /1st\s*semester|first\s*semester|semester\s*1|semester\s*i/i, value: '1st Semester' },
                { pattern: /2nd\s*semester|second\s*semester|semester\s*2|semester\s*ii/i, value: '2nd Semester' },
                { pattern: /summer|summer\s*semester|summer\s*term/i, value: 'Summer' }
            ];
            
            for (const { pattern, value } of semesterPatterns) {
                if (pattern.test(rowText)) {
                    extractedSemester = value;
                    console.log('Extracted Semester from CSV raw data:', extractedSemester, 'from text:', rowText);
                    break;
                }
            }
        }
    }
    
    // Set defaults if not found
    if (!extractedSchoolYear) {
        const currentYear = new Date().getFullYear();
        extractedSchoolYear = `${currentYear}-${currentYear + 1}`;
        console.log('Using default School Year for CSV:', extractedSchoolYear);
    }
    if (!extractedSemester) {
        extractedSemester = '2nd Semester';
        console.log('Using default Semester for CSV:', extractedSemester);
    }
    
    // Store the extracted values globally for use in schedule generation
    window.extractedSchoolYear = extractedSchoolYear;
    window.extractedSemester = extractedSemester;
    
    // Debug: Log the extracted values
    console.log('=== EXTRACTED VALUES FROM CSV RAW DATA ===');
    console.log('School Year:', extractedSchoolYear);
    console.log('Semester:', extractedSemester);
    console.log('=== END EXTRACTED VALUES ===');
    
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
    let currentEmploymentType = 'FULL-TIME'; // Default employment type
    let lastInstructorName = ''; // Track the last instructor name for merged cells
    
    console.log('Processing data rows:', dataRows.length);
    console.log('Sample rows:', dataRows.slice(0, 10));
    
    // Debug: Log all potential employment type indicators
    dataRows.forEach((row, index) => {
        const firstCell = String(row[0] || '').trim();
        if (firstCell && (firstCell.toUpperCase().includes('TIME') || 
                         firstCell.toUpperCase().includes('FULL') || 
                         firstCell.toUpperCase().includes('PART'))) {
            console.log(`Potential employment indicator at row ${index}: "${firstCell}"`);
        }
    });

    dataRows.forEach(row => {
        // First, check if this row is an employment type indicator (regardless of row length)
        const firstCell = String(row[0] || '').trim();
        
        // Enhanced detection for various employment type formats
        const normalizedCell = firstCell.toUpperCase().replace(/[^A-Z]/g, '');
        if (normalizedCell === 'FULLTIME' || normalizedCell === 'PARTTIME' || 
            firstCell.toUpperCase().includes('FULL-TIME') || 
            firstCell.toUpperCase().includes('PART-TIME') ||
            firstCell.toUpperCase().includes('PART TIME')) {
            
            // Determine the employment type based on the content
            let detectedType = 'FULL-TIME'; // default
            if (normalizedCell === 'PARTTIME' || 
                firstCell.toUpperCase().includes('PART-TIME') ||
                firstCell.toUpperCase().includes('PART TIME')) {
                detectedType = 'PART-TIME';
            }
            
            console.log('Found employment type indicator:', firstCell, '->', detectedType);
            currentEmploymentType = detectedType;
            return; // Skip this row, don't add it to organized data
        }

        // Then process regular data rows
        if (row.length >= 5) {
            let name = String(row[0] || '').trim();
            const courseCode = String(row[1] || '').trim();
            let subject = String(row[2] || '').trim();
            let unit = String(row[3] || '').trim();
            
            // Clean up unit field - remove any day information that might be mixed in
            if (unit.includes('M') || unit.includes('T') || unit.includes('W') || unit.includes('Th') || unit.includes('F')) {
                // Extract only the numeric part
                const unitMatch = unit.match(/(\d+)/);
                if (unitMatch) {
                    unit = unitMatch[1];
                    console.log(`Cleaned unit field from "${String(row[3] || '').trim()}" to "${unit}"`);
                }
            }
            const dept = String(row[4] || '').trim();
            
            // Handle "Bridging" courses - keep the (Bridging) text in the subject
            if (subject.includes('Bridging')) {
                // The subject already contains "(Bridging)" text, keep it as is
                console.log('Found bridging course:', subject);
            }

            // Handle merged cells: if name is empty, use the last instructor name
            if (!name && lastInstructorName) {
                name = lastInstructorName;
                console.log('Using last instructor name for merged cell:', name);
            } else if (name) {
                lastInstructorName = name; // Update the last instructor name
            }

            // Extract year level and block from department field
            let yearLevel = '1st Year'; // Default
            let blocks = []; // Default to empty
            
            // Clean department name - extract only the department part (e.g., "BSBA" from "BSBA IV A & B")
            let cleanDept = dept;
            if (dept) {
                console.log('Processing department field:', dept);
                
                // Extract only the department name (before year level and blocks)
                // Common department patterns: BSBA, BSCS, BSIT, etc.
                const deptMatch = dept.match(/^([A-Z]+)/);
                if (deptMatch) {
                    cleanDept = deptMatch[1];
                    console.log(`✓ Cleaned department from "${dept}" to "${cleanDept}"`);
                }
                
                // Extract year level from the original department field
                const deptUpper = dept.toUpperCase().trim();
                if (deptUpper.includes('IV')) {
                    yearLevel = '4th Year';
                } else if (deptUpper.includes('III')) {
                    yearLevel = '3rd Year';
                } else if (deptUpper.includes('II')) {
                    yearLevel = '2nd Year';
                } else if (deptUpper.includes('I')) {
                    yearLevel = '1st Year';
                }
                
                // Extract blocks from the original department field
                let blocks = [];

                if (deptUpper.includes('A & B') || deptUpper.includes('A&B')) {
                    // This means "all blocks" - treat as blockless for distribution
                    blocks = [];
                } else {
                    // Check for individual block letters (A, B, C, D, etc.)
                    const blockMatches = deptUpper.match(/[A-Z]/g);
                    if (blockMatches && blockMatches.length > 0) {
                        // Found specific blocks - use them
                        blocks = [...new Set(blockMatches)]; // Remove duplicates
                    } else {
                        // No specific blocks mentioned - treat as blockless
                        blocks = [];
                    }
                }
                
                console.log(`✓ Parsed department "${dept}": Clean Dept = ${cleanDept}, Year Level = ${yearLevel}, Blocks = ${blocks.join(', ')}`);
            }

            // Debug: Log all rows to see what's happening
            console.log('Processing row:', { name, courseCode, subject, unit, dept, yearLevel, blocks });
            
            // Special debug for BAC 8
            if (courseCode === 'BAC 8') {
                console.log('🔍 BAC 8 DEBUG:', {
                    rawDept: dept,
                    deptType: typeof dept,
                    deptLength: dept ? dept.length : 0,
                    deptTrimmed: dept ? dept.trim() : null,
                    deptUpper: dept ? dept.toUpperCase() : null,
                    rawRow: row,
                    col0: row[0], // Name
                    col1: row[1], // Course Code
                    col2: row[2], // Subject
                    col3: row[3], // Unit
                    col4: row[4]  // Department
                });
            }

            // Skip empty rows or rows without proper data
            if (name && courseCode && subject) {
                instructors.add(name);
                subjects.add(subject);
                if (dept) departments.add(dept);

                // Categorize based on current employment type
                if (currentEmploymentType === 'FULL-TIME') {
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

                // Create only one entry per subject, regardless of blocks
                // Block distribution will be handled during actual scheduling
                organizedRows.push({
                    name: name,
                    courseCode: courseCode,
                    subject: subject,
                    unit: unit,
                    dept: cleanDept, // Use cleaned department name
                    yearLevel: yearLevel,
                    block: blocks.length ? blocks.join(', ') : '', // If no block, set as empty string
                    employmentType: currentEmploymentType
                });
                
                if (blocks.length > 1) {
                    console.log(`Multi-block subject: ${courseCode} will be scheduled for blocks: ${blocks.join(', ')} in ${yearLevel}`);
                }
                
                console.log('Added instructor:', name, 'as', currentEmploymentType, 'for', yearLevel, 'blocks:', blocks.join(', '));
            }
        }
    });

    console.log('Final results:');
    console.log('- Full-time instructors:', fullTimeCount.instructors);
    console.log('- Part-time instructors:', partTimeCount.instructors);
    console.log('- Total organized rows:', organizedRows.length);
    
    // Create a summary of subjects per instructor
    const instructorSummary = {};
    organizedRows.forEach(row => {
        if (!instructorSummary[row.name]) {
            instructorSummary[row.name] = [];
        }
        instructorSummary[row.name].push({
            courseCode: row.courseCode,
            subject: row.subject,
            unit: row.unit,
            yearLevel: row.yearLevel,
            block: row.block
        });
    });
    
    console.log('Instructor summary:');
    Object.keys(instructorSummary).forEach(instructor => {
        console.log(`${instructor}: ${instructorSummary[instructor].length} subjects`);
        instructorSummary[instructor].forEach(subject => {
            console.log(`  - ${subject.courseCode}: ${subject.subject} (${subject.unit} units) - ${subject.yearLevel} ${subject.block}`);
        });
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

// Helper function to convert 24-hour format to 12-hour format
function convertTo12HourFormat(time24Hour) {
    if (!time24Hour || time24Hour === '') return '';
    
    try {
        // Handle different time formats
        let timeStr = time24Hour.toString().trim();
        
        // Remove any extra dashes that might be present
        timeStr = timeStr.replace(/-+$/, '').replace(/^-+/, '');
        
        // If it's already in 12-hour format, return as is
        if (timeStr.includes('AM') || timeStr.includes('PM')) {
            return timeStr;
        }
        
        // Parse 24-hour format
        const [hours, minutes] = timeStr.split(':');
        if (!hours || !minutes) {
            console.warn('Invalid time format:', time24Hour);
            return timeStr;
        }
        
        const hour = parseInt(hours);
        const minute = parseInt(minutes);
        
        if (isNaN(hour) || isNaN(minute)) {
            console.warn('Invalid time values:', time24Hour);
            return timeStr;
        }
        
        // Convert to 12-hour format
        const period = hour >= 12 ? 'PM' : 'AM';
        const displayHour = hour === 0 ? 12 : (hour > 12 ? hour - 12 : hour);
        const displayMinute = minute.toString().padStart(2, '0');
        
        return `${displayHour}:${displayMinute} ${period}`;
    } catch (error) {
        console.error('Error converting time format:', time24Hour, error);
        return time24Hour || '';
    }
}

// Display organized preview with clean table
function displayOrganizedPreview(data) {
    // Store the data for schedule generation
    currentOrganizedData = data;
    
    // Create instructor summary for display
    const instructorSummary = {};
    data.rows.forEach(row => {
        if (!instructorSummary[row.name]) {
            instructorSummary[row.name] = [];
        }
        instructorSummary[row.name].push(row);
    });
    
    const tableHtml = `
        <div class="bg-white rounded-xl border border-[#a3c585]/30 overflow-hidden">
            <!-- Summary Section -->
            <div class="bg-[#f6fbf2] px-4 py-3 border-b border-[#a3c585]/30">
                <div class="flex flex-wrap gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="font-medium text-[#75975e]">Total Instructors:</span>
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">${Object.keys(instructorSummary).length}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-medium text-[#75975e]">Total Subjects:</span>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">${data.rows.length}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-medium text-[#75975e]">Full-time:</span>
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">${data.fullTime.instructors.length}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-medium text-[#75975e]">Part-time:</span>
                        <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium">${data.partTime.instructors.length}</span>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#f6fbf2]">
                        <tr>
                            <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Instructor Name</th>
                            <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Course Code</th>
                            <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Subject</th>
                            <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Units</th>
                            <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Department</th>
                            <th class="px-4 py-3 text-left font-bold text-[#75975e] border-b border-[#a3c585]/30">Employment Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${data.rows.map((row, index) => {
                            const employmentTypeClass = row.employmentType === 'FULL-TIME' 
                                ? 'bg-blue-100 text-blue-800' 
                                : 'bg-orange-100 text-orange-800';
                            
                            return `
                                <tr class="${index % 2 === 0 ? 'bg-white' : 'bg-[#f9fcf7]'} hover:bg-[#eaf6e3] transition-colors">
                                    <td class="px-4 py-3 border-b border-[#a3c585]/20 font-medium text-gray-800">${row.name}</td>
                                    <td class="px-4 py-3 border-b border-[#a3c585]/20 text-gray-700">${row.courseCode}</td>
                                    <td class="px-4 py-3 border-b border-[#a3c585]/20 text-gray-700">${row.subject}</td>
                                    <td class="px-4 py-3 border-b border-[#a3c585]/20 text-gray-700">${row.unit}</td>
                                    <td class="px-4 py-3 border-b border-[#a3c585]/20 text-gray-700">${row.dept}</td>
                                    <td class="px-4 py-3 border-b border-[#a3c585]/20">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium ${employmentTypeClass}">
                                            ${row.employmentType}
                                        </span>
                                    </td>
                                </tr>
                            `;
                        }).join('')}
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
        notificationManager.show('No data available to generate schedule', 'error');
        return;
    }
    
    // Show loading state
    generateScheduleBtn.disabled = true;
    generateScheduleBtn.innerHTML = `<svg class='inline mr-2 w-5 h-5 animate-spin text-white' fill='none' viewBox='0 0 24 24'><circle class='opacity-25' cx='12' cy='12' r='10' stroke='currentColor' stroke-width='4'></circle><path class='opacity-75' fill='currentColor' d='M4 12a8 8 0 018-8v8z'></path></svg>Generating...`;
    
    // Prepare data for API
    const instructorData = currentOrganizedData.rows.map(row => ({
        name: row.name,
        courseCode: row.courseCode,
        subject: row.subject,
        unit: parseInt(row.unit) || 3,
        dept: row.dept || 'General',
        yearLevel: row.yearLevel || '1st Year',
        block: row.block || 'A',
        employmentType: row.employmentType || 'FULL-TIME'
    }));
    
    // Debug: Log the data being sent to the API
    console.log('=== DATA BEING SENT TO API ===');
    instructorData.forEach((item, index) => {
        console.log(`${index + 1}. ${item.courseCode} (${item.subject}) - ${item.yearLevel} ${item.block} - ${item.name}`);
        
        // Special debug for BAC 8
        if (item.courseCode === 'BAC 8') {
            console.log('🔍 BAC 8 API DATA:', item);
            console.log('🔍 BAC 8 DEPARTMENT FIELD:', item.dept);
            console.log('🔍 BAC 8 YEAR LEVEL:', item.yearLevel);
            console.log('🔍 BAC 8 BLOCK:', item.block);
        }
    });
    console.log('=== END DATA LOG ===');
    
    // Get extracted School Year and Semester from the uploaded file
    const extractedSchoolYear = window.extractedSchoolYear || '2024-2025';
    const extractedSemester = window.extractedSemester || '2nd Semester';
    
    console.log('=== SCHEDULE GENERATION VALUES ===');
    console.log('Extracted School Year:', extractedSchoolYear);
    console.log('Extracted Semester:', extractedSemester);
    console.log('Window extractedSchoolYear:', window.extractedSchoolYear);
    console.log('Window extractedSemester:', window.extractedSemester);
    console.log('=== END SCHEDULE GENERATION VALUES ===');
    
    const requestData = {
        instructorData: instructorData,
        semester: extractedSemester,
        schoolYear: extractedSchoolYear
    };
    
    // Call the API to generate schedule
    fetch('/api/schedule/generate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(requestData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const message = 'Schedule Generated Successfully!';
            notificationManager.show(message, 'success');

            // Store group_id globally for draft saving
            currentScheduleGroupId = data.group_id;

            // Fetch and display the generated schedule
            fetchGeneratedSchedule();

            // Close preview modal and show generated schedule
            reviewModal.classList.add('hidden');
            generatedScheduleModal.classList.remove('hidden');
        } else {
            notificationManager.show(data.message || 'Failed to generate schedule', 'error');
        }
    })
    .catch(error => {
        console.error('Error generating schedule:', error);
        notificationManager.show('An error occurred while generating the schedule', 'error');
    })
    .finally(() => {
        // Reset button
        generateScheduleBtn.disabled = false;
        generateScheduleBtn.textContent = 'Generate Schedule';
    });
}

function fetchGeneratedSchedule() {
    // Get extracted School Year and Semester from the uploaded file
    const extractedSchoolYear = window.extractedSchoolYear || '2024-2025';
    const extractedSemester = window.extractedSemester || '2nd Semester';
    
    fetch(`/api/schedule/get?semester=${encodeURIComponent(extractedSemester)}&schoolYear=${encodeURIComponent(extractedSchoolYear)}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayGeneratedSchedule(data.data, data.department);
        } else {
            notificationManager.show('Failed to fetch generated schedule', 'error');
        }
    })
    .catch(error => {
        console.error('Error fetching schedule:', error);
        notificationManager.show('An error occurred while fetching the schedule', 'error');
    });
}



function displayGeneratedSchedule(scheduleData, department = 'General') {
    // Store original data for reset functionality
    originalScheduleData = JSON.parse(JSON.stringify(scheduleData));
    currentScheduleData = JSON.parse(JSON.stringify(scheduleData));
    // Attach group_id if available
    if (currentScheduleGroupId) {
        currentScheduleData.group_id = currentScheduleGroupId;
    }
    
    // Debug: Log the schedule data structure
    console.log('Schedule data received:', scheduleData);
    console.log('Department received:', department);
    
    // Get extracted School Year and Semester from the uploaded file
    const extractedSchoolYear = window.extractedSchoolYear || '2024-2025';
    const extractedSemester = window.extractedSemester || '2nd Semester';
    
    // Update header information with dynamic department and semester/year
    generatedDepartment.textContent = department.toUpperCase();
    generatedSemester.textContent = `${extractedSemester}, S.Y ${extractedSchoolYear}`;
    generatedDate.textContent = 'AS OF JANUARY 2025 (REVISION: 3)';
    
    // Generate schedule tables
    generatedScheduleContent.innerHTML = '';
    
    // Process the API data structure - now grouped by year level and block
    Object.keys(scheduleData).forEach((yearLevelBlock, sectionIndex) => {
        const schedules = scheduleData[yearLevelBlock];
        if (schedules.length === 0) return;
        
        const sectionDiv = document.createElement('div');
        sectionDiv.className = 'mb-6';
        
        // Section title - now shows "Year Level - Block" format
        const titleDiv = document.createElement('div');
        titleDiv.className = 'bg-green-800 text-white font-bold text-center py-2 px-4 rounded-t-lg text-sm';
        titleDiv.textContent = yearLevelBlock; // e.g., "1st Year - A", "2nd Year - B"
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
        schedules.forEach((schedule, index) => {
            const row = document.createElement('tr');
            row.className = index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
            
            row.innerHTML = `
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 font-medium">
                    <span data-section="${sectionIndex}" data-index="${index}" data-field="subject_code">${schedule.subject_code}</span>
                </td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700">
                    <span data-section="${sectionIndex}" data-index="${index}" data-field="subject_description">${schedule.subject_description}</span>
                </td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 text-center">
                    <span data-section="${sectionIndex}" data-index="${index}" data-field="unit">${schedule.unit}</span>
                </td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700">
                    <span data-section="${sectionIndex}" data-index="${index}" data-field="instructor">${schedule.instructor}</span>
                </td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700 text-center">
                    <span class="editable-field font-medium text-blue-600" data-section="${sectionIndex}" data-index="${index}" data-field="day" data-field-type="dropdown">${schedule.day}</span>
                </td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700 text-center">
                    <span class="editable-field" data-section="${sectionIndex}" data-index="${index}" data-field="time" data-field-type="progressive">
                        ${convertTo12HourFormat(schedule.start_time)}${schedule.end_time ? ' - ' + convertTo12HourFormat(schedule.end_time) : ''}
                    </span>
                </td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 text-center">
                    <span class="editable-field" data-section="${sectionIndex}" data-index="${index}" data-field="room" data-field-type="dropdown">${schedule.room ? schedule.room.room_name : 'N/A'}</span>
                </td>
            `;
            tbody.appendChild(row);
        });
        table.appendChild(tbody);
        
        sectionDiv.appendChild(table);
        
        // Add day abbreviation legend
        const legendDiv = document.createElement('div');
        legendDiv.className = 'mt-2 text-xs text-gray-600 text-center';
        legendDiv.innerHTML = `
            <span class="font-medium">Day Abbreviations:</span> 
            M=Monday, T=Tuesday, W=Wednesday, Th=Thursday, F=Friday, S=Saturday, Su=Sunday
        `;
        sectionDiv.appendChild(legendDiv);
        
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
    // Check if we have a current schedule group ID
    if (!currentScheduleGroupId) {
        notificationManager.show('No schedule available to export. Please generate a schedule first.', 'error');
        return;
    }
    
    // Open export page in new window
    const exportUrl = `/export?group_id=${currentScheduleGroupId}`;
    window.open(exportUrl, '_blank', 'width=1200,height=800,scrollbars=yes,resizable=yes');
});

// Export button in schedule view modal
exportScheduleViewBtn.addEventListener('click', () => {
    // Check if we have a current viewed schedule ID
    if (!currentViewedScheduleId) {
        notificationManager.show('No schedule available to export.', 'error');
        return;
    }
    
    // Open export page in new window
    const exportUrl = `/export?group_id=${currentViewedScheduleId}`;
    window.open(exportUrl, '_blank', 'width=1200,height=800,scrollbars=yes,resizable=yes');
});

// Draft Name Modal Elements
const draftNameModal = document.getElementById('draft-name-modal');
const draftNameInput = document.getElementById('draft-name-input');
const confirmDraftNameBtn = document.getElementById('confirm-draft-name-btn');
const cancelDraftNameBtn = document.getElementById('cancel-draft-name-btn');
const closeDraftNameModal = document.getElementById('close-draft-name-modal');

let draftNameCallback = null;

saveDraftBtn.addEventListener('click', () => {
    draftNameInput.value = '';
    draftNameModal.classList.remove('hidden');
    draftNameInput.focus();
});

function closeDraftModal() {
    draftNameModal.classList.add('hidden');
}

confirmDraftNameBtn.addEventListener('click', async () => {
    const draftName = draftNameInput.value;
    if (!draftName || draftName.trim() === '') {
        notificationManager.show('Draft name is required.', 'error');
        return;
    }
    if (!currentScheduleData || !currentScheduleData.group_id) {
        notificationManager.show('No schedule group found to save as draft.', 'error');
        return;
    }
    try {
        const response = await fetch('/api/drafts/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                group_id: currentScheduleData.group_id,
                draft_name: draftName.trim()
            })
        });
        const result = await response.json();
        if (result.success) {
            notificationManager.show('Draft saved successfully!', 'success');
            closeDraftModal();
        } else {
            notificationManager.show(result.message || 'Failed to save draft.', 'error');
        }
    } catch (error) {
        notificationManager.show('An error occurred while saving the draft.', 'error');
    }
});

cancelDraftNameBtn.addEventListener('click', closeDraftModal);
closeDraftNameModal.addEventListener('click', closeDraftModal);
draftNameInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        confirmDraftNameBtn.click();
    }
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
        const fieldType = field.dataset.fieldType;
        const fieldName = field.dataset.field;
        
        field.style.cursor = 'pointer';
        field.style.textDecoration = 'underline';
        field.style.textDecorationColor = '#3b82f6';
        field.style.textDecorationThickness = '2px';
        
        // Remove contentEditable for all fields - we'll handle editing differently
        field.contentEditable = false;
        
        // Add click handlers based on field type
        field.addEventListener('click', handleFieldClick);
        
        // Add specific handlers for different field types
        if (fieldType === 'dropdown') {
            field.addEventListener('click', handleDropdownClick);
        } else if (fieldType === 'progressive') {
            field.addEventListener('click', handleProgressiveClick);
        }
    });
}

function disableEditMode() {
    const editableFields = document.querySelectorAll('.editable-field');
    editableFields.forEach(field => {
        field.style.cursor = 'default';
        field.style.textDecoration = '';
        field.style.textDecorationColor = '';
        field.style.textDecorationThickness = '';
        field.contentEditable = false;
        
        // Remove all event listeners
        field.removeEventListener('click', handleFieldClick);
        field.removeEventListener('click', handleDropdownClick);
        field.removeEventListener('click', handleProgressiveClick);
    });
    
    // Remove any active dropdowns or progressive editors
    removeActiveDropdowns();
    removeActiveProgressiveEditor();
}

function handleFieldClick(e) {
    if (!isEditMode) return;
    e.stopPropagation();
}

function handleDropdownClick(e) {
    if (!isEditMode) return;
    e.stopPropagation();
    
    const field = e.target;
    const fieldName = field.dataset.field;
    
    // Remove any existing dropdowns
    removeActiveDropdowns();
    
    // Create dropdown based on field type
    if (fieldName === 'day') {
        createDayDropdown(field);
    } else if (fieldName === 'room') {
        createRoomDropdown(field);
    }
}

function handleProgressiveClick(e) {
    if (!isEditMode) return;
    e.stopPropagation();
    
    const field = e.target;
    
    // Remove any existing progressive editors
    removeActiveProgressiveEditor();
    
    createProgressiveTimeEditor(field);
}

function createDayDropdown(field) {
    const days = ['M', 'T', 'W', 'Th', 'F', 'S'];
    const dropdown = document.createElement('div');
    dropdown.className = 'absolute z-50 bg-white border border-gray-300 rounded-md shadow-lg';
    dropdown.style.minWidth = '60px';
    
    days.forEach(day => {
        const option = document.createElement('div');
        option.className = 'px-3 py-2 text-xs cursor-pointer hover:bg-blue-50 border-b border-gray-100 last:border-b-0';
        option.textContent = day;
        option.addEventListener('click', () => {
            field.textContent = day;
            updateScheduleData(field);
            removeActiveDropdowns();
        });
        dropdown.appendChild(option);
    });
    
    // Position dropdown
    const rect = field.getBoundingClientRect();
    dropdown.style.left = rect.left + 'px';
    dropdown.style.top = (rect.bottom + 2) + 'px';
    
    document.body.appendChild(dropdown);
    
    // Close dropdown when clicking outside
    setTimeout(() => {
        document.addEventListener('click', closeDropdownOnOutsideClick);
    }, 0);
}

function createRoomDropdown(field) {
    // Use the existing rooms data from the rooms modal
    if (!window.allRoomsData || window.allRoomsData.length === 0) {
        notificationManager.show('No rooms available. Please add rooms first.', 'error');
        return;
    }
    
    const dropdown = document.createElement('div');
    dropdown.className = 'absolute z-50 bg-white border border-gray-300 rounded-md shadow-lg max-h-40 overflow-y-auto';
    dropdown.style.minWidth = '120px';
    
    window.allRoomsData.forEach(room => {
        const option = document.createElement('div');
        option.className = 'px-3 py-2 text-xs cursor-pointer hover:bg-blue-50 border-b border-gray-100 last:border-b-0';
        option.textContent = room.room_name;
        option.addEventListener('click', () => {
            field.textContent = room.room_name;
            updateScheduleData(field);
            removeActiveDropdowns();
        });
        dropdown.appendChild(option);
    });
    
    // Position dropdown
    const rect = field.getBoundingClientRect();
    dropdown.style.left = rect.left + 'px';
    dropdown.style.top = (rect.bottom + 2) + 'px';
    
    document.body.appendChild(dropdown);
    
    // Close dropdown when clicking outside
    setTimeout(() => {
        document.addEventListener('click', closeDropdownOnOutsideClick);
    }, 0);
}

function createProgressiveTimeEditor(field) {
    const currentTime = field.textContent.trim();
    
    // Create progressive editor container
    const editor = document.createElement('div');
    editor.className = 'absolute z-50 bg-white border border-blue-300 rounded-md shadow-lg p-2';
    editor.style.minWidth = '200px';
    
    // Parse current time (assuming format like "7:00 AM - 10:00 AM")
    const timeMatch = currentTime.match(/(\d{1,2}):(\d{2})\s*(AM|PM)\s*-\s*(\d{1,2}):(\d{2})\s*(AM|PM)/);
    
    let startHour = 7, startMinute = 0, startPeriod = 'AM';
    let endHour = 10, endMinute = 0, endPeriod = 'AM';
    
    if (timeMatch) {
        startHour = parseInt(timeMatch[1]);
        startMinute = parseInt(timeMatch[2]);
        startPeriod = timeMatch[3];
        endHour = parseInt(timeMatch[4]);
        endMinute = parseInt(timeMatch[5]);
        endPeriod = timeMatch[6];
    }
    
    editor.innerHTML = `
        <div class="text-xs text-gray-600 mb-2">Edit Time Range</div>
        <div class="flex items-center space-x-2 mb-2">
            <span class="text-xs">Start:</span>
            <input type="number" min="1" max="12" value="${startHour}" class="w-12 px-1 py-1 text-xs border border-gray-300 rounded" id="start-hour">
            <span class="text-xs">:</span>
            <input type="number" min="0" max="59" value="${startMinute}" class="w-12 px-1 py-1 text-xs border border-gray-300 rounded" id="start-minute">
            <select class="px-1 py-1 text-xs border border-gray-300 rounded" id="start-period">
                <option value="AM" ${startPeriod === 'AM' ? 'selected' : ''}>AM</option>
                <option value="PM" ${startPeriod === 'PM' ? 'selected' : ''}>PM</option>
            </select>
        </div>
        <div class="flex items-center space-x-2 mb-2">
            <span class="text-xs">End:</span>
            <input type="number" min="1" max="12" value="${endHour}" class="w-12 px-1 py-1 text-xs border border-gray-300 rounded" id="end-hour">
            <span class="text-xs">:</span>
            <input type="number" min="0" max="59" value="${endMinute}" class="w-12 px-1 py-1 text-xs border border-gray-300 rounded" id="end-minute">
            <select class="px-1 py-1 text-xs border border-gray-300 rounded" id="end-period">
                <option value="AM" ${endPeriod === 'AM' ? 'selected' : ''}>AM</option>
                <option value="PM" ${endPeriod === 'PM' ? 'selected' : ''}>PM</option>
            </select>
        </div>
        <div class="flex space-x-2">
            <button class="px-3 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600" id="save-time">Save</button>
            <button class="px-3 py-1 text-xs bg-gray-300 text-gray-700 rounded hover:bg-gray-400" id="cancel-time">Cancel</button>
        </div>
    `;
    
    // Position editor
    const rect = field.getBoundingClientRect();
    editor.style.left = rect.left + 'px';
    editor.style.top = (rect.bottom + 2) + 'px';
    
    document.body.appendChild(editor);
    
    // Add event listeners
    editor.querySelector('#save-time').addEventListener('click', () => {
        const startHour = document.getElementById('start-hour').value;
        const startMinute = document.getElementById('start-minute').value;
        const startPeriod = document.getElementById('start-period').value;
        const endHour = document.getElementById('end-hour').value;
        const endMinute = document.getElementById('end-minute').value;
        const endPeriod = document.getElementById('end-period').value;
        
        const newTime = `${startHour}:${startMinute.padStart(2, '0')} ${startPeriod} - ${endHour}:${endMinute.padStart(2, '0')} ${endPeriod}`;
        field.textContent = newTime;
        updateScheduleData(field);
        removeActiveProgressiveEditor();
    });
    
    editor.querySelector('#cancel-time').addEventListener('click', () => {
        removeActiveProgressiveEditor();
    });
    
    // Close editor when clicking outside
    setTimeout(() => {
        document.addEventListener('click', closeProgressiveEditorOnOutsideClick);
    }, 0);
}

function removeActiveDropdowns() {
    const dropdowns = document.querySelectorAll('.absolute.z-50.bg-white.border.border-gray-300.rounded-md.shadow-lg');
    dropdowns.forEach(dropdown => {
        if (dropdown.parentNode) {
            dropdown.parentNode.removeChild(dropdown);
        }
    });
    document.removeEventListener('click', closeDropdownOnOutsideClick);
}

function removeActiveProgressiveEditor() {
    const editors = document.querySelectorAll('.absolute.z-50.bg-white.border.border-blue-300.rounded-md.shadow-lg');
    editors.forEach(editor => {
        if (editor.parentNode) {
            editor.parentNode.removeChild(editor);
        }
    });
    document.removeEventListener('click', closeProgressiveEditorOnOutsideClick);
}

function closeDropdownOnOutsideClick(e) {
    if (!e.target.closest('.absolute.z-50.bg-white.border.border-gray-300.rounded-md.shadow-lg')) {
        removeActiveDropdowns();
    }
}

function closeProgressiveEditorOnOutsideClick(e) {
    if (!e.target.closest('.absolute.z-50.bg-white.border.border-blue-300.rounded-md.shadow-lg')) {
        removeActiveProgressiveEditor();
    }
}

function updateScheduleData(field) {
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
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 flex flex-col">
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
                        <span id="room-count-badge" class="bg-[#a3c585] text-white text-xs font-medium px-2 py-0.5 rounded-full">0</span>
                    </div>
                </div>
                                        <div class="p-2">
                    <div id="rooms-container" class="grid grid-cols-2 auto-rows-min gap-2 relative">
                        <!-- Vertical divider between columns -->
                        <div class="absolute left-1/2 top-0 bottom-0 w-px bg-gray-300 transform -translate-x-1/2"></div>
                        <!-- Loading state -->
                        <div id="rooms-loading" class="col-span-2 flex items-center justify-center py-8">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 animate-spin text-[#a3c585]" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                </svg>
                                <span class="text-gray-600 text-sm">Loading rooms...</span>
                            </div>
                        </div>
                        <!-- Rooms will be dynamically loaded here -->
                    </div>
                </div>
                </div>
                
                <!-- Pagination -->
                <div class="bg-gray-50 px-3 py-2 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-xs text-gray-600">
                            Showing <span id="showing-start">0</span> to <span id="showing-end">0</span> of <span id="total-rooms">0</span> rooms
                        </div>
                        <div class="flex items-center space-x-1">
                            <button id="prev-page" class="px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                Previous
                            </button>
                            <div id="page-buttons-container" class="flex items-center space-x-1">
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
    
    // Load rooms from API after content is loaded
    setTimeout(() => {
        loadRooms();
    }, 100);
};
document.getElementById('drafts-tab').onclick = async function() {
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
                    <div class="flex-1 relative">
                        <input type="text" id="draft-search" placeholder="Search by draft name..." class="w-full px-3 py-1.5 text-xs border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#a3c585] focus:border-transparent">
                        <svg class="absolute right-2 top-1/2 transform -translate-y-1/2 w-3 h-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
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
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Department</label>
                            <select id="draft-department-filter" class="w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-[#a3c585]">
                                <option value="">All Departments</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="Information Technology">Information Technology</option>
                                <option value="Business Administration">Business Administration</option>
                            </select>
                        </div>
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
                    <div class="flex items-center justify-end space-x-2 mt-3 pt-2 border-t border-gray-200">
                        <button type="button" onclick="clearDraftFilters()" class="px-2 py-1 text-xs text-gray-600 hover:text-gray-800 transition-colors">Clear</button>
                        <button type="button" onclick="applyDraftFilters()" class="px-3 py-1 text-xs bg-[#a3c585] text-white rounded hover:bg-[#75975e] transition-colors">Apply</button>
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
                        <span id="draft-count-badge" class="bg-[#a3c585] text-white text-xs font-medium px-2 py-0.5 rounded-full">0</span>
                    </div>
                </div>
                <div class="bg-gray-50 px-3 py-2 border-b border-gray-200">
                    <div class="grid grid-cols-4 gap-2 text-xs font-bold text-gray-700">
                        <div>Draft Name</div>
                        <div>Department</div>
                        <div>Date</div>
                        <div>Action</div>
                    </div>
                </div>
                <div class="p-2">
                    <div id="drafts-container" class="space-y-1"></div>
                </div>
                <div class="bg-gray-50 px-3 py-2 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-xs text-gray-600">
                            Showing <span id="draft-showing-start">0</span> to <span id="draft-showing-end">0</span> of <span id="total-drafts">0</span> drafts
                        </div>
                        <div class="flex items-center space-x-1">
                            <button id="draft-prev-page" class="px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">Previous</button>
                            <div class="flex items-center space-x-1" id="draft-page-buttons"></div>
                            <button id="draft-next-page" class="px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">Next</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    tabModal.classList.remove('hidden');

    // Fetch drafts from backend and render
    try {
        const response = await fetch('/api/drafts');
        const drafts = await response.json();
        renderDrafts(drafts);
    } catch (error) {
        notificationManager.show('Failed to load drafts.', 'error');
    }

    // Initialize search, filter, and pagination after rendering
    setTimeout(() => {
        initializeDraftPagination();
    }, 100);
};

function renderDrafts(drafts) {
    const container = document.getElementById('drafts-container');
    container.innerHTML = '';
    if (!drafts.length) {
        container.innerHTML = `<div class="text-center text-gray-500 py-8">No drafts found.</div>`;
        document.getElementById('draft-count-badge').textContent = '0';
        document.getElementById('draft-showing-start').textContent = '0';
        document.getElementById('draft-showing-end').textContent = '0';
        document.getElementById('total-drafts').textContent = '0';
        return;
    }
    document.getElementById('draft-count-badge').textContent = drafts.length;
    document.getElementById('total-drafts').textContent = drafts.length;
    drafts.forEach(draft => {
        const group = draft.schedule_group || draft.scheduleGroup;
        const department = group ? (group.department || 'N/A') : 'N/A';
        const draftName = draft.draft_name || `Draft #${draft.draft_id}`;
        // Format date as 'Aug 07, 2025'
        let date = '';
        if (draft.created_at) {
            const d = new Date(draft.created_at);
            date = d.toLocaleString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
        }
        const div = document.createElement('div');
        div.className = 'grid grid-cols-4 gap-2 p-2 bg-white rounded-md hover:bg-gray-50 transition-colors border border-gray-100';
        div.innerHTML = `
            <div class="text-xs font-medium text-gray-800">${draftName}</div>
            <div class="text-xs text-gray-600">${department}</div>
            <div class="text-xs text-gray-600">${date}</div>
            <div class="flex space-x-1">
                <button onclick="viewDraft('${draft.draft_id}')" class="px-2 py-1 text-xs bg-[#a3c585] text-white rounded hover:bg-[#75975e] transition-colors">View</button>
                <button onclick="deleteDraft('${draft.draft_id}')" class="px-2 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600 transition-colors">Delete</button>
            </div>
        `;
        container.appendChild(div);
    });
    // Update showing start/end
    document.getElementById('draft-showing-start').textContent = drafts.length > 0 ? 1 : 0;
    document.getElementById('draft-showing-end').textContent = drafts.length;
}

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
                        <span id="history-count" class="bg-[#a3c585] text-white text-xs font-medium px-2 py-0.5 rounded-full">0</span>
                    </div>
                </div>
                
                <!-- Table Header -->
                <div class="bg-gray-50 px-3 py-2 border-b border-gray-200">
                    <div class="grid grid-cols-5 gap-2 text-xs font-bold text-gray-700">
                        <div>Department</div>
                        <div>School Year</div>
                        <div>Semester</div>
                        <div>Date</div>
                        <div>Action</div>
                    </div>
                </div>
                
                <!-- Table Body -->
                <div class="p-2">
                    <div id="history-container" class="space-y-1">
                        <!-- Loading state -->
                        <div id="history-loading" class="text-center py-4">
                            <div class="inline-flex items-center px-4 py-2 text-sm text-gray-500">
                                <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Loading schedules...
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div class="bg-gray-50 px-3 py-2 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-xs text-gray-600">
                            Showing <span id="history-showing-start">0</span> to <span id="history-showing-end">0</span> of <span id="total-history">0</span> schedules
                        </div>
                        <div class="flex items-center space-x-1">
                            <button id="history-prev-page" class="px-2 py-1 text-xs bg-white border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                Previous
                            </button>
                            <div id="history-pagination" class="flex items-center space-x-1">
                                <!-- Pagination buttons will be generated here -->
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
    
    // Load real data from API
    loadHistoryData();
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
                
                // Automatically set building to college for LAB rooms
                const buildingInput = document.getElementById('building');
                const buildingDisplay = document.getElementById('buildingDisplay');
                buildingInput.value = 'college';
                buildingDisplay.textContent = 'College Building';
                buildingDisplay.className = 'text-gray-800';
            } else {
                buildingSelection.classList.remove('hidden');
                roomNameSection.classList.add('hidden');
                roomNamePrefix.classList.add('hidden');
                roomNameInput.style.paddingLeft = '0.75rem';
                roomNameInput.placeholder = 'e.g., Lecture Hall A';
                
                // Reset building selection for regular rooms
                const buildingInput = document.getElementById('building');
                const buildingDisplay = document.getElementById('buildingDisplay');
                buildingInput.value = '';
                buildingDisplay.textContent = 'Select a building';
                buildingDisplay.className = 'text-gray-500';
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
        room_name: roomName,
        capacity: parseInt(formData.get('capacity')),
        is_lab: roomType === 'lab',
        building: roomType === 'lab' ? 'college' : building // Automatically set building for LAB rooms
    };

    // Validate form
    if (!roomData.room_name || !roomData.capacity) {
        notificationManager.show('Please fill in all required fields', 'error');
        return;
    }
    
    // Additional validation for regular rooms
    if (roomType === 'regular' && !building) {
        notificationManager.show('Please select a building for regular rooms', 'error');
        return;
    }

    // Debug: Log the data being sent
    console.log('Sending room data:', roomData);

    // Make API call to store room in database
    fetch('/api/rooms', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify(roomData)
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(errorData => {
                throw new Error(errorData.message || 'Failed to add room');
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.room_id) {
            notificationManager.show('Room added successfully!', 'success');
            closeAddRoomModalFunc();
            // Refresh room list if loadRooms function exists
            if (typeof loadRooms === 'function') {
                loadRooms();
            }
        } else {
            notificationManager.show(data.message || 'Failed to add room', 'error');
        }
    })
    .catch(error => {
        console.error('Error adding room:', error);
        notificationManager.show('An error occurred while adding the room', 'error');
    });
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

// Room management functions
let allRoomsData = [];

// Load rooms from API
async function loadRooms() {
    try {
        console.log('Loading rooms from API...');
        const response = await fetch('/api/rooms/all');
        console.log('Load rooms response status:', response.status);
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error('Load rooms API Error:', errorText);
            throw new Error(`HTTP ${response.status}: ${errorText}`);
        }
        
        const rooms = await response.json();
        console.log('Rooms loaded:', rooms);
        allRoomsData = rooms;
        hideLoadingState();
        
        // Initialize pagination after rooms are loaded
        initializePagination();
        
        // Show first page of rooms
        const totalPages = Math.ceil(rooms.length / roomsPerPage);
        showPage(1, rooms, totalPages);
    } catch (error) {
        console.error('Error loading rooms:', error);
        showErrorState(`Failed to load rooms: ${error.message}`);
    }
}

// Render rooms in the container
function renderRooms(rooms) {
    const container = document.getElementById('rooms-container');
    const divider = container.querySelector('.absolute'); // Keep the vertical divider
    
    // Clear existing rooms but keep the divider and loading state
    const existingRooms = container.querySelectorAll('div:not(.absolute):not(#rooms-loading)');
    existingRooms.forEach(room => room.remove());
    
    // Hide loading state
    const loadingState = document.getElementById('rooms-loading');
    if (loadingState) {
        loadingState.style.display = 'none';
    }
    
    if (rooms.length === 0) {
        const noRoomsDiv = document.createElement('div');
        noRoomsDiv.className = 'col-span-2 flex items-center justify-center py-8';
        noRoomsDiv.innerHTML = `
            <div class="text-center">
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <p class="text-gray-600 text-sm">No rooms found</p>
            </div>
        `;
        container.appendChild(noRoomsDiv);
        return;
    }
    
    // Group rooms by type
    const labRooms = rooms.filter(room => room.is_lab);
    const regularRooms = rooms.filter(room => !room.is_lab);
    
    // Render lab rooms
    labRooms.forEach(room => {
        const roomElement = createRoomElement(room, 'lab');
        container.appendChild(roomElement);
    });
    
    // Render regular rooms
    regularRooms.forEach(room => {
        const roomElement = createRoomElement(room, 'regular');
        container.appendChild(roomElement);
    });
    
    // Update room count badge
    const roomCountBadge = document.getElementById('room-count-badge');
    if (roomCountBadge) {
        roomCountBadge.textContent = rooms.length;
    }
    
    // Note: Pagination info is updated in showPage function, not here
    // This function only renders the rooms for the current page
}

// Create individual room element with hover actions
function createRoomElement(room, type) {
    const roomDiv = document.createElement('div');
    roomDiv.className = 'room-item flex items-center justify-between p-2 bg-gray-50 rounded-md hover:bg-gray-100 transition-colors cursor-pointer group';
    roomDiv.dataset.roomId = room.room_id;
    
    const iconSvg = type === 'lab' ? 
        `<path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>` :
        `<path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>`;
    
    // Format room name and get building name
    const roomName = room.room_name.replace('-', ''); // Remove dash from COL-209 -> COL209
    const buildingName = roomName.startsWith('COL') ? 'College Building' : 
                        roomName.startsWith('ANX') ? 'Annex Building' : 
                        roomName.startsWith('LAB') ? 'College Building' : 'Building';
    
    roomDiv.innerHTML = `
        <div class="flex items-center space-x-3">
            <div class="w-4 h-4 bg-gray-400 rounded-full flex items-center justify-center">
                <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    ${iconSvg}
                </svg>
            </div>
            <div class="flex items-center space-x-2">
                <h4 class="font-medium text-gray-800 text-xs">${roomName}</h4>
                <span class="text-gray-500 text-xs">•</span>
                <p class="text-gray-500 text-xs">${buildingName}</p>
            </div>
        </div>
        <div class="text-right">
            <span class="text-xs font-bold text-gray-800">${room.capacity}</span>
            <p class="text-gray-500 text-xs">cap</p>
        </div>
        <div class="room-actions-overlay">
            <button class="room-action-btn view" onclick="viewRoom(${room.room_id})" title="View Details">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </button>
            <button class="room-action-btn edit" onclick="editRoom(${room.room_id})" title="Edit Room">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </button>
            <button class="room-action-btn delete" onclick="deleteRoom(${room.room_id})" title="Delete Room">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </div>
    `;
    
    return roomDiv;
}

// Hide loading state
function hideLoadingState() {
    const loadingState = document.getElementById('rooms-loading');
    if (loadingState) {
        loadingState.style.display = 'none';
    }
}

// Show error state
function showErrorState(message) {
    const container = document.getElementById('rooms-container');
    const loadingState = document.getElementById('rooms-loading');
    if (loadingState) {
        loadingState.style.display = 'none';
    }
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'col-span-2 flex items-center justify-center py-8';
    errorDiv.innerHTML = `
        <div class="text-center">
            <svg class="w-12 h-12 text-red-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-red-600 text-sm">${message}</p>
            <button onclick="loadRooms()" class="mt-2 px-3 py-1 bg-blue-500 text-white text-xs rounded hover:bg-blue-600 transition-colors">
                Retry
            </button>
        </div>
    `;
    container.appendChild(errorDiv);
}

// Room action functions
async function viewRoom(roomId) {
    const room = allRoomsData.find(r => r.room_id === roomId);
    if (!room) return;
    
    try {
        console.log('Fetching room details for ID:', roomId);
        // Fetch room details with schedules
        const response = await fetch(`/api/rooms/${roomId}`);
        console.log('Response status:', response.status);
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error('API Error:', errorText);
            throw new Error(`HTTP ${response.status}: ${errorText}`);
        }
        
        const roomData = await response.json();
        console.log('Room data received:', roomData);
        
        // Populate view modal
        document.getElementById('view-room-name').textContent = roomData.room_name;
        document.getElementById('view-room-id').textContent = `REG-${roomData.room_id.toString().padStart(3, '0')}`;
        document.getElementById('view-room-capacity').textContent = roomData.capacity;
        document.getElementById('view-room-type').textContent = roomData.is_lab ? 'Lab Room' : 'Regular Room';
        
        // Display schedules
        const schedulesContainer = document.getElementById('view-room-schedules');
        if (roomData.schedules && roomData.schedules.length > 0) {
            schedulesContainer.innerHTML = roomData.schedules.map(schedule => `
                <div class="bg-white border border-gray-200 rounded-lg p-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-800">${schedule.subject || 'N/A'}</h4>
                            <p class="text-sm text-gray-600">${schedule.instructor || 'N/A'}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-800">${schedule.day || 'N/A'}</p>
                            <p class="text-xs text-gray-600">${schedule.start_time || 'N/A'} - ${schedule.end_time || 'N/A'}</p>
                        </div>
                    </div>
                </div>
            `).join('');
        } else {
            schedulesContainer.innerHTML = `
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-gray-600">No schedules associated with this room</p>
                </div>
            `;
        }
        
        // Show modal
        document.getElementById('view-room-modal').classList.remove('hidden');
        
    } catch (error) {
        console.error('Error fetching room details:', error);
        notificationManager.show(`Failed to load room details: ${error.message}`, 'error');
    }
}

// Function to update edit room type selection styling and UI
function updateEditRoomTypeSelection() {
    const editRoomTypeRadios = document.querySelectorAll('input[name="edit-room-type"]');
    const editBuildingSelection = document.getElementById('editBuildingSelection');
    const editRoomNameSection = document.getElementById('editRoomNameSection');
    const editRoomNameInput = document.getElementById('edit-room-name');
    const editRoomNamePrefix = document.getElementById('editRoomNamePrefix');
    
    editRoomTypeRadios.forEach(radio => {
        const div = radio.nextElementSibling;
        if (radio.checked) {
            // Remove all styling first
            editRoomTypeRadios.forEach(r => {
                r.nextElementSibling.classList.remove('border-blue-500', 'bg-blue-50', 'border-green-500', 'bg-green-50');
            });
            
            // Show/hide building selection and room name based on room type
            if (radio.value === 'lab') {
                editBuildingSelection.classList.add('hidden');
                editRoomNameSection.classList.remove('hidden');
                editRoomNamePrefix.classList.remove('hidden');
                editRoomNamePrefix.textContent = 'LAB |';
                editRoomNameInput.style.paddingLeft = '4rem';
                editRoomNameInput.placeholder = 'e.g., 102';
                
                // Automatically set building to college for LAB rooms
                const editBuildingInput = document.getElementById('editBuilding');
                const editBuildingDisplay = document.getElementById('editBuildingDisplay');
                editBuildingInput.value = 'college';
                editBuildingDisplay.textContent = 'College Building';
                editBuildingDisplay.className = 'text-gray-800';
            } else {
                editBuildingSelection.classList.remove('hidden');
                editRoomNameSection.classList.add('hidden');
                editRoomNamePrefix.classList.add('hidden');
                editRoomNameInput.style.paddingLeft = '0.75rem';
                editRoomNameInput.placeholder = 'e.g., Lecture Hall A';
                
                // Reset building selection for regular rooms
                const editBuildingInput = document.getElementById('editBuilding');
                const editBuildingDisplay = document.getElementById('editBuildingDisplay');
                editBuildingInput.value = '';
                editBuildingDisplay.textContent = 'Select a building';
                editBuildingDisplay.className = 'text-gray-500';
            }
            
            // Add styling to selected radio
            if (radio.value === 'lab') {
                div.classList.add('border-blue-500', 'bg-blue-50');
            } else {
                div.classList.add('border-green-500', 'bg-green-50');
            }
        } else {
            div.classList.remove('border-blue-500', 'bg-blue-50', 'border-green-500', 'bg-green-50');
        }
    });
}

// Function to update edit building prefix
function updateEditBuildingPrefix() {
    const editRoomNameSection = document.getElementById('editRoomNameSection');
    const editBuildingInput = document.getElementById('editBuilding');
    const editRoomNameInput = document.getElementById('edit-room-name');
    const editRoomNamePrefix = document.getElementById('editRoomNamePrefix');
    const selectedRoomType = document.querySelector('input[name="edit-room-type"]:checked');
    
    if (selectedRoomType && selectedRoomType.value === 'regular' && editBuildingInput.value) {
        editRoomNameSection.classList.remove('hidden');
        editRoomNamePrefix.classList.remove('hidden');
        editRoomNameInput.style.paddingLeft = '4rem';
        
        if (editBuildingInput.value === 'college') {
            editRoomNamePrefix.textContent = 'COL |';
            editRoomNameInput.placeholder = 'e.g., 101';
        } else if (editBuildingInput.value === 'annex') {
            editRoomNamePrefix.textContent = 'ANX |';
            editRoomNameInput.placeholder = 'e.g., 201';
        }
    } else if (selectedRoomType && selectedRoomType.value === 'regular') {
        editRoomNameSection.classList.add('hidden');
        editRoomNamePrefix.classList.add('hidden');
        editRoomNameInput.style.paddingLeft = '0.75rem';
        editRoomNameInput.placeholder = 'e.g., Lecture Hall A';
    }
}

async function editRoom(roomId) {
    const room = allRoomsData.find(r => r.room_id === roomId);
    if (!room) return;
    
    try {
        console.log('Fetching room details for editing ID:', roomId);
        // Fetch room details for editing
        const response = await fetch(`/api/rooms/${roomId}`);
        console.log('Response status:', response.status);
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error('API Error:', errorText);
            throw new Error(`HTTP ${response.status}: ${errorText}`);
        }
        
        const roomData = await response.json();
        console.log('Room data for editing:', roomData);
        
        // Populate edit form
        document.getElementById('edit-room-id').value = roomData.room_id;
        document.getElementById('edit-room-capacity').value = roomData.capacity;
        
        // Store original room name for success message
        document.getElementById('edit-room-id').dataset.originalName = roomData.room_name;
        
        // Update the modal subtitle with the room name
        document.getElementById('edit-room-subtitle').textContent = `Update ${roomData.room_name}`;
        
        // Parse room name to determine type and building
        const roomName = roomData.room_name;
        let roomType, building, roomNameWithoutPrefix;
        
        if (roomName.startsWith('LAB-')) {
            roomType = 'lab';
            building = 'college';
            roomNameWithoutPrefix = roomName.replace('LAB-', '');
        } else if (roomName.startsWith('COL-')) {
            roomType = 'regular';
            building = 'college';
            roomNameWithoutPrefix = roomName.replace('COL-', '');
        } else if (roomName.startsWith('ANX-')) {
            roomType = 'regular';
            building = 'annex';
            roomNameWithoutPrefix = roomName.replace('ANX-', '');
        } else {
            roomType = 'regular';
            building = '';
            roomNameWithoutPrefix = roomName;
        }
        
        // Set room type radio button
        const labRadio = document.querySelector('input[name="edit-room-type"][value="lab"]');
        const regularRadio = document.querySelector('input[name="edit-room-type"][value="regular"]');
        
        if (roomType === 'lab') {
            labRadio.checked = true;
            labRadio.nextElementSibling.classList.add('border-blue-500', 'bg-blue-50');
            regularRadio.nextElementSibling.classList.remove('border-green-500', 'bg-green-50');
        } else {
            regularRadio.checked = true;
            regularRadio.nextElementSibling.classList.add('border-green-500', 'bg-green-50');
            labRadio.nextElementSibling.classList.remove('border-blue-500', 'bg-blue-50');
        }
        
        // Set building selection
        const editBuildingInput = document.getElementById('editBuilding');
        const editBuildingDisplay = document.getElementById('editBuildingDisplay');
        
        if (building) {
            editBuildingInput.value = building;
            editBuildingDisplay.textContent = building === 'college' ? 'College Building' : 'Annex Building';
            editBuildingDisplay.className = 'text-gray-800';
        } else {
            editBuildingInput.value = '';
            editBuildingDisplay.textContent = 'Select a building';
            editBuildingDisplay.className = 'text-gray-500';
        }
        
        // Set room name without prefix
        document.getElementById('edit-room-name').value = roomNameWithoutPrefix;
        
        // Update UI based on room type
        updateEditRoomTypeSelection();
        
        // Show modal
        document.getElementById('edit-room-modal').classList.remove('hidden');
        
    } catch (error) {
        console.error('Error fetching room details for editing:', error);
        notificationManager.show(`Failed to load room details for editing: ${error.message}`, 'error');
    }
}

async function deleteRoom(roomId) {
    const room = allRoomsData.find(r => r.room_id === roomId);
    if (!room) return;
    
    // Populate delete confirmation modal
    document.getElementById('delete-room-name').textContent = room.room_name;
    document.getElementById('delete-room-modal').classList.remove('hidden');
    
    // Store room ID for confirmation
    document.getElementById('delete-room-modal').dataset.roomId = roomId;
}

// Filter and search state
let filteredRooms = [];
let searchTerm = '';
let activeFilters = {
    roomType: '',
    building: '',
    capacity: ''
};

function initializePagination() {
    const totalPages = Math.ceil(allRoomsData.length / roomsPerPage);

    // Initialize pagination
    updatePageButtons(totalPages);

    // Event listeners for pagination
    document.getElementById('prev-page').addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            const filteredRooms = getVisibleRooms();
            const totalPages = Math.ceil(filteredRooms.length / roomsPerPage);
            showPage(currentPage, filteredRooms, totalPages);
        }
    });

    document.getElementById('next-page').addEventListener('click', () => {
        const filteredRooms = getVisibleRooms();
        const totalPages = Math.ceil(filteredRooms.length / roomsPerPage);
        if (currentPage < totalPages) {
            currentPage++;
            showPage(currentPage, filteredRooms, totalPages);
        }
    });

    // Initialize search and filter functionality
    initializeSearchAndFilters();
}

// Show specific page of rooms
function showPage(page, roomsToShow, totalPages) {
    const startIndex = (page - 1) * roomsPerPage;
    const endIndex = startIndex + roomsPerPage;
    
    // Get the rooms to display for this page
    const pageRooms = roomsToShow.slice(startIndex, endIndex);
    
    // Re-render only the rooms for this page
    renderRooms(pageRooms);
    
    // Update pagination info using helper function
    const start = roomsToShow.length > 0 ? startIndex + 1 : 0;
    const end = Math.min(endIndex, roomsToShow.length);
    updatePaginationInfo(start, end, roomsToShow.length);
    
    // Update page buttons
    updatePageButtons(totalPages);
    
    // Update navigation buttons
    document.getElementById('prev-page').disabled = page === 1;
    document.getElementById('next-page').disabled = page === totalPages;
}

// Helper function to update pagination info display
function updatePaginationInfo(start, end, total) {
    const showingStart = document.getElementById('showing-start');
    const showingEnd = document.getElementById('showing-end');
    const totalRooms = document.getElementById('total-rooms');
    
    if (showingStart && showingEnd && totalRooms) {
        showingStart.textContent = start.toString();
        showingEnd.textContent = end.toString();
        totalRooms.textContent = total.toString();
    }
}

// Helper function to get currently visible rooms
function getVisibleRooms() {
    // Filter rooms based on search term and filters
    const filteredRooms = allRoomsData.filter(room => {
        const roomName = room.room_name.toLowerCase();
        const formattedRoomName = roomName.replace('-', ''); // Remove dash for search
        const roomId = room.room_id.toString();
        const capacity = room.capacity;
        const isLab = room.is_lab;
        
        // Check search term (works with both original and formatted room names)
        const matchesSearch = searchTerm === '' || 
                            roomName.includes(searchTerm) || 
                            formattedRoomName.includes(searchTerm);
        
        // Check room type filter
        let matchesRoomType = true;
        if (activeFilters.roomType) {
            if (activeFilters.roomType === 'lab') {
                matchesRoomType = isLab;
            } else if (activeFilters.roomType === 'regular') {
                matchesRoomType = !isLab;
            }
        }
        
        // Check building filter
        let matchesBuilding = true;
        if (activeFilters.building) {
            if (activeFilters.building === 'college') {
                matchesBuilding = roomName.startsWith('col');
            } else if (activeFilters.building === 'annex') {
                matchesBuilding = roomName.startsWith('anx');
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
        
        return matchesSearch && matchesRoomType && matchesBuilding && matchesCapacity;
    });
    
    return filteredRooms;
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
    
    // Update room count badge to show total count
    const roomCountBadge = document.getElementById('room-count-badge');
    if (roomCountBadge) {
        roomCountBadge.textContent = allRoomsData.length;
    }
    
    // Reset pagination and show first page of all rooms
    const totalPages = Math.ceil(allRoomsData.length / roomsPerPage);
    currentPage = 1;
    
    // Update page buttons
    updatePageButtons(totalPages);
    
    // Show the first page using pagination
    if (allRoomsData.length > 0) {
        showPage(1, allRoomsData, totalPages);
    } else {
        // Show empty state
        renderRooms([]);
        updatePaginationInfo(0, 0, 0);
    }
    
    // Update navigation buttons
    document.getElementById('prev-page').disabled = true;
    document.getElementById('next-page').disabled = totalPages <= 1;
    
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
    const filteredRooms = getVisibleRooms();
    
    // Update room count badge to show filtered count
    const roomCountBadge = document.getElementById('room-count-badge');
    if (roomCountBadge) {
        roomCountBadge.textContent = filteredRooms.length;
    }
    
    // Update pagination for filtered results
    const totalPages = Math.ceil(filteredRooms.length / roomsPerPage);
    currentPage = 1; // Reset to first page when filtering
    
    // Update page buttons
    updatePageButtons(totalPages);
    
    // Show the first page of filtered results using pagination
    if (filteredRooms.length > 0) {
        showPage(1, filteredRooms, totalPages);
    } else {
        // Show empty state
        renderRooms([]);
        updatePaginationInfo(0, 0, 0);
    }
    
    // Update navigation buttons
    document.getElementById('prev-page').disabled = true;
    document.getElementById('next-page').disabled = totalPages <= 1;
}

function updatePageButtons(totalPages) {
    const pageButtonsContainer = document.getElementById('page-buttons-container');
    if (pageButtonsContainer) {
        // Clear existing page buttons
        const existingButtons = pageButtonsContainer.querySelectorAll('.page-btn');
        existingButtons.forEach(btn => btn.remove());
        
        // Create new page buttons
        for (let i = 1; i <= totalPages; i++) {
            const button = document.createElement('button');
            button.className = `page-btn px-2 py-1 text-xs rounded border transition-colors ${i === currentPage ? 'bg-[#a3c585] text-white border-[#a3c585]' : 'bg-white border-gray-300 hover:bg-gray-50'}`;
            button.setAttribute('data-page', i);
            button.textContent = i;
            button.addEventListener('click', () => {
                currentPage = i;
                const filteredRooms = getVisibleRooms();
                showPage(i, filteredRooms, totalPages);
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

// Load history data from API
function loadHistoryData() {
    const historyContainer = document.getElementById('history-container');
    const historyLoading = document.getElementById('history-loading');
    const historyCount = document.getElementById('history-count');
    
    // Show loading state
    historyLoading.style.display = 'block';
    historyContainer.innerHTML = `
        <div id="history-loading" class="text-center py-4">
            <div class="inline-flex items-center px-4 py-2 text-sm text-gray-500">
                <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Loading schedules...
            </div>
        </div>
    `;
    
    // Fetch data from API
    fetch('/api/history')
        .then(response => response.json())
        .then(data => {
            console.log('History data received:', data);
            
            // Hide loading state
            historyLoading.style.display = 'none';
            
            // Update count
            historyCount.textContent = data.total || 0;
            
            // Display data
            if (data.data && data.data.length > 0) {
                displayHistoryData(data.data);
            } else {
                historyContainer.innerHTML = `
                    <div class="text-center py-8 text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="mt-2 text-sm">No schedules found</p>
                    </div>
                `;
            }
            
            // Update pagination info
            updateHistoryPaginationInfo(data.data ? data.data.length : 0, data.total || 0);
        })
        .catch(error => {
            console.error('Error loading history data:', error);
            historyLoading.style.display = 'none';
            historyContainer.innerHTML = `
                <div class="text-center py-8 text-red-500">
                    <svg class="mx-auto h-12 w-12 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <p class="mt-2 text-sm">Error loading schedules</p>
                </div>
            `;
        });
}

// Display history data in the table
function displayHistoryData(schedules) {
    const historyContainer = document.getElementById('history-container');
    
    historyContainer.innerHTML = schedules.map(schedule => `
        <div class="grid grid-cols-5 gap-2 p-2 bg-white rounded-md hover:bg-gray-50 transition-colors border border-gray-100">
            <div class="text-xs font-medium text-gray-800">${schedule.department}</div>
            <div class="text-xs text-gray-600">${schedule.school_year}</div>
            <div class="text-xs text-gray-600">${schedule.semester}</div>
            <div class="text-xs text-gray-600">${schedule.date}</div>
            <div>
                <button onclick="viewSchedule(${schedule.group_id})" class="px-2 py-1 text-xs bg-[#a3c585] text-white rounded hover:bg-[#75975e] transition-colors">
                    View
                </button>
            </div>
        </div>
    `).join('');
}

// Update pagination information
function updateHistoryPaginationInfo(displayed, total) {
    document.getElementById('history-showing-start').textContent = displayed > 0 ? 1 : 0;
    document.getElementById('history-showing-end').textContent = displayed;
    document.getElementById('total-history').textContent = total;
}

function viewSchedule(scheduleId) {
    // Close the history modal first
    tabModal.classList.add('hidden');
    
    // Set the current viewed schedule ID for export functionality
    currentViewedScheduleId = scheduleId;
    
    // Show the schedule view modal
    scheduleViewModal.classList.remove('hidden');
    
    // Load schedule data based on the ID
    loadScheduleData(scheduleId);
}

function loadScheduleData(groupId) {
    // Show loading state
    const scheduleContent = document.getElementById('schedule-content');
    scheduleContent.innerHTML = `
        <div class="text-center py-8">
            <div class="inline-flex items-center px-4 py-2 text-sm text-gray-500">
                <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Loading schedule...
            </div>
        </div>
    `;
    
    // Fetch schedule data from API using group_id
    fetch(`/api/schedule/get-by-group?groupId=${groupId}`)
        .then(response => response.json())
        .then(data => {
            console.log('Schedule data received:', data);
            
            if (data.success && data.data) {
                displayScheduleView(data.data, data.department);
            } else {
                // Show error message
                scheduleContent.innerHTML = `
                    <div class="text-center py-8 text-red-500">
                        <svg class="mx-auto h-12 w-12 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        <p class="mt-2 text-sm">Schedule not found</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading schedule data:', error);
            scheduleContent.innerHTML = `
                <div class="text-center py-8 text-red-500">
                    <svg class="mx-auto h-12 w-12 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <p class="mt-2 text-sm">Error loading schedule</p>
                </div>
            `;
        });
}

// Display schedule view with real data
function displayScheduleView(scheduleData, department) {
    // Update header information
    const scheduleDepartment = document.getElementById('schedule-department');
    const scheduleSemester = document.getElementById('schedule-semester');
    const scheduleDate = document.getElementById('schedule-date');
    const scheduleContent = document.getElementById('schedule-content');
    
    scheduleDepartment.textContent = department.toUpperCase();
    scheduleSemester.textContent = 'Second SEM., S.Y 2024-2025';
    scheduleDate.textContent = 'AS OF JANUARY 2025 (REVISION: 3)';

    // Generate schedule tables
    scheduleContent.innerHTML = '';
    
    // Process the API data structure - grouped by year level and block
    Object.keys(scheduleData).forEach((yearLevelBlock, sectionIndex) => {
        const schedules = scheduleData[yearLevelBlock];
        if (schedules.length === 0) return;
        
        const sectionDiv = document.createElement('div');
        sectionDiv.className = 'mb-4';
        
        // Section title
        const titleDiv = document.createElement('div');
        titleDiv.className = 'bg-green-800 text-white font-bold text-center py-1 px-3 rounded-t-lg text-sm';
        titleDiv.textContent = yearLevelBlock;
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
        schedules.forEach((schedule, index) => {
            const row = document.createElement('tr');
            row.className = index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
            
            row.innerHTML = `
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 font-medium">${schedule.subject_code}</td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700">${schedule.subject_description}</td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 text-center">${schedule.unit}</td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700">${schedule.instructor}</td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700 text-center">${schedule.day}</td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-700 text-center">
                    <span class="editable-field" data-section="${sectionIndex}" data-index="${index}" data-field="time" data-field-type="progressive">
                        ${convertTo12HourFormat(schedule.start_time)}${schedule.end_time ? ' - ' + convertTo12HourFormat(schedule.end_time) : ''}
                    </span>
                </td>
                <td class="border border-gray-300 px-3 py-2 text-xs text-gray-800 text-center">${schedule.room ? schedule.room.room_name : 'N/A'}</td>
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
    
    // Set the current viewed schedule ID for export functionality
    // For drafts, we need to get the group_id from the draft data
    currentViewedScheduleId = draftId; // This will be updated when we load real draft data
    
    // Show the schedule view modal
    scheduleViewModal.classList.remove('hidden');
    
    // Load draft data based on the ID
    loadDraftData(draftId);
}

function loadDraftData(draftId) {
    // Show loading state
    const scheduleContent = document.getElementById('schedule-content');
    scheduleContent.innerHTML = `
        <div class="text-center py-8">
            <div class="inline-flex items-center px-4 py-2 text-sm text-gray-500">
                <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Loading draft...
            </div>
        </div>
    `;
    
    // Fetch draft data from API
    fetch(`/api/drafts/${draftId}`)
        .then(response => response.json())
        .then(data => {
            console.log('Draft data received:', data);
            
            if (data.success && data.groupedSchedules) {
                // Update the current viewed schedule ID for export functionality
                currentViewedScheduleId = data.scheduleGroup.group_id;
                
                // Update header information
                const scheduleDepartment = document.getElementById('schedule-department');
                const scheduleSemester = document.getElementById('schedule-semester');
                const scheduleDate = document.getElementById('schedule-date');
                
                scheduleDepartment.textContent = (data.department || 'General').toUpperCase();
                scheduleSemester.textContent = `${data.scheduleGroup.semester ?? 'N/A'} Semester, S.Y ${data.scheduleGroup.school_year ?? 'N/A'}`;
                scheduleDate.textContent = 'AS OF JANUARY 2025 (REVISION: 3)';
                
                // Display the schedule using the same function as regular schedules
                displayScheduleView(data.groupedSchedules, data.department || 'General');
            } else {
                // Show error message
                scheduleContent.innerHTML = `
                    <div class="text-center py-8 text-red-500">
                        <svg class="mx-auto h-12 w-12 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        <p class="mt-2 text-sm">Draft not found</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading draft data:', error);
            scheduleContent.innerHTML = `
                <div class="text-center py-8 text-red-500">
                    <svg class="mx-auto h-12 w-12 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <p class="mt-2 text-sm">Error loading draft</p>
                </div>
            `;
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
            // Hide the modal first
            deleteModal.classList.add('hidden');
            window.draftToDelete = null;
            
            // Show loading notification
            const loadingNotification = notificationManager.show('Deleting draft...', 'info', 0);
            
            // In a real application, this would send a request to the backend to delete the draft
            console.log('Deleting draft:', draftId);
            
            // Simulate API call
            setTimeout(() => {
                // Remove loading notification
                notificationManager.remove(loadingNotification);
                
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
                    
                    // Show success message
                    notificationManager.show('Draft deleted successfully!', 'success');
                } else {
                    // Show error if draft item not found
                    notificationManager.show('Failed to delete draft', 'error');
                }
                
                // In real implementation, you would make an API call here:
                // fetch(`/api/drafts/${draftId}`, {
                //     method: 'DELETE',
                //     headers: {
                //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                //     }
                // })
                // .then(response => response.json())
                // .then(data => {
                //     notificationManager.remove(loadingNotification);
                //     if (data.success) {
                //         // Remove from DOM and show success
                //         notificationManager.show('Draft deleted successfully!', 'success');
                //     } else {
                //         notificationManager.show(data.message || 'Failed to delete draft', 'error');
                //     }
                // })
                // .catch(error => {
                //     notificationManager.remove(loadingNotification);
                //     notificationManager.show('An error occurred while deleting the draft', 'error');
                // });
            }, 1000);
        }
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
    // Use the notification system instead
    notificationManager.show(message, 'success');
}

// Room modal event handlers
document.addEventListener('DOMContentLoaded', function() {
    // View Room Modal
    const viewRoomModal = document.getElementById('view-room-modal');
    const closeViewRoomModal = document.getElementById('close-view-room-modal');
    const closeViewRoomBtn = document.getElementById('close-view-room-btn');

    closeViewRoomModal.addEventListener('click', () => {
        viewRoomModal.classList.add('hidden');
    });

    closeViewRoomBtn.addEventListener('click', () => {
        viewRoomModal.classList.add('hidden');
    });

    viewRoomModal.addEventListener('click', (e) => {
        if (e.target === viewRoomModal) {
            viewRoomModal.classList.add('hidden');
        }
    });

    // Edit Room Modal
    const editRoomModal = document.getElementById('edit-room-modal');
    const closeEditRoomModal = document.getElementById('close-edit-room-modal');
    const cancelEditRoom = document.getElementById('cancel-edit-room');
    const editRoomForm = document.getElementById('edit-room-form');

    closeEditRoomModal.addEventListener('click', () => {
        editRoomModal.classList.add('hidden');
    });

    cancelEditRoom.addEventListener('click', () => {
        editRoomModal.classList.add('hidden');
    });

    editRoomModal.addEventListener('click', (e) => {
        if (e.target === editRoomModal) {
            editRoomModal.classList.add('hidden');
        }
    });

    // Edit form submission
    editRoomForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(editRoomForm);
        const roomId = formData.get('room_id');
        const roomNameInput = formData.get('room_name');
        const capacity = formData.get('capacity');
        const roomType = document.querySelector('input[name="edit-room-type"]:checked').value;
        const building = document.getElementById('editBuilding').value;
        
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
        
        try {
            const response = await fetch(`/api/rooms/${roomId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({
                    room_name: roomName,
                    capacity: parseInt(capacity),
                    is_lab: roomType === 'lab'
                })
            });
            
            if (response.ok) {
                const updatedRoom = await response.json();
                // Get the original room name from the stored data
                const originalRoomName = document.getElementById('edit-room-id').dataset.originalName;
                notificationManager.show(`Room "${originalRoomName}" updated successfully`, 'success');
                editRoomModal.classList.add('hidden');
                loadRooms(); // Reload the room list
            } else {
                const error = await response.json();
                notificationManager.show(error.message || 'Failed to update room', 'error');
            }
        } catch (error) {
            console.error('Error updating room:', error);
            notificationManager.show('Failed to update room', 'error');
        }
    });

    // Room type radio button styling for edit modal
    const editRoomTypeRadios = document.querySelectorAll('input[name="edit-room-type"]');
    editRoomTypeRadios.forEach(radio => {
        radio.addEventListener('change', updateEditRoomTypeSelection);
    });

    // Handle edit building selection
    const editBuildingButton = document.getElementById('editBuildingButton');
    const editBuildingDropdown = document.getElementById('editBuildingDropdown');
    const editBuildingDisplay = document.getElementById('editBuildingDisplay');
    const editBuildingInput = document.getElementById('editBuilding');
    const editBuildingOptions = document.querySelectorAll('#editBuildingDropdown button');

    // Toggle dropdown
    editBuildingButton.onclick = function(e) {
        e.stopPropagation();
        const isOpen = !editBuildingDropdown.classList.contains('hidden');
        
        if (isOpen) {
            editBuildingDropdown.classList.add('hidden');
            editBuildingButton.querySelector('svg').style.transform = 'rotate(0deg)';
        } else {
            editBuildingDropdown.classList.remove('hidden');
            editBuildingButton.querySelector('svg').style.transform = 'rotate(180deg)';
        }
    };

    // Handle option selection
    editBuildingOptions.forEach(option => {
        option.onclick = function() {
            const value = this.getAttribute('data-value');
            const text = this.textContent;
            
            editBuildingInput.value = value;
            editBuildingDisplay.textContent = text;
            editBuildingDisplay.className = 'text-gray-800';
            
            editBuildingDropdown.classList.add('hidden');
            editBuildingButton.querySelector('svg').style.transform = 'rotate(0deg)';
            
            updateEditBuildingPrefix();
        };
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!editBuildingButton.contains(e.target) && !editBuildingDropdown.contains(e.target)) {
            editBuildingDropdown.classList.add('hidden');
            editBuildingButton.querySelector('svg').style.transform = 'rotate(0deg)';
        }
    });

    // Delete Room Modal
    const deleteRoomModal = document.getElementById('delete-room-modal');
    const cancelDeleteRoom = document.getElementById('cancel-delete-room');
    const confirmDeleteRoom = document.getElementById('confirm-delete-room');

    cancelDeleteRoom.addEventListener('click', () => {
        deleteRoomModal.classList.add('hidden');
    });

    confirmDeleteRoom.addEventListener('click', async () => {
        const roomId = deleteRoomModal.dataset.roomId;
        if (!roomId) return;
        
        try {
            const response = await fetch(`/api/rooms/${roomId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });
            
            if (response.ok) {
                const result = await response.json();
                notificationManager.show(result.message || 'Room deleted successfully', 'error');
                deleteRoomModal.classList.add('hidden');
                loadRooms(); // Reload the room list
            } else {
                const error = await response.json();
                notificationManager.show(error.message || 'Failed to delete room', 'error');
            }
        } catch (error) {
            console.error('Error deleting room:', error);
            notificationManager.show('Failed to delete room', 'error');
        }
    });

    deleteRoomModal.addEventListener('click', (e) => {
        if (e.target === deleteRoomModal) {
            deleteRoomModal.classList.add('hidden');
        }
    });
});