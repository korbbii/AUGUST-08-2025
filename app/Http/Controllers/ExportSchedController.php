<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScheduleGroup;

class ExportSchedController extends Controller
{
    public function export(Request $request)
    {
        $groupId = $request->query('group_id');
        if (!$groupId) {
            abort(404, 'No group_id provided');
        }
        
        $scheduleGroup = ScheduleGroup::with(['scheduleEntries.room'])->findOrFail($groupId);
        
        // Group entries by year level and block for display
        $entries = $scheduleGroup->scheduleEntries;
        $grouped = $entries->groupBy(function ($entry) {
            return $entry->year_level . ' - ' . $entry->block;
        });
        
        // Sort the grouped schedules by year level (1st Year first)
        $sortedGrouped = $grouped->sortBy(function ($entries, $key) {
            // Extract year level from key (e.g., "1st Year - A" -> "1st")
            preg_match('/^(\d+)(?:st|nd|rd|th)/', $key, $matches);
            return isset($matches[1]) ? (int)$matches[1] : 999;
        });
        
        return view('ExportSchedule', [
            'scheduleGroup' => $scheduleGroup,
            'groupedSchedules' => $sortedGrouped,
        ]);
    }
}
