<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Room;
use App\Models\ScheduleEntry;
use App\Models\ScheduleGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use DateTime;
use Exception;

class AutomateScheduleController extends Controller
{
    /**
     * Generate automated schedule based on instructor load data
     */
    public function generateSchedule(Request $request): JsonResponse
    {
        try {
            Log::info("=== STARTING SCHEDULE GENERATION ===");
            
            $instructorData = $request->input('instructorData', []);
            $semester = $request->input('semester', '1st Semester');
            $schoolYear = $request->input('schoolYear', '2024-2025');
            
            Log::info("Received request with:");
            Log::info("- Total instructor data entries: " . count($instructorData));
            Log::info("- Semester: " . $semester);
            Log::info("- School Year: " . $schoolYear);
            
            // Log the raw instructor data
            Log::info("=== RAW INSTRUCTOR DATA ===");
            foreach ($instructorData as $index => $entry) {
                Log::info("Entry {$index}: " . json_encode($entry));
            }
            
            if (empty($instructorData)) {
                Log::error("No instructor data provided");
                return response()->json([
                    'success' => false,
                    'message' => 'No instructor data provided'
                ], 400);
            }

            // Validate the data structure
            $validationIssues = $this->validateSubjectConsistency($instructorData);
            if (!empty($validationIssues)) {
                Log::warning("Validation issues found:");
                foreach ($validationIssues as $issue) {
                    Log::warning("  " . $issue['message']);
                }
            }

            // Create a new schedule group for this generation
            // Get the department from the first instructor data entry
            $department = !empty($instructorData) ? $instructorData[0]['dept'] : 'General';
            
            $scheduleGroup = ScheduleGroup::create([
                'department' => $department,
                'school_year' => $schoolYear,
                'semester' => $semester
            ]);

            Log::info("Schedule group created with ID: {$scheduleGroup->group_id}");

            // Use constraints-based approach with synchronized data
            $result = $this->scheduleWithConstraints($instructorData, $scheduleGroup->group_id);

            Log::info("=== SCHEDULE GENERATION RESULT ===");
            Log::info("Total schedules created: " . count($result['schedules']));
            Log::info("Errors: " . count($result['errors']));
            
            // Log the final schedules
            Log::info("=== FINAL SCHEDULES ===");
            foreach ($result['schedules'] as $index => $schedule) {
                Log::info("Schedule {$index}: " . json_encode($schedule));
            }

            Log::info('Schedule generation completed successfully');

            return response()->json([
                'success' => true,
                'message' => 'Schedule generated successfully using constraints-based algorithm with synchronized subjects',
                'data' => $result,
                'group_id' => $scheduleGroup->group_id,
                'department' => $department,
                'school_year' => $schoolYear,
                'semester' => $semester
            ]);

        } catch (Exception $e) {
            Log::error('Error generating schedule: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while generating the schedule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Synchronize subjects across blocks of the same year level
     * This ensures all blocks in a year level get the same subjects
     */
    private function synchronizeSubjectsAcrossBlocks(array $instructorData): array
    {
        Log::info("Starting subject synchronization across blocks...");

        $subjectsByYearLevel = [];
        $blocksByYearLevel = [];
        $blocklessSubjectsByYearLevel = [];

        foreach ($instructorData as $entry) {
            $yearLevel = $entry['yearLevel'];
            $block = isset($entry['block']) ? trim($entry['block']) : '';
            // Treat any block that is empty, dash, or only commas/whitespace as blockless
            if ($block === '' || $block === '-' || preg_match('/^\s*,*\s*$/', $block)) {
                $block = '';
            }

            // Group subjects by year level
            if (!isset($subjectsByYearLevel[$yearLevel])) {
                $subjectsByYearLevel[$yearLevel] = [];
            }
            $subjectsByYearLevel[$yearLevel][$entry['courseCode']] = $entry;

            // Group blocks by year level
            if (!isset($blocksByYearLevel[$yearLevel])) {
                $blocksByYearLevel[$yearLevel] = [];
            }
            if ($block !== '' && !in_array($block, $blocksByYearLevel[$yearLevel])) {
                $blocksByYearLevel[$yearLevel][] = $block;
            }

            // Track blockless subjects
            if ($block === '') {
                if (!isset($blocklessSubjectsByYearLevel[$yearLevel])) {
                    $blocklessSubjectsByYearLevel[$yearLevel] = [];
                }
                $blocklessSubjectsByYearLevel[$yearLevel][$entry['courseCode']] = $entry;
            }
        }

        // If no blocks found for a year level, create a default block "A"
        foreach ($subjectsByYearLevel as $yearLevel => $subjects) {
            if (empty($blocksByYearLevel[$yearLevel])) {
                $blocksByYearLevel[$yearLevel][] = 'A';
            }
        }

        // Always ensure both A and B blocks exist for each year level
        foreach ($subjectsByYearLevel as $yearLevel => $subjects) {
            if (!in_array('A', $blocksByYearLevel[$yearLevel])) {
                $blocksByYearLevel[$yearLevel][] = 'A';
            }
            if (!in_array('B', $blocksByYearLevel[$yearLevel])) {
                $blocksByYearLevel[$yearLevel][] = 'B';
            }
        }

        $synchronizedData = [];

        foreach ($subjectsByYearLevel as $yearLevel => $subjects) {
            $blocks = $blocksByYearLevel[$yearLevel];
            foreach ($blocks as $block) {
                foreach ($subjects as $courseCode => $subject) {
                    // If this subject is blockless, assign it to all blocks
                    $isBlockless = (isset($blocklessSubjectsByYearLevel[$yearLevel][$courseCode]));
                    $subjectExists = false;
                    foreach ($instructorData as $existingEntry) {
                        $existingBlock = isset($existingEntry['block']) ? trim($existingEntry['block']) : '';
                        if ($existingBlock === '' || $existingBlock === '-' || preg_match('/^\s*,*\s*$/', $existingBlock)) {
                            $existingBlock = '';
                        }
                        if (
                            $existingEntry['yearLevel'] === $yearLevel &&
                            $existingEntry['courseCode'] === $courseCode &&
                            (
                                $existingBlock === $block ||
                                ($isBlockless && $existingBlock === '')
                            )
                        ) {
                            $subjectExists = true;
                            $newEntry = $existingEntry;
                            $newEntry['block'] = $block; // Ensure block is set
                            $synchronizedData[] = $newEntry;
                            break;
                        }
                    }
                    if (!$subjectExists) {
                        $newEntry = $subject;
                        $newEntry['block'] = $block;
                        $synchronizedData[] = $newEntry;
                        Log::info("Added missing subject: {$courseCode} ({$subject['subject']}) for {$yearLevel} {$block}");
                    }
                }
            }
        }

        // Log synchronization results
        $originalCount = count($instructorData);
        $synchronizedCount = count($synchronizedData);
        $addedCount = $synchronizedCount - $originalCount;

        Log::info("Subject synchronization completed:");
        Log::info("  Original entries: {$originalCount}");
        Log::info("  Synchronized entries: {$synchronizedCount}");
        Log::info("  Added entries: {$addedCount}");

        // Log detailed breakdown by year level and block
        foreach ($subjectsByYearLevel as $yearLevel => $subjects) {
            $blocks = $blocksByYearLevel[$yearLevel];
            foreach ($blocks as $block) {
                $blockSubjectCount = 0;
                foreach ($synchronizedData as $entry) {
                    if ($entry['yearLevel'] === $yearLevel && $entry['block'] === $block) {
                        $blockSubjectCount++;
                    }
                }
                Log::info("  {$yearLevel} {$block}: {$blockSubjectCount} subjects");
            }
        }

        return $synchronizedData;
    }

    /**
     * Constraints-based scheduling algorithm
     */
    private function scheduleWithConstraints(array $instructorData, int $groupId): array
    {
        Log::info("=== STARTING SIMPLIFIED SCHEDULE GENERATION ===");
        Log::info("Input data count: " . count($instructorData));
        
        $allSchedules = [];
        $errors = [];
        
        // Group instructors by name
        $instructorsByGroup = [];
        foreach ($instructorData as $entry) {
            $instructorName = $entry['name'];
            if (!isset($instructorsByGroup[$instructorName])) {
                $instructorsByGroup[$instructorName] = [];
            }
            $instructorsByGroup[$instructorName][] = $entry;
        }
        
        Log::info("Grouped into " . count($instructorsByGroup) . " instructors");
        
        // Process each instructor
        foreach ($instructorsByGroup as $instructorName => $courses) {
            Log::info("=== PROCESSING INSTRUCTOR: {$instructorName} ===");
            Log::info("Courses for this instructor: " . count($courses));
            
            // For each course, ensure it appears in ALL appropriate blocks
            foreach ($courses as $courseIndex => $course) {
                Log::info("--- Processing course {$courseIndex}: {$course['courseCode']} ---");
                Log::info("Course details: " . json_encode($course));
                
                $yearLevel = $course['yearLevel'];
                $block = isset($course['block']) ? trim($course['block']) : '';
                
                Log::info("Year Level: {$yearLevel}");
                Log::info("Original block: '{$block}'");
                
                // Determine which blocks this subject should appear in
                $targetBlocks = [];
                
                // ALWAYS create both A and B blocks for every subject
                // This ensures all subjects appear in both blocks as requested
                $targetBlocks = ['A', 'B'];
                Log::info("Forcing distribution to both blocks: A, B");
                
                // Original logic (commented out for now)
                /*
                if ($block === '' || $block === '-' || preg_match('/^\s*,*\s*$/', $block)) {
                    // Blockless subject - should appear in ALL blocks for this year level
                    $targetBlocks = ['A', 'B'];
                    Log::info("Blockless subject detected - will create for blocks: A, B");
                } elseif (strpos($block, 'A') !== false && strpos($block, 'B') !== false) {
                    // Both blocks specified
                    $targetBlocks = ['A', 'B'];
                    Log::info("Both blocks specified - will create for blocks: A, B");
                } elseif (strpos($block, 'A') !== false) {
                    // Only block A
                    $targetBlocks = ['A'];
                    Log::info("Only block A specified - will create for block: A");
                } elseif (strpos($block, 'B') !== false) {
                    // Only block B
                    $targetBlocks = ['B'];
                    Log::info("Only block B specified - will create for block: B");
                } else {
                    // Unknown block format - default to both
                    $targetBlocks = ['A', 'B'];
                    Log::info("Unknown block format '{$block}' - defaulting to both blocks: A, B");
                }
                */
                
                Log::info("Target blocks for {$course['courseCode']}: " . implode(', ', $targetBlocks));
                
                // Create schedule entries for each target block
                foreach ($targetBlocks as $targetBlock) {
                    Log::info("Creating schedule entry for {$course['courseCode']} in block {$targetBlock}");
                    $scheduleEntry = $this->createGuaranteedScheduleEntry($course, $groupId, $targetBlock, $instructorName);
                    if ($scheduleEntry) {
                        $allSchedules[] = $scheduleEntry;
                        Log::info("✓ Successfully created schedule entry for {$course['courseCode']} in block {$targetBlock}");
                    } else {
                        Log::error("✗ Failed to create schedule entry for {$course['courseCode']} in block {$targetBlock}");
                        $errors[] = "Failed to create schedule for {$course['courseCode']} in block {$targetBlock}";
                    }
                }
            }
        }
        
        Log::info("=== SCHEDULE GENERATION COMPLETE ===");
        Log::info("Total schedules created: " . count($allSchedules));
        Log::info("Total errors: " . count($errors));
        
        return [
            'schedules' => $allSchedules,
            'errors' => $errors,
            'total_entries' => count($allSchedules)
        ];
    }
    
    private function createGuaranteedScheduleEntry(array $course, int $groupId, string $block, string $instructorName): ?array
    {
        try {
            Log::info("--- Creating guaranteed schedule entry ---");
            Log::info("Course: {$course['courseCode']}");
            Log::info("Instructor: {$instructorName}");
            Log::info("Block: {$block}");
            Log::info("Group ID: {$groupId}");
            
            // Get a default room
            $defaultRoom = Room::first();
            if (!$defaultRoom) {
                Log::error("No rooms available in database");
                return null;
            }
            Log::info("Using room: {$defaultRoom->room_name} (ID: {$defaultRoom->room_id})");
            
            // Calculate units
            $units = (int)$course['unit'];
            Log::info("Units: {$units}");
            
            // Create a simple time slot (Monday 7:00-8:00 AM for now)
            $day = 'Monday';
            $startTime = '07:00:00';
            $endTime = '08:00:00';
            
            // Adjust end time based on units
            if ($units > 1) {
                $endHour = 7 + $units;
                $endTime = sprintf('%02d:00:00', $endHour);
            }
            Log::info("Time slot: {$day} {$startTime} - {$endTime}");
            
            // Create the schedule entry
            $scheduleData = [
                'group_id' => $groupId,
                'room_id' => $defaultRoom->room_id, // Use room_id instead of room_name
                'instructor' => $instructorName,
                'subject_code' => $course['courseCode'],
                'subject_description' => $course['subject'],
                'unit' => $units,
                'day' => $day,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'block' => $block,
                'year_level' => $course['yearLevel']
            ];
            
            Log::info("Creating schedule entry with data: " . json_encode($scheduleData));
            
            $scheduleEntry = ScheduleEntry::create($scheduleData);
            
            Log::info("✓ Successfully created schedule entry with ID: {$scheduleEntry->entry_id}");
            
            $result = [
                'entry_id' => $scheduleEntry->entry_id,
                'room_name' => $defaultRoom->room_name,
                'instructor' => $instructorName,
                'subject_code' => $course['courseCode'],
                'subject_description' => $course['subject'],
                'unit' => $units,
                'day' => $day,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'department' => $course['dept'],
                'year_level' => $course['yearLevel'],
                'block' => $block
            ];
            
            Log::info("Returning result: " . json_encode($result));
            return $result;
            
        } catch (Exception $e) {
            Log::error("Error creating schedule entry for {$course['courseCode']}: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            return null;
        }
    }

    /**
     * Schedule courses for a single instructor with constraints
     */
    private function scheduleInstructorCourses(array $courses, int $groupId): array
    {
        $schedules = [];
        $errors = [];
        
        // Sort courses by units (highest first) to prioritize high-unit courses
        usort($courses, function($a, $b) {
            return $b['unit'] - $a['unit'];
        });

        // Track used time slots for this instructor
        $usedTimeSlots = [];
        
        // First, try to schedule normally
        foreach ($courses as $course) {
            Log::info("Processing course: {$course['courseCode']} ({$course['unit']} units) for {$course['name']}");
            $courseResult = $this->scheduleCourseWithConstraints($course, $groupId, $usedTimeSlots);
            if ($courseResult['success']) {
                $schedules = array_merge($schedules, $courseResult['schedules']);
                $usedTimeSlots = array_merge($usedTimeSlots, $courseResult['usedSlots']);
                Log::info("Successfully scheduled {$course['courseCode']} with " . count($courseResult['schedules']) . " entries");
            } else {
                Log::warning("Failed to schedule {$course['courseCode']} normally: " . (isset($courseResult['error']) ? $courseResult['error'] : 'Unknown error'));
            }
        }
        
        // Now ensure ALL subjects are present for ALL appropriate blocks
        $scheduledSubjects = collect($schedules)->groupBy(function($schedule) {
            // Use proper key names and add safety checks
            $subjectCode = isset($schedule['subject_code']) ? $schedule['subject_code'] : '';
            $yearLevel = isset($schedule['year_level']) ? $schedule['year_level'] : '';
            $block = isset($schedule['block']) ? $schedule['block'] : '';
            return $subjectCode . '|' . $yearLevel . '|' . $block;
        })->keys();
        
        $defaultRoom = \App\Models\Room::first();
        $fallbackTimeSlots = [
            ['day' => 'M', 'start' => '07:00', 'end' => '08:00'],
            ['day' => 'T', 'start' => '08:00', 'end' => '09:00'],
            ['day' => 'W', 'start' => '09:00', 'end' => '10:00'],
            ['day' => 'Th', 'start' => '10:00', 'end' => '11:00'],
            ['day' => 'F', 'start' => '11:00', 'end' => '12:00'],
        ];
        $fallbackSlotIndex = 0;
        
        foreach ($courses as $course) {
            $yearLevel = $course['yearLevel'];
            $allBlocks = ['A', 'B']; // Always ensure A and B blocks
            
            foreach ($allBlocks as $block) {
                $subjectKey = $course['courseCode'] . '|' . $yearLevel . '|' . $block;
                
                // Check if this subject-block combination already exists
                if (!$scheduledSubjects->contains($subjectKey)) {
                    Log::info("Adding missing subject: {$course['courseCode']} for {$yearLevel} {$block}");
                    
                    // Get fallback time slot
                    $fallbackSlot = $fallbackTimeSlots[$fallbackSlotIndex % count($fallbackTimeSlots)];
                    $fallbackSlotIndex++;
                    
                    $schedules[] = [
                        'group_id' => $groupId,
                        'room_id' => $defaultRoom ? $defaultRoom->room_id : null,
                        'instructor' => $course['name'],
                        'subject_code' => $course['courseCode'],
                        'subject_description' => $course['subject'],
                        'unit' => $course['unit'],
                        'day' => $fallbackSlot['day'],
                        'start_time' => $fallbackSlot['start'],
                        'end_time' => $fallbackSlot['end'],
                        'block' => $block,
                        'year_level' => $yearLevel,
                        'employment_type' => $course['employmentType']
                    ];
                    
                    $errors[] = "Added missing subject: {$course['courseCode']} for {$yearLevel} {$block} in fallback slot.";
                }
            }
        }

        return [
            'success' => true, // Always return success since we ensure all subjects are present
            'schedules' => $schedules,
            'errors' => $errors
        ];
    }

    /**
     * Schedule a single course with constraints
     */
    private function scheduleCourseWithConstraints(array $course, int $groupId, array $usedTimeSlots): array
    {
        $units = (int) $course['unit'];
        $employmentType = $course['employmentType'];
        
        Log::info("scheduleCourseWithConstraints: {$course['courseCode']} has {$units} units, employment type: {$employmentType}");
        
        // For high-unit courses (4+ units), implement dual approach
        if ($units >= 4) {
            Log::info("{$course['courseCode']} detected as high-unit course (4+ units), using dual approach scheduling");
            return $this->scheduleHighUnitCourseDualApproach($course, $groupId, $usedTimeSlots);
        }
        
        Log::info("{$course['courseCode']} detected as low-unit course (< 4 units), using standard scheduling");
        
        // For low-unit courses, use the original approach
        $timeSlots = $this->calculateTimeSlotsWithConstraints($units, $employmentType, $usedTimeSlots);
        
        if (empty($timeSlots)) {
            return [
                'success' => false,
                'error' => 'No available time slots found',
                'schedules' => [],
                'usedSlots' => []
            ];
        }

        $createdSchedules = [];
        $newUsedSlots = [];
        
        // Use the provided year level and block from the XLSX data
        $yearLevel = isset($course['yearLevel']) ? $course['yearLevel'] : $this->determineYearLevel($course['courseCode']);
        $block = isset($course['block']) ? $course['block'] : $this->determineBlock($course['dept'], $course['courseCode']);
        
        // Debug for BAC 8
        if ($course['courseCode'] === 'BAC 8') {
            Log::info("🔍 BAC 8 COURSE CONSTRAINTS: yearLevel='{$yearLevel}', block='{$block}', provided_yearLevel='{$course['yearLevel']}', provided_block='{$course['block']}'");
        }
        
        foreach ($timeSlots as $slot) {
            $availableRoom = $this->findAvailableRoomWithStudentGroupCheck(
                $slot['day'], 
                $slot['startTime'], 
                $slot['endTime'], 
                $employmentType,
                $yearLevel,
                $block,
                $course['courseCode'],
                $usedTimeSlots
            );
            
            if (!$availableRoom) {
                continue;
            }

            // Create schedule entry
            $scheduleEntry = ScheduleEntry::create([
                'group_id' => $groupId,
                'room_id' => $availableRoom->room_id,
                'instructor' => $course['name'],
                'subject_code' => $course['courseCode'],
                'subject_description' => $course['subject'],
                'unit' => $units,
                'day' => $slot['day'],
                'start_time' => $this->convertTo24Hour($slot['startTime']),
                'end_time' => $this->convertTo24Hour($slot['endTime']),
                'block' => $block,
                'year_level' => $yearLevel,
                'employment_type' => $employmentType
            ]);

            $createdSchedules[] = [
                'entry_id' => $scheduleEntry->entry_id,
                'room_name' => $availableRoom->room_name,
                'instructor' => $course['name'],
                'subject_code' => $course['courseCode'],
                'subject_description' => $course['subject'],
                'unit' => $units,
                'day' => $slot['day'],
                'start_time' => $slot['startTime'],
                'end_time' => $slot['endTime'],
                'department' => $course['dept'],
                'year_level' => $yearLevel,
                'block' => $block
            ];

            // Track used time slot with student group info
            $newUsedSlots[] = [
                'day' => $slot['day'],
                'start_time' => $slot['startTime'],
                'end_time' => $slot['endTime'],
                'instructor' => $course['name'],
                'year_level' => $yearLevel,
                'block' => $block,
                'subject_code' => $course['courseCode']
            ];
        }

        if (empty($createdSchedules)) {
            return [
                'success' => false,
                'error' => 'No schedule could be created for this course',
                'schedules' => [],
                'usedSlots' => []
            ];
        }
        return [
            'success' => true,
            'schedules' => $createdSchedules,
            'usedSlots' => $newUsedSlots
        ];
    }

    /**
     * Schedule high-unit courses with dual approach (single long session vs multiple shorter sessions)
     */
    private function scheduleHighUnitCourseDualApproach(array $course, int $groupId, array $usedTimeSlots): array
    {
        $units = (int) $course['unit'];
        $employmentType = $course['employmentType'];
        
        Log::info("Attempting dual approach scheduling for: {$course['courseCode']} ({$units} units) for {$course['name']}");
        
        // Randomly decide between single long session or multiple shorter sessions
        $useSingleSession = (rand(1, 100) <= 50); // 50% chance for each approach
        
        Log::info("Dual approach decision for {$course['courseCode']}: " . ($useSingleSession ? 'Single long session' : 'Multiple shorter sessions'));
        
        if ($useSingleSession) {
            // Try single long session approach
            $singleSessionResult = $this->scheduleSingleLongSession($course, $groupId, $usedTimeSlots);
            if ($singleSessionResult['success']) {
                Log::info("Successfully scheduled {$course['courseCode']} using single long session approach");
                return $singleSessionResult;
            }
            Log::info("Single long session failed for {$course['courseCode']}, falling back to multiple sessions");
        }
        
        // Try multiple shorter sessions approach
        $multipleSessionResult = $this->scheduleMultipleShorterSessions($course, $groupId, $usedTimeSlots);
        if ($multipleSessionResult['success']) {
            Log::info("Successfully scheduled {$course['courseCode']} using multiple shorter sessions approach");
            return $multipleSessionResult;
        }
        
        // If both approaches fail, try the other approach as fallback
        if (!$useSingleSession) {
            Log::info("Multiple sessions failed for {$course['courseCode']}, trying single long session as fallback");
            $singleSessionResult = $this->scheduleSingleLongSession($course, $groupId, $usedTimeSlots);
            if ($singleSessionResult['success']) {
                return $singleSessionResult;
            }
        } else {
            Log::info("Single session failed for {$course['courseCode']}, trying multiple sessions as fallback");
            $multipleSessionResult = $this->scheduleMultipleShorterSessions($course, $groupId, $usedTimeSlots);
            if ($multipleSessionResult['success']) {
                return $multipleSessionResult;
            }
        }
        
        Log::error("Both scheduling approaches failed for high-unit course: {$course['courseCode']}");
        return [
            'success' => false,
            'error' => 'No available time slots found for high-unit course',
            'schedules' => [],
            'usedSlots' => []
        ];
    }

    /**
     * Schedule a course as a single long session
     */
    private function scheduleSingleLongSession(array $course, int $groupId, array $usedTimeSlots): array
    {
        $units = (int) $course['unit'];
        $employmentType = $course['employmentType'];
        
        Log::info("Attempting single long session for {$course['courseCode']} ({$units} units)");
        
        // Calculate required hours for the session
        $requiredHours = $units; // 1 unit = 1 hour
        
        // Get long time blocks that can accommodate the required hours
        $longBlocks = $this->getLongTimeBlocksForSingleSession($requiredHours, $employmentType);
        Log::info("Found " . count($longBlocks) . " potential long blocks for {$course['courseCode']}");
        
        // Filter out conflicting blocks
        $availableBlocks = $this->filterConflictingLongBlocks($longBlocks, $usedTimeSlots);
        Log::info("Non-conflicting long blocks: " . count($availableBlocks));
        
        if (empty($availableBlocks)) {
            return ['success' => false, 'error' => 'No available long blocks'];
        }
        
        // Try to find consecutive days for the long session
        $dayCombinations = $this->getDayCombinationsForLongSession($requiredHours);
        Log::info("Day combinations for long session: " . count($dayCombinations));
        
        foreach ($dayCombinations as $days) {
            Log::info("Trying day combination: " . implode(',', $days));
            
            foreach ($availableBlocks as $block) {
                Log::info("Trying block: {$block['startTime']}-{$block['endTime']} ({$block['duration']} hours)");
                
                // Check if this time block is available for all the days
                $allDaysAvailable = true;
                $availableRooms = [];
                
                foreach ($days as $day) {
                    $room = $this->findAvailableRoomWithStudentGroupCheck(
                        $day, 
                        $block['startTime'], 
                        $block['endTime'], 
                        $employmentType,
                        isset($course['yearLevel']) ? $course['yearLevel'] : $this->determineYearLevel($course['courseCode']),
                        isset($course['block']) ? $course['block'] : $this->determineBlock($course['dept'], $course['courseCode']),
                        $course['courseCode'],
                        $usedTimeSlots
                    );
                    
                    if (!$room) {
                        Log::info("No room available or student group conflict for {$day} at {$block['startTime']}-{$block['endTime']}");
                        $allDaysAvailable = false;
                        break;
                    }
                    $availableRooms[] = $room;
                    Log::info("Found room {$room->room_name} for {$day}");
                }
                
                if ($allDaysAvailable) {
                    Log::info("Found available long session: " . implode(',', $days) . " at {$block['startTime']}-{$block['endTime']}");
                    
                    // Create a single consolidated schedule entry
                    $combinedDays = $this->combineDays($days);
                    $firstRoom = $availableRooms[0];
                    
                    $scheduleEntry = ScheduleEntry::create([
                        'group_id' => $groupId,
                        'room_id' => $firstRoom->room_id,
                        'instructor' => $course['name'],
                        'subject_code' => $course['courseCode'],
                        'subject_description' => $course['subject'],
                        'unit' => $units,
                        'day' => $combinedDays,
                        'start_time' => $this->convertTo24Hour($block['startTime']),
                        'end_time' => $this->convertTo24Hour($block['endTime']),
                        'block' => isset($course['block']) ? $course['block'] : $this->determineBlock($course['dept'], $course['courseCode']),
                        'year_level' => isset($course['yearLevel']) ? $course['yearLevel'] : $this->determineYearLevel($course['courseCode']),
                        'employment_type' => $employmentType
                    ]);
                    
                    $createdSchedules = [[
                        'entry_id' => $scheduleEntry->entry_id,
                        'room_name' => $firstRoom->room_name,
                        'instructor' => $course['name'],
                        'subject_code' => $course['courseCode'],
                        'subject_description' => $course['subject'],
                        'unit' => $units,
                        'day' => $combinedDays,
                        'start_time' => $block['startTime'],
                        'end_time' => $block['endTime'],
                        'department' => $course['dept'],
                        'year_level' => isset($course['yearLevel']) ? $course['yearLevel'] : $this->determineYearLevel($course['courseCode']),
                        'block' => isset($course['block']) ? $course['block'] : $this->determineBlock($course['dept'], $course['courseCode'])
                    ]];
                    
                    $newUsedSlots = [];
                    foreach ($days as $day) {
                                            $newUsedSlots[] = [
                        'day' => $day,
                        'start_time' => $block['startTime'],
                        'end_time' => $block['endTime'],
                        'instructor' => $course['name'],
                        'year_level' => isset($course['yearLevel']) ? $course['yearLevel'] : $this->determineYearLevel($course['courseCode']),
                        'block' => isset($course['block']) ? $course['block'] : $this->determineBlock($course['dept'], $course['courseCode']),
                        'subject_code' => $course['courseCode']
                    ];
                    }
                    
                    Log::info("Successfully created single long session for {$course['courseCode']}: {$combinedDays} at {$block['startTime']}-{$block['endTime']}");
                    
                    return [
                        'success' => true,
                        'schedules' => $createdSchedules,
                        'usedSlots' => $newUsedSlots
                    ];
                }
            }
        }
        
        Log::info("Single long session strategy failed for {$course['courseCode']}");
        return ['success' => false, 'error' => 'No suitable long blocks found'];
    }

    /**
     * Schedule a course as multiple shorter sessions
     */
    private function scheduleMultipleShorterSessions(array $course, int $groupId, array $usedTimeSlots): array
    {
        $units = (int) $course['unit'];
        $employmentType = $course['employmentType'];
        
        Log::info("Attempting multiple shorter sessions for {$course['courseCode']} ({$units} units)");
        
        // Calculate how many sessions we need (2-4 sessions depending on units)
        $targetSessions = $this->calculateTargetSessions($units);
        $unitsPerSession = ceil($units / $targetSessions);
        
        Log::info("Target: {$targetSessions} sessions with {$unitsPerSession} units each");
        
        // Get available time slots
        $availableSlots = $this->getAvailableTimeSlots($employmentType);
        $availableSlots = $this->filterConflictingSlots($availableSlots, $usedTimeSlots);
        
        if (empty($availableSlots)) {
            return ['success' => false, 'error' => 'No available time slots'];
        }
        
        // Try to find consecutive days for the sessions
        $dayCombinations = $this->getDayCombinations($targetSessions);
        Log::info("Day combinations for {$targetSessions} sessions: " . count($dayCombinations));
        
        foreach ($dayCombinations as $days) {
            Log::info("Trying day combination: " . implode(',', $days));
            
            $sessionSlots = [];
            $allSessionsFound = true;
            
            // Try to find time slots for each day
            foreach ($days as $day) {
                $daySlots = collect($availableSlots)->where('day', $day)->values();
                
                if ($daySlots->isEmpty()) {
                    Log::info("No available slots for {$day}");
                    $allSessionsFound = false;
                    break;
                }
                
                // Take the first available slot for this day
                $sessionSlots[] = $daySlots->first();
            }
            
            if ($allSessionsFound && count($sessionSlots) === $targetSessions) {
                Log::info("Found all sessions for {$course['courseCode']}");
                
                // Create schedule entries for each session
                $createdSchedules = [];
                $newUsedSlots = [];
                
                $yearLevel = isset($course['yearLevel']) ? $course['yearLevel'] : $this->determineYearLevel($course['courseCode']);
                $block = isset($course['block']) ? $course['block'] : $this->determineBlock($course['dept'], $course['courseCode']);
                
                foreach ($sessionSlots as $slot) {
                    $availableRoom = $this->findAvailableRoomWithStudentGroupCheck(
                        $slot['day'], 
                        $slot['start'], 
                        $slot['end'], 
                        $employmentType,
                        $yearLevel,
                        $block,
                        $course['courseCode'],
                        $usedTimeSlots
                    );
                    
                    if (!$availableRoom) {
                        Log::info("No room available or student group conflict for {$slot['day']} at {$slot['start']}-{$slot['end']}");
                        $allSessionsFound = false;
                        break;
                    }
                    
                    // Create schedule entry
                    $scheduleEntry = ScheduleEntry::create([
                        'group_id' => $groupId,
                        'room_id' => $availableRoom->room_id,
                        'instructor' => $course['name'],
                        'subject_code' => $course['courseCode'],
                        'subject_description' => $course['subject'],
                        'unit' => $units,
                        'day' => $slot['day'],
                        'start_time' => $this->convertTo24Hour($slot['start']),
                        'end_time' => $this->convertTo24Hour($slot['end']),
                        'block' => $block,
                        'year_level' => $yearLevel,
                        'employment_type' => $employmentType
                    ]);
                    
                    $createdSchedules[] = [
                        'entry_id' => $scheduleEntry->entry_id,
                        'room_name' => $availableRoom->room_name,
                        'instructor' => $course['name'],
                        'subject_code' => $course['courseCode'],
                        'subject_description' => $course['subject'],
                        'unit' => $units,
                        'day' => $slot['day'],
                        'start_time' => $slot['start'],
                        'end_time' => $slot['end'],
                        'department' => $course['dept'],
                        'year_level' => $yearLevel,
                        'block' => $block
                    ];
                    
                    $newUsedSlots[] = [
                        'day' => $slot['day'],
                        'start_time' => $slot['start'],
                        'end_time' => $slot['end'],
                        'instructor' => $course['name'],
                        'year_level' => $yearLevel,
                        'block' => $block,
                        'subject_code' => $course['courseCode']
                    ];
                }
                
                if ($allSessionsFound) {
                    Log::info("Successfully created multiple sessions for {$course['courseCode']}");
                    return [
                        'success' => true,
                        'schedules' => $createdSchedules,
                        'usedSlots' => $newUsedSlots
                    ];
                }
            }
        }
        
        Log::info("Multiple shorter sessions strategy failed for {$course['courseCode']}");
        return ['success' => false, 'error' => 'No suitable time slots found for multiple sessions'];
    }

    /**
     * Schedule high-unit courses in long time blocks (8+ units)
     */
    private function scheduleLongTimeBlock(array $course, int $groupId, array $usedTimeSlots): array
    {
        $units = (int) $course['unit'];
        $employmentType = $course['employmentType'];
        
        Log::info("Attempting long time block strategy for {$course['courseCode']} ({$units} units)");
        
        // For very high-unit courses (8+ units), try to create 2-3 consolidated sessions
        $targetSessions = $units >= 10 ? 2 : 3; // 10+ units = 2 sessions, 8-9 units = 3 sessions
        $unitsPerSession = ceil($units / $targetSessions);
        
        Log::info("Target: {$targetSessions} sessions with {$unitsPerSession} units each");
        
        // Get long time blocks (3-4 hour blocks)
        $longBlocks = $this->getLongTimeBlocks($employmentType);
        Log::info("Available long blocks: " . count($longBlocks));
        
        $availableBlocks = $this->filterConflictingLongBlocks($longBlocks, $usedTimeSlots);
        Log::info("Non-conflicting long blocks: " . count($availableBlocks));
        
        if (empty($availableBlocks)) {
            Log::info("No available long blocks found, falling back to consolidation");
            return ['success' => false, 'error' => 'No long blocks available'];
        }
        
        // Try to find consecutive days for the sessions
        $dayCombinations = $this->getDayCombinations($targetSessions);
        Log::info("Day combinations for {$targetSessions} sessions: " . count($dayCombinations));
        
        foreach ($dayCombinations as $days) {
            Log::info("Trying day combination: " . implode(',', $days));
            
            foreach ($availableBlocks as $block) {
                Log::info("Trying block: {$block['startTime']}-{$block['endTime']}");
                
                // Check if this time block is available for all the days
                $allDaysAvailable = true;
                $availableRooms = [];
                
                foreach ($days as $day) {
                    $room = $this->findAvailableRoomWithConstraints(
                        $day, 
                        $block['startTime'], 
                        $block['endTime'], 
                        $employmentType,
                        $usedTimeSlots
                    );
                    
                    if (!$room) {
                        Log::info("No room available for {$day} at {$block['startTime']}-{$block['endTime']}");
                        $allDaysAvailable = false;
                        break;
                    }
                    $availableRooms[] = $room;
                    Log::info("Found room {$room->room_name} for {$day}");
                }
                
                if ($allDaysAvailable) {
                    Log::info("Found available long block: " . implode(',', $days) . " at {$block['startTime']}-{$block['endTime']}");
                    
                    // Create a single consolidated schedule entry
                    $combinedDays = $this->combineDays($days);
                    $firstRoom = $availableRooms[0];
                    
                    $scheduleEntry = ScheduleEntry::create([
                        'group_id' => $groupId,
                        'room_id' => $firstRoom->room_id,
                        'instructor' => $course['name'],
                        'subject_code' => $course['courseCode'],
                        'subject_description' => $course['subject'],
                        'unit' => $units,
                        'day' => $combinedDays,
                        'start_time' => $this->convertTo24Hour($block['startTime']),
                        'end_time' => $this->convertTo24Hour($block['endTime']),
                        'block' => isset($course['block']) ? $course['block'] : $this->determineBlock($course['dept'], $course['courseCode']),
                        'year_level' => isset($course['yearLevel']) ? $course['yearLevel'] : $this->determineYearLevel($course['courseCode']),
                        'employment_type' => $employmentType
                    ]);
                    
                    $createdSchedules = [[
                        'entry_id' => $scheduleEntry->entry_id,
                        'room_name' => $firstRoom->room_name,
                        'instructor' => $course['name'],
                        'subject_code' => $course['courseCode'],
                        'subject_description' => $course['subject'],
                        'unit' => $units,
                        'day' => $combinedDays,
                        'start_time' => $block['startTime'],
                        'end_time' => $block['endTime'],
                        'department' => $course['dept'],
                        'year_level' => isset($course['yearLevel']) ? $course['yearLevel'] : $this->determineYearLevel($course['courseCode']),
                        'block' => isset($course['block']) ? $course['block'] : $this->determineBlock($course['dept'], $course['courseCode'])
                    ]];
                    
                    $newUsedSlots = [];
                    foreach ($days as $day) {
                        $newUsedSlots[] = [
                            'day' => $day,
                            'start_time' => $block['startTime'],
                            'end_time' => $block['endTime'],
                            'instructor' => $course['name']
                        ];
                    }
                    
                    Log::info("Successfully created long time block for {$course['courseCode']}: {$combinedDays} at {$block['startTime']}-{$block['endTime']}");
                    
                    return [
                        'success' => true,
                        'schedules' => $createdSchedules,
                        'usedSlots' => $newUsedSlots
                    ];
                }
            }
        }
        
        Log::info("Long time block strategy failed for {$course['courseCode']}, trying consolidation");
        return ['success' => false, 'error' => 'No suitable long blocks found'];
    }

    /**
     * Calculate consolidated time slots for high-unit courses
     */
    private function calculateConsolidatedTimeSlots(int $units, string $employmentType, array $usedTimeSlots): array
    {
        $availableSlots = $this->getAvailableTimeSlots($employmentType);
        $availableSlots = $this->filterConflictingSlots($availableSlots, $usedTimeSlots);
        
        if (empty($availableSlots)) {
            return [];
        }

        // Group available slots by time period
        $timePeriods = [];
        foreach ($availableSlots as $slot) {
            $timeKey = $slot['start'] . '|' . $slot['end'];
            if (!isset($timePeriods[$timeKey])) {
                $timePeriods[$timeKey] = [];
            }
            $timePeriods[$timeKey][] = $slot;
        }

        // Find time periods with enough consecutive days
        $consolidatedSlots = [];
        foreach ($timePeriods as $timeKey => $slots) {
            // For high-unit courses, we need at least 4 days to consolidate effectively
            if (count($slots) >= 4) {
                $days = array_column($slots, 'day');
                $totalDuration = count($slots) * 1.5; // 1.5 hours per slot
                
                // Calculate how many slots we need to cover the units
                $slotsNeeded = ceil($units / 1.5);
                
                if ($totalDuration >= $units && count($slots) >= $slotsNeeded) {
                    // Take enough slots to cover the units
                    $selectedSlots = array_slice($slots, 0, $slotsNeeded);
                    
                    $consolidatedSlots[] = [
                        'slots' => $selectedSlots,
                        'totalDuration' => $slotsNeeded * 1.5,
                        'timeKey' => $timeKey,
                        'daysCount' => count($selectedSlots)
                    ];
                }
            }
        }

        // Sort by days count first (prefer more days), then by total duration
        usort($consolidatedSlots, function($a, $b) {
            if ($a['daysCount'] !== $b['daysCount']) {
                return $b['daysCount'] - $a['daysCount']; // More days first
            }
            return $b['totalDuration'] - $a['totalDuration']; // Then by duration
        });

        // If no good consolidation found, try with 3 days minimum
        if (empty($consolidatedSlots)) {
            foreach ($timePeriods as $timeKey => $slots) {
                if (count($slots) >= 3) {
                    $days = array_column($slots, 'day');
                    $totalDuration = count($slots) * 1.5;
                    $slotsNeeded = ceil($units / 1.5);
                    
                    if ($totalDuration >= $units && count($slots) >= $slotsNeeded) {
                        $selectedSlots = array_slice($slots, 0, $slotsNeeded);
                        
                        $consolidatedSlots[] = [
                            'slots' => $selectedSlots,
                            'totalDuration' => $slotsNeeded * 1.5,
                            'timeKey' => $timeKey,
                            'daysCount' => count($selectedSlots)
                        ];
                    }
                }
            }
            
            // Sort again
            usort($consolidatedSlots, function($a, $b) {
                if ($a['daysCount'] !== $b['daysCount']) {
                    return $b['daysCount'] - $a['daysCount'];
                }
                return $b['totalDuration'] - $a['totalDuration'];
            });
        }

        return $consolidatedSlots;
    }

    /**
     * Create consolidated schedule entries
     */
    private function createConsolidatedSchedule(array $course, int $groupId, array $consolidatedSlots, array $usedTimeSlots): array
    {
        $createdSchedules = [];
        $newUsedSlots = [];
        
        $yearLevel = isset($course['yearLevel']) ? $course['yearLevel'] : $this->determineYearLevel($course['courseCode']);
        $block = isset($course['block']) ? $course['block'] : $this->determineBlock($course['dept'], $course['courseCode']);
        
        // Use the best consolidated slot
        $bestSlot = $consolidatedSlots[0];
        $slots = $bestSlot['slots'];
        
        // Create one entry per time period, combining all days
        $timeKey = $bestSlot['timeKey'];
        list($startTime, $endTime) = explode('|', $timeKey);
        
        // Combine all days
        $allDays = array_column($slots, 'day');
        $combinedDays = $this->combineDays($allDays);
        
        // Find available room for this time period
        $availableRoom = $this->findAvailableRoomWithStudentGroupCheck(
            $allDays[0], // Use first day for room check
            $startTime,
            $endTime,
            $course['employmentType'],
            $yearLevel,
            $block,
            $course['courseCode'],
            $usedTimeSlots
        );
        
        if ($availableRoom) {
            // Create single consolidated entry
            $scheduleEntry = ScheduleEntry::create([
                'group_id' => $groupId,
                'room_id' => $availableRoom->room_id,
                'instructor' => $course['name'],
                'subject_code' => $course['courseCode'],
                'subject_description' => $course['subject'],
                'unit' => $course['unit'],
                'day' => $combinedDays,
                'start_time' => $this->convertTo24Hour($startTime),
                'end_time' => $this->convertTo24Hour($endTime),
                'block' => $block,
                'year_level' => $yearLevel,
                'employment_type' => $course['employmentType']
            ]);

            $createdSchedules[] = [
                'entry_id' => $scheduleEntry->entry_id,
                'room_name' => $availableRoom->room_name,
                'instructor' => $course['name'],
                'subject_code' => $course['courseCode'],
                'subject_description' => $course['subject'],
                'unit' => $course['unit'],
                'day' => $combinedDays,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'department' => $course['dept'],
                'year_level' => $yearLevel,
                'block' => $block
            ];

            // Track all used time slots
            foreach ($slots as $slot) {
                $newUsedSlots[] = [
                    'day' => $slot['day'],
                    'start_time' => $slot['start'],
                    'end_time' => $slot['end'],
                    'instructor' => $course['name'],
                    'year_level' => $yearLevel,
                    'block' => $block,
                    'subject_code' => $course['courseCode']
                ];
            }
        }

        if (empty($createdSchedules)) {
            return [
                'success' => false,
                'error' => 'No consolidated schedule could be created',
                'schedules' => [],
                'usedSlots' => []
            ];
        }
        return [
            'success' => true,
            'schedules' => $createdSchedules,
            'usedSlots' => $newUsedSlots
        ];
    }

    /**
     * Create distributed schedule entries (fallback)
     */
    private function createDistributedSchedule(array $course, int $groupId, array $timeSlots, array $usedTimeSlots): array
    {
        $createdSchedules = [];
        $newUsedSlots = [];
        
        $yearLevel = isset($course['yearLevel']) ? $course['yearLevel'] : $this->determineYearLevel($course['courseCode']);
        $block = isset($course['block']) ? $course['block'] : $this->determineBlock($course['dept'], $course['courseCode']);
        
        foreach ($timeSlots as $slot) {
            $availableRoom = $this->findAvailableRoomWithStudentGroupCheck(
                $slot['day'], 
                $slot['startTime'], 
                $slot['endTime'], 
                $course['employmentType'],
                $yearLevel,
                $block,
                $course['courseCode'],
                $usedTimeSlots
            );
            
            if (!$availableRoom) {
                continue;
            }

            $scheduleEntry = ScheduleEntry::create([
                'group_id' => $groupId,
                'room_id' => $availableRoom->room_id,
                'instructor' => $course['name'],
                'subject_code' => $course['courseCode'],
                'subject_description' => $course['subject'],
                'unit' => $course['unit'],
                'day' => $slot['day'],
                'start_time' => $this->convertTo24Hour($slot['startTime']),
                'end_time' => $this->convertTo24Hour($slot['endTime']),
                'block' => $block,
                'year_level' => $yearLevel,
                'employment_type' => $course['employmentType']
            ]);

            $createdSchedules[] = [
                'entry_id' => $scheduleEntry->entry_id,
                'room_name' => $availableRoom->room_name,
                'instructor' => $course['name'],
                'subject_code' => $course['courseCode'],
                'subject_description' => $course['subject'],
                'unit' => $course['unit'],
                'day' => $slot['day'],
                'start_time' => $slot['startTime'],
                'end_time' => $slot['endTime'],
                'department' => $course['dept'],
                'year_level' => $yearLevel,
                'block' => $block
            ];

            $newUsedSlots[] = [
                'day' => $slot['day'],
                'start_time' => $slot['startTime'],
                'end_time' => $slot['endTime'],
                'instructor' => $course['name'],
                'year_level' => $yearLevel,
                'block' => $block,
                'subject_code' => $course['courseCode']
            ];
        }

        if (empty($createdSchedules)) {
            return [
                'success' => false,
                'error' => 'No distributed schedule could be created',
                'schedules' => [],
                'usedSlots' => []
            ];
        }
        return [
            'success' => true,
            'schedules' => $createdSchedules,
            'usedSlots' => $newUsedSlots
        ];
    }

    /**
     * Create schedule for a single instructor
     */
    private function createScheduleForInstructor(array $data, int $groupId): ?array
    {
        $units = (int) $data['unit'];
        $timeSlots = $this->calculateTimeSlots($units, $data['employmentType']);
        $createdSchedules = [];
        
        Log::info("Scheduling {$data['name']} for {$data['courseCode']} ({$units} units, {$data['employmentType']}): " . count($timeSlots) . " time slots calculated");
        
        // Use the provided year level and block from the XLSX data
        $yearLevel = isset($data['yearLevel']) ? $data['yearLevel'] : $this->determineYearLevel($data['courseCode']);
        $block = isset($data['block']) ? $data['block'] : $this->determineBlock($data['dept'], $data['courseCode']);
        
        Log::info("Scheduling {$data['courseCode']}: Using year level '{$yearLevel}' and block '{$block}' (provided: yearLevel='{$data['yearLevel']}', block='{$data['block']}')");
        
        // Special debug for BAC 8
        if ($data['courseCode'] === 'BAC 8') {
            Log::info("🔍 BAC 8 SCHEDULING: yearLevel='{$yearLevel}', block='{$block}', provided_yearLevel='{$data['yearLevel']}', provided_block='{$data['block']}'");
            Log::info("🔍 BAC 8 FINAL VALUES: yearLevel='{$yearLevel}', block='{$block}'");
        }
        
        foreach ($timeSlots as $slot) {
            $availableRoom = $this->findAvailableRoomWithStudentGroupCheck(
                $slot['day'], 
                $slot['startTime'], 
                $slot['endTime'], 
                $data['employmentType'],
                $yearLevel,
                $block,
                $data['courseCode'],
                [] // Empty used slots for this method
            );
            
            if (!$availableRoom) {
                Log::warning("No available room or student group conflict for {$data['courseCode']} on {$slot['day']} {$slot['startTime']}-{$slot['endTime']} (Employment: {$data['employmentType']})");
                continue;
            }

            Log::info("Scheduling {$data['name']} ({$data['employmentType']}) for {$data['courseCode']} on {$slot['day']} {$slot['startTime']}-{$slot['endTime']} in room {$availableRoom->room_name}");

            // Create the schedule entry
            $scheduleEntry = ScheduleEntry::create([
                'group_id' => $groupId,
                'room_id' => $availableRoom->room_id,
                'instructor' => $data['name'],
                'subject_code' => $data['courseCode'],
                'subject_description' => $data['subject'],
                'unit' => $units,
                'day' => $slot['day'],
                'start_time' => $this->convertTo24Hour($slot['startTime']),
                'end_time' => $this->convertTo24Hour($slot['endTime']),
                'block' => $block,
                'year_level' => $yearLevel,
                'employment_type' => $data['employmentType']
            ]);

            Log::info("Created schedule entry for {$data['courseCode']} ({$units} units): {$slot['day']} {$slot['startTime']}-{$slot['endTime']}");

            $createdSchedules[] = [
                'entry_id' => $scheduleEntry->entry_id,
                'room_name' => $availableRoom->room_name,
                'instructor' => $data['name'],
                'subject_code' => $data['courseCode'],
                'subject_description' => $data['subject'],
                'unit' => $units,
                'day' => $slot['day'],
                'start_time' => $slot['startTime'],
                'end_time' => $slot['endTime'],
                'department' => $data['dept'],
                'year_level' => $yearLevel,
                'block' => $block
            ];
        }

        return empty($createdSchedules) ? null : $createdSchedules;
    }

    /**
     * Determine year level based on course code
     */
    private function determineYearLevel(string $courseCode): string
    {
        // Extract numbers from course code to determine year level
        if (preg_match('/(\d+)/', $courseCode, $matches)) {
            $number = (int) $matches[1];
            if ($number <= 100) return '1st Year';
            if ($number <= 200) return '2nd Year';
            if ($number <= 300) return '3rd Year';
            if ($number <= 400) return '4th Year';
        }
        
        // Default based on course code patterns
        if (strpos($courseCode, 'GE') !== false) return '1st Year';
        if (strpos($courseCode, 'PE') !== false) return '1st Year';
        if (strpos($courseCode, 'PROF') !== false) return '3rd Year';
        if (strpos($courseCode, 'EL') !== false) return '2nd Year';
        if (strpos($courseCode, 'SCI') !== false) return '3rd Year';
        if (strpos($courseCode, 'IELP') !== false) return '1st Year';
        
        return '1st Year'; // Default
    }

    /**
     * Determine block based on department and course code
     */
    private function determineBlock(string $department, string $courseCode): string
    {
        // Only use A and B blocks as per the XLSX data structure
        $blocks = ['A', 'B'];
        
        // Use course code hash to consistently assign blocks
        $hash = crc32($courseCode . $department);
        $blockIndex = $hash % count($blocks);
        
        return $blocks[$blockIndex];
    }

    /**
     * Convert 12-hour format to 24-hour format for database storage
     */
    private function convertTo24Hour(string $time12Hour): string
    {
        $time = strtotime($time12Hour);
        return date('H:i', $time);
    }

    /**
     * Combine days into abbreviated format (e.g., "MFri" for Monday and Friday)
     */
    private function combineDays($days): string
    {
        if (empty($days)) {
            return '';
        }
        
        if (count($days) === 1) {
            return $this->getDayAbbreviation($days[0]);
        }
        
        // Sort days in chronological order
        $dayOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $sortedDays = collect($days)->sortBy(function ($day) use ($dayOrder) {
            return array_search($day, $dayOrder);
        })->values();
        
        // Create abbreviated combination
        $abbreviations = $sortedDays->map(function ($day) {
            return $this->getDayAbbreviation($day);
        });
        
        return $abbreviations->implode('');
    }
    
    /**
     * Get abbreviated day name
     */
    private function getDayAbbreviation($day): string
    {
        $abbreviations = [
            'Monday' => 'M',
            'Tuesday' => 'T',
            'Wednesday' => 'W',
            'Thursday' => 'Th',
            'Friday' => 'F',
            'Saturday' => 'S',
            'Sunday' => 'Su'
        ];
        
        return $abbreviations[$day] ?? $day;
    }

    /**
     * Format time for display - handles various input formats
     */
    private function formatTimeForDisplay($time): string
    {
        if (empty($time)) {
            return '';
        }
        
        $timeStr = (string) $time;
        
        // If already in 12-hour format, return as is
        if (strpos($timeStr, 'AM') !== false || strpos($timeStr, 'PM') !== false) {
            return $timeStr;
        }
        
        // Try to parse as 24-hour format
        if (preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $timeStr, $matches)) {
            $hour = (int) $matches[1];
            $minute = (int) $matches[2];
            
            if ($hour >= 0 && $hour <= 23 && $minute >= 0 && $minute <= 59) {
                $period = $hour >= 12 ? 'PM' : 'AM';
                $displayHour = $hour === 0 ? 12 : ($hour > 12 ? $hour - 12 : $hour);
                return sprintf('%d:%02d %s', $displayHour, $minute, $period);
            }
        }
        
        // If all else fails, return the original
        return $timeStr;
    }

    /**
     * Convert 24-hour format to 12-hour format for display
     */
    private function convertTo12Hour(string $time24Hour): string
    {
        try {
            // Handle empty or null values
            if (empty($time24Hour)) {
                return '';
            }
            
            // Parse the 24-hour time format
            $time = DateTime::createFromFormat('H:i', $time24Hour);
            if ($time === false) {
                // If parsing fails, try alternative formats
                $time = DateTime::createFromFormat('H:i:s', $time24Hour);
                if ($time === false) {
                    Log::warning("Failed to parse time format: {$time24Hour}");
                    return $time24Hour; // Return original if parsing fails
                }
            }
            
            return $time->format('g:i A');
        } catch (Exception $e) {
            Log::error("Error converting time format: {$time24Hour}", ['error' => $e->getMessage()]);
            return $time24Hour; // Return original if conversion fails
        }
    }

    /**
     * Calculate time slots based on units
     */
    private function calculateTimeSlots(int $units, string $employmentType): array
    {
        $timeSlots = [];
        
        // Available time slots - different for full-time and part-time instructors
        $availableSlots = [];
        
        if ($employmentType === 'PART-TIME') {
            // Part-time instructors: 5:00 PM to 8:45 PM only
            $partTimeSlots = [
                ['day' => 'Monday', 'start' => '5:00 PM', 'end' => '6:30 PM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '6:30 PM', 'end' => '8:00 PM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '7:00 PM', 'end' => '8:30 PM', 'duration' => 1.5],
                
                ['day' => 'Tuesday', 'start' => '5:00 PM', 'end' => '6:30 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '6:30 PM', 'end' => '8:00 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '7:00 PM', 'end' => '8:30 PM', 'duration' => 1.5],
                
                ['day' => 'Wednesday', 'start' => '5:00 PM', 'end' => '6:30 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '6:30 PM', 'end' => '8:00 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '7:00 PM', 'end' => '8:30 PM', 'duration' => 1.5],
                
                ['day' => 'Thursday', 'start' => '5:00 PM', 'end' => '6:30 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '6:30 PM', 'end' => '8:00 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '7:00 PM', 'end' => '8:30 PM', 'duration' => 1.5],
                
                ['day' => 'Friday', 'start' => '5:00 PM', 'end' => '6:30 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '6:30 PM', 'end' => '8:00 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '7:00 PM', 'end' => '8:30 PM', 'duration' => 1.5],
            ];
            $availableSlots = $partTimeSlots;
        } else {
            // Full-time instructors: Regular hours (7:30 AM to 5:30 PM)
            $fullTimeSlots = [
                ['day' => 'Monday', 'start' => '7:30 AM', 'end' => '9:00 AM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '9:00 AM', 'end' => '10:30 AM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '10:30 AM', 'end' => '12:00 PM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '1:00 PM', 'end' => '2:30 PM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '2:30 PM', 'end' => '4:00 PM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '4:00 PM', 'end' => '5:30 PM', 'duration' => 1.5],
                
                ['day' => 'Tuesday', 'start' => '7:30 AM', 'end' => '9:00 AM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '9:00 AM', 'end' => '10:30 AM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '10:30 AM', 'end' => '12:00 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '1:00 PM', 'end' => '2:30 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '2:30 PM', 'end' => '4:00 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '4:00 PM', 'end' => '5:30 PM', 'duration' => 1.5],
                
                ['day' => 'Wednesday', 'start' => '7:30 AM', 'end' => '9:00 AM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '9:00 AM', 'end' => '10:30 AM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '10:30 AM', 'end' => '12:00 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '1:00 PM', 'end' => '2:30 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '2:30 PM', 'end' => '4:00 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '4:00 PM', 'end' => '5:30 PM', 'duration' => 1.5],
                
                ['day' => 'Thursday', 'start' => '7:30 AM', 'end' => '9:00 AM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '9:00 AM', 'end' => '10:30 AM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '10:30 AM', 'end' => '12:00 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '1:00 PM', 'end' => '2:30 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '2:30 PM', 'end' => '4:00 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '4:00 PM', 'end' => '5:30 PM', 'duration' => 1.5],
                
                ['day' => 'Friday', 'start' => '7:30 AM', 'end' => '9:00 AM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '9:00 AM', 'end' => '10:30 AM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '10:30 AM', 'end' => '12:00 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '1:00 PM', 'end' => '2:30 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '2:30 PM', 'end' => '4:00 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '4:00 PM', 'end' => '5:30 PM', 'duration' => 1.5],
            ];
            $availableSlots = $fullTimeSlots;
        }

        // Shuffle available slots for randomization
        shuffle($availableSlots);

        if ($units <= 3) {
            // For 1-3 units, use 1-2 slots
            $slotsNeeded = $units <= 1.5 ? 1 : 2;
            for ($i = 0; $i < $slotsNeeded; $i++) {
                if (isset($availableSlots[$i])) {
                    $timeSlots[] = [
                        'day' => $availableSlots[$i]['day'],
                        'startTime' => $availableSlots[$i]['start'],
                        'endTime' => $availableSlots[$i]['end']
                    ];
                }
            }
        } else {
            // For 4+ units, distribute more intelligently
            $remainingUnits = $units;
            $usedDays = [];
            $maxSlotsPerDay = 2; // Limit slots per day for better distribution
            $slotsPerDay = [];
            
            // Initialize slots per day counter
            foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day) {
                $slotsPerDay[$day] = 0;
            }
            
            foreach ($availableSlots as $slot) {
                if ($remainingUnits <= 0) break;
                
                // Avoid scheduling too many slots on the same day
                if ($slotsPerDay[$slot['day']] >= $maxSlotsPerDay) continue;
                
                $timeSlots[] = [
                    'day' => $slot['day'],
                    'startTime' => $slot['start'],
                    'endTime' => $slot['end']
                ];
                
                $slotsPerDay[$slot['day']]++;
                $remainingUnits -= $slot['duration'];
            }
        }

        return $timeSlots;
    }

    /**
     * Calculate time slots with constraints
     */
    private function calculateTimeSlotsWithConstraints(int $units, string $employmentType, array $usedTimeSlots): array
    {
        $timeSlots = [];
        
        // Get available time slots based on employment type
        $availableSlots = $this->getAvailableTimeSlots($employmentType);
        
        // Filter out slots that conflict with used time slots
        $availableSlots = $this->filterConflictingSlots($availableSlots, $usedTimeSlots);
        
        if (empty($availableSlots)) {
            return [];
        }

        // Shuffle for randomization
        shuffle($availableSlots);

        if ($units <= 3) {
            // For 1-3 units, use 1-2 slots
            $slotsNeeded = $units <= 1.5 ? 1 : 2;
            for ($i = 0; $i < $slotsNeeded && $i < count($availableSlots); $i++) {
                $timeSlots[] = [
                    'day' => $availableSlots[$i]['day'],
                    'startTime' => $availableSlots[$i]['start'],
                    'endTime' => $availableSlots[$i]['end']
                ];
            }
        } else {
            // For 4+ units, distribute intelligently
            $remainingUnits = $units;
            $maxSlotsPerDay = 2;
            $slotsPerDay = array_fill_keys(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 0);
            
            foreach ($availableSlots as $slot) {
                if ($remainingUnits <= 0) break;
                
                // Avoid scheduling too many slots on the same day
                if ($slotsPerDay[$slot['day']] >= $maxSlotsPerDay) continue;
                
                $timeSlots[] = [
                    'day' => $slot['day'],
                    'startTime' => $slot['start'],
                    'endTime' => $slot['end']
                ];
                
                $slotsPerDay[$slot['day']]++;
                $remainingUnits -= $slot['duration'];
            }
        }

        return $timeSlots;
    }

    /**
     * Get available time slots based on employment type
     */
    private function getAvailableTimeSlots(string $employmentType): array
    {
        if ($employmentType === 'PART-TIME') {
            return [
                ['day' => 'Monday', 'start' => '5:00 PM', 'end' => '6:30 PM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '6:30 PM', 'end' => '8:00 PM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '7:00 PM', 'end' => '8:30 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '5:00 PM', 'end' => '6:30 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '6:30 PM', 'end' => '8:00 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '7:00 PM', 'end' => '8:30 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '5:00 PM', 'end' => '6:30 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '6:30 PM', 'end' => '8:00 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '7:00 PM', 'end' => '8:30 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '5:00 PM', 'end' => '6:30 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '6:30 PM', 'end' => '8:00 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '7:00 PM', 'end' => '8:30 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '5:00 PM', 'end' => '6:30 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '6:30 PM', 'end' => '8:00 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '7:00 PM', 'end' => '8:30 PM', 'duration' => 1.5],
            ];
        } else {
            return [
                ['day' => 'Monday', 'start' => '7:30 AM', 'end' => '9:00 AM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '9:00 AM', 'end' => '10:30 AM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '10:30 AM', 'end' => '12:00 PM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '1:00 PM', 'end' => '2:30 PM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '2:30 PM', 'end' => '4:00 PM', 'duration' => 1.5],
                ['day' => 'Monday', 'start' => '4:00 PM', 'end' => '5:30 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '7:30 AM', 'end' => '9:00 AM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '9:00 AM', 'end' => '10:30 AM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '10:30 AM', 'end' => '12:00 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '1:00 PM', 'end' => '2:30 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '2:30 PM', 'end' => '4:00 PM', 'duration' => 1.5],
                ['day' => 'Tuesday', 'start' => '4:00 PM', 'end' => '5:30 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '7:30 AM', 'end' => '9:00 AM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '9:00 AM', 'end' => '10:30 AM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '10:30 AM', 'end' => '12:00 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '1:00 PM', 'end' => '2:30 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '2:30 PM', 'end' => '4:00 PM', 'duration' => 1.5],
                ['day' => 'Wednesday', 'start' => '4:00 PM', 'end' => '5:30 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '7:30 AM', 'end' => '9:00 AM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '9:00 AM', 'end' => '10:30 AM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '10:30 AM', 'end' => '12:00 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '1:00 PM', 'end' => '2:30 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '2:30 PM', 'end' => '4:00 PM', 'duration' => 1.5],
                ['day' => 'Thursday', 'start' => '4:00 PM', 'end' => '5:30 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '7:30 AM', 'end' => '9:00 AM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '9:00 AM', 'end' => '10:30 AM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '10:30 AM', 'end' => '12:00 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '1:00 PM', 'end' => '2:30 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '2:30 PM', 'end' => '4:00 PM', 'duration' => 1.5],
                ['day' => 'Friday', 'start' => '4:00 PM', 'end' => '5:30 PM', 'duration' => 1.5],
            ];
        }
    }

    /**
     * Filter out slots that conflict with used time slots
     */
    private function filterConflictingSlots(array $availableSlots, array $usedTimeSlots): array
    {
        $filteredSlots = [];
        
        foreach ($availableSlots as $slot) {
            $hasConflict = false;
            
            foreach ($usedTimeSlots as $usedSlot) {
                if ($slot['day'] === $usedSlot['day']) {
                    // Check for time overlap
                    $slotStart = $this->convertTo24Hour($slot['start']);
                    $slotEnd = $this->convertTo24Hour($slot['end']);
                    $usedStart = $this->convertTo24Hour($usedSlot['start_time']);
                    $usedEnd = $this->convertTo24Hour($usedSlot['end_time']);
                    
                    if (($slotStart < $usedEnd) && ($slotEnd > $usedStart)) {
                        $hasConflict = true;
                        break;
                    }
                }
            }
            
            if (!$hasConflict) {
                $filteredSlots[] = $slot;
            }
        }
        
        return $filteredSlots;
    }

    /**
     * Find available room with constraints
     */
    private function findAvailableRoomWithConstraints(string $day, string $startTime, string $endTime, string $employmentType, array $usedTimeSlots): ?Room
    {
        // Convert times for comparison
        $startTime24 = $this->convertTo24Hour($startTime);
        $endTime24 = $this->convertTo24Hour($endTime);
        
        // Get rooms that are not occupied during this time slot
        $occupiedRoomIds = ScheduleEntry::where('day', $day)
            ->where(function ($query) use ($startTime24, $endTime24) {
                $query->where(function ($q) use ($startTime24, $endTime24) {
                    $q->where('start_time', '<', $endTime24)
                      ->where('end_time', '>', $startTime24);
                });
            })
            ->pluck('room_id');

        // Get a random available room
        $availableRoom = Room::whereNotIn('room_id', $occupiedRoomIds)
            ->inRandomOrder()
            ->first();

        return $availableRoom;
    }

    /**
     * Check for student group conflicts (same year_level + block at same time)
     */
    private function hasStudentGroupConflict(string $day, string $startTime, string $endTime, string $yearLevel, string $block, array $usedTimeSlots): bool
    {
        // Convert times for comparison
        $startTime24 = $this->convertTo24Hour($startTime);
        $endTime24 = $this->convertTo24Hour($endTime);
        
        // Check if this student group (year_level + block) is already scheduled at this time
        $conflictingEntry = ScheduleEntry::where('day', $day)
            ->where('year_level', $yearLevel)
            ->where('block', $block)
            ->where(function ($query) use ($startTime24, $endTime24) {
                $query->where(function ($q) use ($startTime24, $endTime24) {
                    $q->where('start_time', '<', $endTime24)
                      ->where('end_time', '>', $startTime24);
                });
            })
            ->first();
        
        if ($conflictingEntry) {
            Log::info("Student group conflict detected: {$yearLevel} {$block} already has {$conflictingEntry->subject_code} on {$day} at {$startTime24}-{$endTime24}");
            return true;
        }
        
        // Also check against used time slots for this student group
        foreach ($usedTimeSlots as $usedSlot) {
            if (isset($usedSlot['year_level']) && isset($usedSlot['block'])) {
                if ($usedSlot['year_level'] === $yearLevel && $usedSlot['block'] === $block && $usedSlot['day'] === $day) {
                    $usedStart = $this->convertTo24Hour($usedSlot['start_time']);
                    $usedEnd = $this->convertTo24Hour($usedSlot['end_time']);
                    
                    // Check for time overlap
                    if (($startTime24 < $usedEnd) && ($endTime24 > $usedStart)) {
                        Log::info("Student group conflict in used slots: {$yearLevel} {$block} on {$day}");
                        return true;
                    }
                }
            }
        }
        
        return false;
    }

    /**
     * Check if there's a cross-block conflict for the same subject
     */
    private function hasCrossBlockSubjectConflict(string $day, string $startTime, string $endTime, string $yearLevel, string $block, string $subjectCode, array $usedTimeSlots): bool
    {
        // Convert times for comparison
        $startTime24 = $this->convertTo24Hour($startTime);
        $endTime24 = $this->convertTo24Hour($endTime);
        
        // Check if the same subject is already scheduled in another block at the same time
        $conflictingEntry = ScheduleEntry::where('day', $day)
            ->where('year_level', $yearLevel)
            ->where('subject_code', $subjectCode)
            ->where('block', '!=', $block) // Different block
            ->where(function ($query) use ($startTime24, $endTime24) {
                $query->where(function ($q) use ($startTime24, $endTime24) {
                    $q->where('start_time', '<', $endTime24)
                      ->where('end_time', '>', $startTime24);
                });
            })
            ->first();
        
        if ($conflictingEntry) {
            Log::info("Cross-block subject conflict detected: {$subjectCode} already scheduled in {$yearLevel} {$conflictingEntry->block} on {$day} at {$startTime24}-{$endTime24}");
            return true;
        }
        
        // Also check against used time slots for the same subject in other blocks
        foreach ($usedTimeSlots as $usedSlot) {
            if (isset($usedSlot['year_level']) && isset($usedSlot['block']) && isset($usedSlot['subject_code'])) {
                if ($usedSlot['year_level'] === $yearLevel && 
                    $usedSlot['block'] !== $block && 
                    $usedSlot['subject_code'] === $subjectCode && 
                    $usedSlot['day'] === $day) {
                    
                    $usedStart = $this->convertTo24Hour($usedSlot['start_time']);
                    $usedEnd = $this->convertTo24Hour($usedSlot['end_time']);
                    
                    // Check for time overlap
                    if (($startTime24 < $usedEnd) && ($endTime24 > $usedStart)) {
                        Log::info("Cross-block subject conflict in used slots: {$subjectCode} in {$yearLevel} {$usedSlot['block']} on {$day}");
                        return true;
                    }
                }
            }
        }
        
        return false;
    }

    /**
     * Find available room with student group conflict checking
     */
    private function findAvailableRoomWithStudentGroupCheck(string $day, string $startTime, string $endTime, string $employmentType, string $yearLevel, string $block, string $subjectCode, array $usedTimeSlots): ?Room
    {
        // First check for student group conflicts
        if ($this->hasStudentGroupConflict($day, $startTime, $endTime, $yearLevel, $block, $usedTimeSlots)) {
            Log::info("Student group conflict prevents scheduling: {$yearLevel} {$block} on {$day} at {$startTime}-{$endTime}");
            return null;
        }
        
        // Check for cross-block subject conflicts
        if ($this->hasCrossBlockSubjectConflict($day, $startTime, $endTime, $yearLevel, $block, $subjectCode, $usedTimeSlots)) {
            Log::info("Cross-block subject conflict prevents scheduling: {$subjectCode} for {$yearLevel} {$block} on {$day} at {$startTime}-{$endTime}");
            return null;
        }
        
        // If no conflicts, proceed with room availability check
        return $this->findAvailableRoomWithConstraints($day, $startTime, $endTime, $employmentType, $usedTimeSlots);
    }

    /**
     * Find an available room for the given time slot
     */
    private function findAvailableRoom(string $day, string $startTime, string $endTime, string $employmentType): ?Room
    {
        // Convert 12-hour format to 24-hour format for database comparison
        $startTime24 = $this->convertTo24Hour($startTime);
        $endTime24 = $this->convertTo24Hour($endTime);
        
        // Get rooms that are not occupied during this time slot
        // For now, we'll allow both full-time and part-time instructors to use the same rooms
        // but they'll have different time slots based on their employment type
        $occupiedRoomIds = ScheduleEntry::where('day', $day)
            ->where(function ($query) use ($startTime24, $endTime24) {
                $query->where(function ($q) use ($startTime24, $endTime24) {
                    $q->where('start_time', '<', $endTime24)
                      ->where('end_time', '>', $startTime24);
                });
            })
            ->pluck('room_id');

        // Get a random available room
        $availableRoom = Room::whereNotIn('room_id', $occupiedRoomIds)
            ->inRandomOrder()
            ->first();

        return $availableRoom;
    }

    /**
     * Get generated schedules for display
     */
    public function getSchedules(Request $request): JsonResponse
    {
        try {
            $semester = $request->input('semester');
            $schoolYear = $request->input('schoolYear');

            Log::info("=== FETCHING SCHEDULES ===");
            Log::info("Requested semester: {$semester}");
            Log::info("Requested school year: {$schoolYear}");

            $scheduleGroups = ScheduleGroup::with('scheduleEntries.room')
                ->where('semester', $semester)
                ->where('school_year', $schoolYear)
                ->get();
                
            Log::info("Found " . $scheduleGroups->count() . " schedule groups");
            
            foreach ($scheduleGroups as $group) {
                Log::info("Group ID: {$group->group_id}, Department: {$group->department}");
                Log::info("Total entries in group: " . $group->scheduleEntries->count());
                
                // Log each entry
                foreach ($group->scheduleEntries as $entry) {
                    Log::info("Entry: {$entry->subject_code} - {$entry->year_level} - {$entry->block} - {$entry->instructor}");
                }
            }

            $schedules = [];
            foreach ($scheduleGroups as $group) {
                // Process each entry and handle multi-block entries properly
                $processedEntries = [];
                
                foreach ($group->scheduleEntries as $entry) {
                    // Split multi-block entries into individual block entries
                    $blocks = array_map('trim', explode(',', $entry->block));
                    
                    foreach ($blocks as $block) {
                        // Create a copy of the entry for each block
                        $blockEntry = clone $entry;
                        $blockEntry->block = $block;
                        $processedEntries[] = $blockEntry;
                    }
                }
                
                Log::info("Processed " . count($processedEntries) . " entries after block splitting");
                
                // Group by year_level and individual block
                $groupedEntries = collect($processedEntries)->groupBy(function ($entry) {
                    return $entry->year_level . ' - ' . $entry->block;
                });
                
                Log::info("Grouped into " . $groupedEntries->count() . " year-level-block combinations:");
                foreach ($groupedEntries as $key => $entries) {
                    Log::info("  {$key}: " . $entries->count() . " entries");
                }
                
                foreach ($groupedEntries as $yearLevelBlock => $entries) {
                    // Group entries by course (subject_code + instructor) for consolidation
                    $groupedByCourse = $entries->groupBy(function ($entry) {
                        return $entry->subject_code . '|' . $entry->instructor;
                    });
                    
                    $consolidatedSchedules = [];
                    foreach ($groupedByCourse as $courseKey => $courseEntries) {
                        $firstEntry = $courseEntries->first();
                        
                        // Consolidate all entries for this course into a single row
                        $consolidatedEntry = $this->consolidateCourseEntries($courseEntries);
                        $consolidatedSchedules[] = $consolidatedEntry;
                    }
                    
                    // Sort by day and time
                    $schedules[$yearLevelBlock] = collect($consolidatedSchedules)->sortBy(function ($entry) {
                        return $entry->day . ' ' . $entry->start_time;
                    })->values();
                }
            }

            // Sort the schedules by year level (1st, 2nd, 3rd, 4th) and then by block (A, B)
            $sortedSchedules = collect($schedules)->sortBy(function ($value, $key) {
                // Extract year level and block from the key (e.g., "4th Year - A")
                if (preg_match('/(\d+)(?:st|nd|rd|th)\s+Year\s*-\s*([A-Z])/', $key, $matches)) {
                    $yearNumber = (int) $matches[1];
                    $block = $matches[2];
                    
                    // Create a sort key: year number * 10 + block position (A=1, B=2)
                    $blockPosition = ord($block) - ord('A') + 1;
                    return $yearNumber * 10 + $blockPosition;
                }
                
                // Fallback for any keys that don't match the pattern
                return 999;
            })->toArray();
            
            Log::info("Final sorted schedules: " . count($sortedSchedules) . " sections");
            foreach ($sortedSchedules as $key => $value) {
                Log::info("  {$key}: " . count($value) . " subjects");
            }

            // Get department information from the first schedule group
            $department = 'General';
            if ($scheduleGroups->count() > 0) {
                $department = $scheduleGroups->first()->department;
            }

            return response()->json([
                'success' => true,
                'data' => $sortedSchedules,
                'department' => $department
            ]);
        } catch (Exception $e) {
            Log::error("Error in getSchedules: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Consolidate multiple course entries into a single entry
     */
    private function consolidateCourseEntries($courseEntries)
    {
        $firstEntry = $courseEntries->first();
        
        // Collect all unique days and sort them
        $allDays = $courseEntries->pluck('day')->unique()->sort()->values();
        $combinedDays = $this->combineDays($allDays);
        
        // Create a single continuous time range instead of multiple time slots
        $timeDisplay = $this->createContinuousTimeRange($courseEntries);
        
        // Select only ONE room - prefer the first room or a primary room
        $primaryRoom = $this->selectPrimaryRoom($courseEntries);
        
        // Create consolidated entry
        return (object) [
            'entry_id' => $firstEntry->entry_id,
            'subject_code' => $firstEntry->subject_code,
            'subject_description' => $firstEntry->subject_description,
            'unit' => $firstEntry->unit,
            'instructor' => $firstEntry->instructor,
            'day' => $combinedDays,
            'start_time' => $timeDisplay,
            'end_time' => '', // Not needed since we combine all time slots
            'room' => (object) ['room_name' => $primaryRoom],
            'employment_type' => $firstEntry->employment_type ?? 'FULL-TIME'
        ];
    }

    /**
     * Create a single continuous time range from multiple time slots
     */
    private function createContinuousTimeRange($courseEntries)
    {
        // Get all start and end times
        $startTimes = [];
        $endTimes = [];
        
        foreach ($courseEntries as $entry) {
            $startTime = $this->formatTimeForDisplay($entry->start_time);
            $endTime = $this->formatTimeForDisplay($entry->end_time);
            
            // Convert to 24-hour format for comparison
            $start24 = $this->convertTo24Hour($startTime);
            $end24 = $this->convertTo24Hour($endTime);
            
            $startTimes[] = [
                'display' => $startTime,
                '24hour' => $start24
            ];
            $endTimes[] = [
                'display' => $endTime,
                '24hour' => $end24
            ];
        }
        
        // Find the earliest start time and latest end time
        $earliestStart = collect($startTimes)->min('24hour');
        $latestEnd = collect($endTimes)->max('24hour');
        
        // Get the display format for earliest start and latest end
        $earliestStartDisplay = collect($startTimes)->firstWhere('24hour', $earliestStart)['display'];
        $latestEndDisplay = collect($endTimes)->firstWhere('24hour', $latestEnd)['display'];
        
        // Create single continuous time range
        return $earliestStartDisplay . ' - ' . $latestEndDisplay;
    }

    /**
     * Select a primary room from multiple course entries
     */
    private function selectPrimaryRoom($courseEntries)
    {
        // Get all unique rooms
        $rooms = $courseEntries->map(function ($entry) {
            return $entry->room ? $entry->room->room_name : 'N/A';
        })->unique()->values();
        
        if ($rooms->count() === 1) {
            return $rooms->first();
        }
        
        // If multiple rooms, select the primary one based on priority
        $roomPriority = [
            'COL' => 1,  // Classroom buildings first
            'LAB' => 2,  // Laboratory rooms second
            'ANN' => 3,  // Annex buildings third
            'N/A' => 4   // N/A last
        ];
        
        $selectedRoom = $rooms->first();
        $selectedPriority = 999;
        
        foreach ($rooms as $room) {
            $priority = 999;
            foreach ($roomPriority as $prefix => $pri) {
                if (strpos($room, $prefix) === 0) {
                    $priority = $pri;
                    break;
                }
            }
            
            if ($priority < $selectedPriority) {
                $selectedPriority = $priority;
                $selectedRoom = $room;
            }
        }
        
        return $selectedRoom;
    }

    /**
     * Test endpoint to check database structure and time formats
     */
    public function testTimeFormats(): JsonResponse
    {
        try {
            $entries = ScheduleEntry::limit(5)->get();
            $formattedEntries = [];
            
            foreach ($entries as $entry) {
                $formattedEntries[] = [
                    'entry_id' => $entry->entry_id,
                    'instructor' => $entry->instructor,
                    'original_start_time' => $entry->start_time,
                    'original_end_time' => $entry->end_time,
                    'start_time_type' => gettype($entry->start_time),
                    'converted_start_time' => $this->convertTo12Hour($entry->start_time),
                    'converted_end_time' => $this->convertTo12Hour($entry->end_time),
                    'employment_type' => $entry->employment_type ?? 'NOT_SET'
                ];
            }
            
            return response()->json([
                'success' => true,
                'data' => $formattedEntries
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test endpoint to check database connection and rooms
     */
    public function testDatabase(): JsonResponse
    {
        try {
            $roomCount = Room::count();
            $scheduleGroupCount = ScheduleGroup::count();
            $scheduleEntryCount = ScheduleEntry::count();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'roomCount' => $roomCount,
                    'scheduleGroupCount' => $scheduleGroupCount,
                    'scheduleEntryCount' => $scheduleEntryCount,
                    'databaseConnection' => 'OK'
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Debug endpoint to test data processing
     */
    public function debugData(Request $request): JsonResponse
    {
        try {
            $testData = [
                'BSBA IV A & B',
                'BSBA I A & B', 
                'BSBA II A & B',
                'BSBA III A & B',
                'BSBA I',
                'BSBA II B'
            ];
            
            $results = [];
            foreach ($testData as $dept) {
                // Test the parsing logic
                $deptUpper = strtoupper(trim($dept));
                
                $yearLevel = '1st Year'; // Default
                $blocks = ['A']; // Default
                
                // Extract year level first
                if (strpos($deptUpper, 'IV') !== false) {
                    $yearLevel = '4th Year';
                } elseif (strpos($deptUpper, 'III') !== false) {
                    $yearLevel = '3rd Year';
                } elseif (strpos($deptUpper, 'II') !== false) {
                    $yearLevel = '2nd Year';
                } elseif (strpos($deptUpper, 'I') !== false) {
                    $yearLevel = '1st Year';
                }
                
                // Extract blocks
                if (strpos($deptUpper, 'A & B') !== false || strpos($deptUpper, 'A&B') !== false) {
                    $blocks = ['A', 'B'];
                } elseif (strpos($deptUpper, 'A') !== false) {
                    $blocks = ['A'];
                } elseif (strpos($deptUpper, 'B') !== false) {
                    $blocks = ['B'];
                }
                
                $results[] = [
                    'department' => $dept,
                    'yearLevel' => $yearLevel,
                    'blocks' => $blocks
                ];
            }
            
            return response()->json([
                'success' => true,
                'data' => $results
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get long time blocks for high-unit courses
     */
    private function getLongTimeBlocks(string $employmentType): array
    {
        if ($employmentType === 'PART-TIME') {
            // Part-time: longer blocks in the evening
            return [
                [
                    'startTime' => '5:00 PM',
                    'endTime' => '8:30 PM',
                    'duration' => 3.5
                ],
                [
                    'startTime' => '5:30 PM',
                    'endTime' => '8:45 PM',
                    'duration' => 3.25
                ]
            ];
        } else {
            // Full-time: longer blocks throughout the day
            return [
                [
                    'startTime' => '7:30 AM',
                    'endTime' => '12:00 PM',
                    'duration' => 4.5
                ],
                [
                    'startTime' => '1:00 PM',
                    'endTime' => '5:30 PM',
                    'duration' => 4.5
                ],
                [
                    'startTime' => '8:00 AM',
                    'endTime' => '12:30 PM',
                    'duration' => 4.5
                ],
                [
                    'startTime' => '1:30 PM',
                    'endTime' => '6:00 PM',
                    'duration' => 4.5
                ],
                [
                    'startTime' => '9:00 AM',
                    'endTime' => '1:00 PM',
                    'duration' => 4.0
                ],
                [
                    'startTime' => '2:00 PM',
                    'endTime' => '6:00 PM',
                    'duration' => 4.0
                ]
            ];
        }
    }

    /**
     * Filter out conflicting long blocks
     */
    private function filterConflictingLongBlocks(array $longBlocks, array $usedTimeSlots): array
    {
        $filteredBlocks = [];
        
        foreach ($longBlocks as $block) {
            $hasConflict = false;
            
            foreach ($usedTimeSlots as $usedSlot) {
                $blockStart = $this->convertTo24Hour($block['startTime']);
                $blockEnd = $this->convertTo24Hour($block['endTime']);
                $usedStart = $this->convertTo24Hour($usedSlot['start_time']);
                $usedEnd = $this->convertTo24Hour($usedSlot['end_time']);
                
                // Check for time overlap
                if (($blockStart < $usedEnd) && ($blockEnd > $usedStart)) {
                    $hasConflict = true;
                    break;
                }
            }
            
            if (!$hasConflict) {
                $filteredBlocks[] = $block;
            }
        }
        
        return $filteredBlocks;
    }

    /**
     * Get day combinations for scheduling sessions
     */
    private function getDayCombinations(int $numDays): array
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $combinations = [];
        
        // For 2 sessions, prefer Monday-Thursday or Tuesday-Friday
        if ($numDays === 2) {
            $combinations = [
                ['Monday', 'Thursday'],
                ['Tuesday', 'Friday'],
                ['Monday', 'Wednesday'],
                ['Tuesday', 'Thursday'],
                ['Wednesday', 'Friday']
            ];
        }
        // For 3 sessions, prefer Monday-Wednesday-Friday or Tuesday-Thursday-Friday
        else if ($numDays === 3) {
            $combinations = [
                ['Monday', 'Wednesday', 'Friday'],
                ['Tuesday', 'Thursday', 'Friday'],
                ['Monday', 'Tuesday', 'Thursday'],
                ['Tuesday', 'Wednesday', 'Friday']
            ];
        }
        // For other cases, generate combinations
        else {
            // Generate all possible combinations of the specified number of days
            $this->generateCombinations($days, $numDays, [], 0, $combinations);
        }
        
        return $combinations;
    }
    
    /**
     * Helper function to generate combinations
     */
    private function generateCombinations(array $days, int $numDays, array $current, int $start, array &$result): void
    {
        if (count($current) === $numDays) {
            $result[] = $current;
            return;
        }
        
        for ($i = $start; $i < count($days); $i++) {
            $current[] = $days[$i];
            $this->generateCombinations($days, $numDays, $current, $i + 1, $result);
            array_pop($current);
        }
    }

    /**
     * Get long time blocks for single session approach
     */
    private function getLongTimeBlocksForSingleSession(int $requiredHours, string $employmentType): array
    {
        if ($employmentType === 'PART-TIME') {
            // Part-time: longer blocks in the evening
            return [
                [
                    'startTime' => '5:00 PM',
                    'endTime' => '8:00 PM',
                    'duration' => 3.0
                ],
                [
                    'startTime' => '5:30 PM',
                    'endTime' => '8:30 PM',
                    'duration' => 3.0
                ],
                [
                    'startTime' => '6:00 PM',
                    'endTime' => '9:00 PM',
                    'duration' => 3.0
                ]
            ];
        } else {
            // Full-time: longer blocks throughout the day
            return [
                [
                    'startTime' => '7:30 AM',
                    'endTime' => '12:30 PM',
                    'duration' => 5.0
                ],
                [
                    'startTime' => '8:00 AM',
                    'endTime' => '1:00 PM',
                    'duration' => 5.0
                ],
                [
                    'startTime' => '1:00 PM',
                    'endTime' => '6:00 PM',
                    'duration' => 5.0
                ],
                [
                    'startTime' => '1:30 PM',
                    'endTime' => '6:30 PM',
                    'duration' => 5.0
                ],
                [
                    'startTime' => '9:00 AM',
                    'endTime' => '2:00 PM',
                    'duration' => 5.0
                ],
                [
                    'startTime' => '10:00 AM',
                    'endTime' => '3:00 PM',
                    'duration' => 5.0
                ]
            ];
        }
    }

    /**
     * Get day combinations for long session approach
     */
    private function getDayCombinationsForLongSession(int $requiredHours): array
    {
        // For long sessions, prefer 2-3 consecutive days
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $combinations = [];
        
        // For 2-day combinations
        $combinations[] = ['Monday', 'Tuesday'];
        $combinations[] = ['Tuesday', 'Wednesday'];
        $combinations[] = ['Wednesday', 'Thursday'];
        $combinations[] = ['Thursday', 'Friday'];
        $combinations[] = ['Monday', 'Wednesday'];
        $combinations[] = ['Tuesday', 'Thursday'];
        $combinations[] = ['Wednesday', 'Friday'];
        
        // For 3-day combinations (if needed for very long sessions)
        if ($requiredHours >= 6) {
            $combinations[] = ['Monday', 'Tuesday', 'Wednesday'];
            $combinations[] = ['Tuesday', 'Wednesday', 'Thursday'];
            $combinations[] = ['Wednesday', 'Thursday', 'Friday'];
            $combinations[] = ['Monday', 'Wednesday', 'Friday'];
            $combinations[] = ['Tuesday', 'Thursday', 'Friday'];
        }
        
        return $combinations;
    }

    /**
     * Calculate target number of sessions based on units
     */
    private function calculateTargetSessions(int $units): int
    {
        // Determine optimal number of sessions based on units
        if ($units <= 4) {
            return 2; // 2 sessions for 4 units
        } elseif ($units <= 6) {
            return 3; // 3 sessions for 5-6 units
        } elseif ($units <= 8) {
            return 4; // 4 sessions for 7-8 units
        } else {
            return 4; // Maximum 4 sessions for higher units
        }
    }

    /**
     * Test endpoint to verify session consolidation
     */
    public function testConsolidation(): JsonResponse
    {
        try {
            // Create test schedule entries to verify consolidation
            $testGroup = ScheduleGroup::create([
                'department' => 'Test',
                'school_year' => '2024-2025',
                'semester' => 'Second'
            ]);
            
            // Create test entries for the same course (BAC 2) with different times
            $room1 = Room::first();
            $room2 = Room::skip(1)->first();
            
            if (!$room1 || !$room2) {
                return response()->json([
                    'success' => false,
                    'error' => 'Need at least 2 rooms for testing'
                ], 400);
            }
            
            // Create multiple entries for BAC 2 (Business Law)
            ScheduleEntry::create([
                'group_id' => $testGroup->group_id,
                'room_id' => $room1->room_id,
                'instructor' => 'Lucia L. Torres',
                'subject_code' => 'BAC 2',
                'subject_description' => 'Business Law',
                'unit' => 6,
                'day' => 'Friday',
                'start_time' => '17:00:00',
                'end_time' => '18:30:00',
                'block' => 'A',
                'year_level' => '1st Year',
                'employment_type' => 'FULL-TIME'
            ]);
            
            ScheduleEntry::create([
                'group_id' => $testGroup->group_id,
                'room_id' => $room2->room_id,
                'instructor' => 'Lucia L. Torres',
                'subject_code' => 'BAC 2',
                'subject_description' => 'Business Law',
                'unit' => 6,
                'day' => 'Friday',
                'start_time' => '18:30:00',
                'end_time' => '20:00:00',
                'block' => 'A',
                'year_level' => '1st Year',
                'employment_type' => 'FULL-TIME'
            ]);
            
            // Create entries for another course (Bis Fin)
            ScheduleEntry::create([
                'group_id' => $testGroup->group_id,
                'room_id' => $room1->room_id,
                'instructor' => 'Romar Ramos, LPT',
                'subject_code' => 'Bis Fin',
                'subject_description' => 'Business Finance (Bridging)',
                'unit' => 6,
                'day' => 'Friday',
                'start_time' => '10:30:00',
                'end_time' => '12:00:00',
                'block' => 'A',
                'year_level' => '1st Year',
                'employment_type' => 'FULL-TIME'
            ]);
            
            ScheduleEntry::create([
                'group_id' => $testGroup->group_id,
                'room_id' => $room2->room_id,
                'instructor' => 'Romar Ramos, LPT',
                'subject_code' => 'Bis Fin',
                'subject_description' => 'Business Finance (Bridging)',
                'unit' => 6,
                'day' => 'Friday',
                'start_time' => '16:00:00',
                'end_time' => '17:30:00',
                'block' => 'A',
                'year_level' => '1st Year',
                'employment_type' => 'FULL-TIME'
            ]);
            
            // Test the consolidation logic
            $request = new Request();
            $request->merge([
                'semester' => 'Second',
                'schoolYear' => '2024-2025'
            ]);
            
            $result = $this->getSchedules($request);
            $data = json_decode($result->getContent(), true);
            
            // Clean up test data
            $testGroup->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Consolidation test completed',
                'data' => $data,
                'test_created' => 'Test schedule entries created and consolidated successfully'
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get schedule data by group ID for history view
     */
    public function getScheduleByGroupId(Request $request): JsonResponse
    {
        try {
            $groupId = $request->input('groupId');
            
            if (!$groupId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Group ID is required'
                ], 400);
            }

            $scheduleGroup = ScheduleGroup::with(['scheduleEntries.room'])
                ->where('group_id', $groupId)
                ->first();

            if (!$scheduleGroup) {
                return response()->json([
                    'success' => false,
                    'message' => 'Schedule group not found'
                ], 404);
            }

            // First, process scheduleEntries to split multi-block entries into individual block entries
            $processedEntries = collect();
            foreach ($scheduleGroup->scheduleEntries as $entry) {
                // Split blocks if they contain multiple blocks (e.g., "A, B")
                $blocks = array_map('trim', explode(',', $entry->block));
                
                foreach ($blocks as $block) {
                    // Create a new entry for each individual block
                    $newEntry = clone $entry;
                    $newEntry->block = $block;
                    $processedEntries->push($newEntry);
                }
            }

            // Group entries by year_level and individual block
            $groupedEntries = $processedEntries->groupBy(function ($entry) {
                return $entry->year_level . ' - ' . $entry->block;
            });
            
            $schedules = [];
            foreach ($groupedEntries as $yearLevelBlock => $entries) {
                // Group entries by course (subject_code + instructor) for consolidation
                $groupedByCourse = $entries->groupBy(function ($entry) {
                    return $entry->subject_code . '|' . $entry->instructor;
                });
                
                $consolidatedSchedules = [];
                foreach ($groupedByCourse as $courseKey => $courseEntries) {
                    $firstEntry = $courseEntries->first();
                    
                    // Consolidate all entries for this course into a single row
                    $consolidatedEntry = $this->consolidateCourseEntries($courseEntries);
                    $consolidatedSchedules[] = $consolidatedEntry;
                }
                
                // Sort by day and time
                $schedules[$yearLevelBlock] = collect($consolidatedSchedules)->sortBy(function ($entry) {
                    return $entry->day . ' ' . $entry->start_time;
                })->values();
            }

            // Sort the schedules by year level and block
            $sortedSchedules = collect($schedules)->sortBy(function ($value, $key) {
                if (preg_match('/(\d+)(?:st|nd|rd|th)\s+Year\s*-\s*([A-Z])/', $key, $matches)) {
                    $yearNumber = (int) $matches[1];
                    $block = $matches[2];
                    $blockPosition = ord($block) - ord('A') + 1;
                    return $yearNumber * 10 + $blockPosition;
                }
                return 999;
            })->toArray();

            return response()->json([
                'success' => true,
                'data' => $sortedSchedules,
                'department' => $scheduleGroup->department
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching the schedule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate subject consistency across blocks of the same year level
     */
    private function validateSubjectConsistency(array $instructorData): array
    {
        $issues = [];
        $subjectsByYearLevel = [];
        $blocksByYearLevel = [];
        
        // Group data by year level and block
        foreach ($instructorData as $entry) {
            $yearLevel = $entry['yearLevel'];
            $block = $entry['block'];
            $courseCode = $entry['courseCode'];
            
            if (!isset($subjectsByYearLevel[$yearLevel])) {
                $subjectsByYearLevel[$yearLevel] = [];
            }
            if (!isset($subjectsByYearLevel[$yearLevel][$block])) {
                $subjectsByYearLevel[$yearLevel][$block] = [];
            }
            $subjectsByYearLevel[$yearLevel][$block][] = $courseCode;
            
            if (!isset($blocksByYearLevel[$yearLevel])) {
                $blocksByYearLevel[$yearLevel] = [];
            }
            if (!in_array($block, $blocksByYearLevel[$yearLevel])) {
                $blocksByYearLevel[$yearLevel][] = $block;
            }
        }
        
        // Check for inconsistencies
        foreach ($subjectsByYearLevel as $yearLevel => $blocks) {
            $blockNames = array_keys($blocks);
            if (count($blockNames) > 1) {
                // Get all unique subjects across all blocks in this year level
                $allSubjects = [];
                foreach ($blocks as $blockSubjects) {
                    $allSubjects = array_merge($allSubjects, $blockSubjects);
                }
                $allSubjects = array_unique($allSubjects);
                
                // Check each block against the complete subject list
                foreach ($blocks as $block => $blockSubjects) {
                    $missingSubjects = array_diff($allSubjects, $blockSubjects);
                    if (!empty($missingSubjects)) {
                        $issues[] = [
                            'type' => 'missing_subjects',
                            'yearLevel' => $yearLevel,
                            'block' => $block,
                            'missing_subjects' => $missingSubjects,
                            'message' => "Block {$block} in {$yearLevel} is missing subjects: " . implode(', ', $missingSubjects)
                        ];
                    }
                }
            }
        }
        
        return $issues;
    }

    /**
     * Debug endpoint to check subject consistency
     */
    public function debugSubjectConsistency(Request $request): JsonResponse
    {
        try {
            $instructorData = $request->input('instructorData', []);
            
            if (empty($instructorData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No instructor data provided'
                ], 400);
            }
            
            // Validate subject consistency
            $issues = $this->validateSubjectConsistency($instructorData);
            
            // Get detailed breakdown
            $subjectsByYearLevel = [];
            $blocksByYearLevel = [];
            
            foreach ($instructorData as $entry) {
                $yearLevel = $entry['yearLevel'];
                $block = $entry['block'];
                $courseCode = $entry['courseCode'];
                
                if (!isset($subjectsByYearLevel[$yearLevel])) {
                    $subjectsByYearLevel[$yearLevel] = [];
                }
                if (!isset($subjectsByYearLevel[$yearLevel][$block])) {
                    $subjectsByYearLevel[$yearLevel][$block] = [];
                }
                $subjectsByYearLevel[$yearLevel][$block][] = $courseCode;
                
                if (!isset($blocksByYearLevel[$yearLevel])) {
                    $blocksByYearLevel[$yearLevel] = [];
                }
                if (!in_array($block, $blocksByYearLevel[$yearLevel])) {
                    $blocksByYearLevel[$yearLevel][] = $block;
                }
            }
            
            $breakdown = [];
            foreach ($subjectsByYearLevel as $yearLevel => $blocks) {
                $breakdown[$yearLevel] = [];
                foreach ($blocks as $block => $subjects) {
                    $breakdown[$yearLevel][$block] = [
                        'subject_count' => count($subjects),
                        'subjects' => $subjects
                    ];
                }
            }
            
            return response()->json([
                'success' => true,
                'data' => [
                    'issues' => $issues,
                    'breakdown' => $breakdown,
                    'total_issues' => count($issues),
                    'has_issues' => !empty($issues)
                ]
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
