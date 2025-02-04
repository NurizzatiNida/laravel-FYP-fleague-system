<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ScheduleTraining;
use App\Models\ScheduleMatch;
use App\Models\Specialization;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Player;
use App\Models\Time;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Rules\DifferentEmail; 
use Illuminate\Support\Facades\DB;


class PlayerController extends Controller
{
    /**
     * Show the player's dashboard with training and match schedules.
     */
    public function playerHome()
    {

        $groupId = Auth::user()->player->group_id;

        // Fetch upcoming training schedules for the player's group
        $scheduleTrainingList = ScheduleTraining::where('group_id', $groupId)
            ->with(['group', 'time'])
            ->orderBy('date') // Ensure this is 'asc' explicitly
            ->orderBy('time_id', 'asc')
            ->take(3)
            ->get();
    
        // Fetch upcoming match schedules for the player's group
        $scheduleMatchList = ScheduleMatch::where('group_id', $groupId)
            ->with(['group', 'time'])
            ->orderBy('date') // Ensure this is 'asc' explicitly
            ->orderBy('time_id', 'asc')
            ->take(3)
            ->get();
    
        // Merge training and match schedules
        $upcomingSchedules = $scheduleTrainingList->merge($scheduleMatchList)->sortBy('date');
    
        // Fetch training statuses for the player's group
        $scheduleTrainingStatus = ScheduleTraining::where('group_id', $groupId)
            ->with(['group', 'time'])
            ->orderBy('date')
            ->orderBy('time_id')
            ->take(3)
            ->get();
    
        // Fetch match statuses for the player's group
        $scheduleMatchStatus = ScheduleMatch::where('group_id', $groupId)
            ->with(['group', 'time'])
            ->orderBy('date')
            ->orderBy('time_id')
            ->take(3)
            ->get();

        
        // Fetch upcoming training schedules
        $trainingSchedules = ScheduleTraining::where('group_id', $groupId)
        ->with(['time'])
        ->whereDate('date', '>=', now())
        ->orderBy('date', 'asc')
        ->take(2) // Limit to 2 entries
        ->get();

        // Fetch upcoming match schedules
        $matchSchedules = ScheduleMatch::where('group_id', $groupId)
        ->with(['time'])
        ->whereDate('date', '>=', now())
        ->orderBy('date', 'asc')
        ->take(2) // Limit to 2 entries
        ->get();
    
        $userId = auth()->id();

        // Fetch notifications for the logged-in user
        $notifications = Notification::where('user_id', $userId)
        ->orderBy('created_at', 'desc') // Latest notifications first
        ->get();

         // Fetch attendance records for the logged-in user
        $attendance = DB::table('attendances')
        ->join('players', 'attendances.player_id', '=', 'players.id')
        ->leftJoin('trainings', 'attendances.training_id', '=', 'trainings.id')
        ->leftJoin('matches', 'attendances.match_id', '=', 'matches.id')
        ->where('players.user_id', $userId) // Filter by the logged-in user
        ->select(
            'attendances.attendance',
            'attendances.date',
            'trainings.name as training_name',
            'matches.name as match_name'
        )
        ->orderBy('attendances.date', 'desc')
        ->get();

        // Merge training and match statuses
        $schedulestatus = $scheduleTrainingStatus->merge($scheduleMatchStatus);
    
        return view('player.index', compact('upcomingSchedules', 'schedulestatus', 'trainingSchedules', 'matchSchedules', 'notifications', 'attendance'));
    }
    


    
//Schedules for players
public function trainingSchedule()
{
    // Get the logged-in player's group ID (assuming players are associated with groups)
    $groupId = Auth::user()->player->group_id;

    // Fetch trainings where the group_id matches the player's group, sorted by date (EDF)
    $trainings = ScheduleTraining::with(['group', 'time'])
        ->where('group_id', $groupId) // Filter by group_id
        ->orWhereNull('group_id') // Include unassigned trainings
        ->orderBy('date', 'asc') // Sort by date in ascending order
        ->paginate(10);

    // Return view with the trainings
    return view('player.training-schedule', compact('trainings'));
}



public function matchSchedule()
{
    // Get the logged-in player's group ID (assuming players are associated with groups)
    $groupId = Auth::user()->player->group_id;

    // Fetch matches where the group_id matches the player's group, sorted by date (EDF)
    $matches = ScheduleMatch::with(['group', 'time'])
        ->where('group_id', $groupId) // Filter by group_id
        ->orWhereNull('group_id') // Include unassigned matches
        ->orderBy('date', 'asc') // Sort by date in ascending order
        ->paginate(10);

    // Return view with the matches
    return view('player.match-schedule', compact('matches'));
}

    


//schedule list
    public function trainingScheduleList(Request $request)
    {
        $groupId = auth()->user()->player->group_id; // Get the logged-in player's group ID

        // Fetch training schedules for the group
        $trainings = ScheduleTraining::where('group_id', $groupId)
            ->orderBy('date', 'asc') // Order by ascending date
            ->paginate(10); // Paginate the results

        return view('player.training-schedule', compact('trainings')); // Pass data to the view
    }

 
    /**
     * Show the player's match schedule.
     */
    public function matchScheduleList(Request $request)
    {
        $groupId = auth()->user()->player->group_id; // Get the logged-in player's group ID

        // Fetch match schedules for the group
        $matches = ScheduleMatch::where('group_id', $groupId)
            ->orderBy('date', 'asc')
        ->paginate(10); // Use pagination

        return view('player.match-schedule', compact('matches'));
    }

    public function fetchTrainingSchedule(Request $request)
    {
        $groupId = Auth::user()->player->group_id;
    
        $query = ScheduleTraining::with(['group', 'time'])
            ->where('group_id', $groupId)
            ->orWhereNull('group_id') // Include unassigned schedules
            ->when($request->query('query'), function ($queryBuilder, $search) {
                $queryBuilder->where('name', 'like', "%$search%")
                    ->orWhere('venue', 'like', "%$search%");
            })
            ->orderBy('date', 'asc'); // Sort by date ascending
    
        $trainings = $query->paginate(10);
    
        if ($request->ajax()) {
            return response()->json([
                'table_data' => view('partials.training_table', compact('trainings'))->render(),
                'pagination' => $trainings->links('vendor.pagination.bootstrap-4')->render(),
            ]);
        }
    
        return view('player.training-schedule', compact('trainings'));
    }
    

    public function fetchMatchSchedule(Request $request)
{
    // Get the logged-in player's group ID
    $groupId = Auth::user()->player->group_id;

    // Fetch matches related to the group
    $query = ScheduleMatch::with(['group', 'time'])
        ->where('group_id', $groupId)
        ->orWhereNull('group_id') // Include unassigned matches
        ->when($request->query('query'), function ($queryBuilder, $search) {
            $queryBuilder->where('name', 'like', "%$search%")
                ->orWhere('venue', 'like', "%$search%");
        })
        ->orderBy('date', 'asc'); // Order matches by date ascending

    // Paginate results
    $matches = $query->paginate(10);

    // Handle AJAX requests
    if ($request->ajax()) {
        return response()->json([
            'table_data' => view('partials.match_table', compact('matches'))->render(),
            'pagination' => $matches->links('vendor.pagination.bootstrap-4')->render(),
        ]);
    }

    // Handle non-AJAX requests
    return view('player.match-schedule', compact('matches'));
}



//show
    public function trainingShow($id)
    {
        // Fetch the training schedule along with group and time relationships
        $training = ScheduleTraining::with('group', 'time')->findOrFail($id);

        // Check if the training schedule exists
        if (!$training) {
            return redirect()->route('training-list')->withErrors('Training not found.');
        }

        // Set a default value for Remark if it's null or empty
        $training->remark = $training->remark ?? 'Not Updated Yet';

        // Fetch available time slots for the update modal
        $times = Time::orderBy('time', 'asc')->get(); // Order time slots for better display

        // Pass the data to the view
        return view('player.detail-training', compact('training', 'times'));
    }

    public function matchShow($id)
    {
        // Fetch the match schedule along with group and time relationships
        $match = ScheduleMatch::with('group', 'time')->findOrFail($id);

        // Check if the match schedule exists
        if (!$match) {
            return redirect()->route('match-list')->withErrors('Match not found.');
        }

        // Set a default value for Remark if it's null or empty
        $match->remark = $match->remark ?? 'Not Updated Yet';

        // Fetch available time slots for the update modal
        $times = Time::orderBy('time', 'asc')->get(); // Order time slots for better display    

        // Pass the data to the view
        return view('player.detail-match', compact('match', 'times'));
    }


    /**
     * Show the player's profile.
     */
    public function profile()
    {
        $id = Auth::user()->player->id;

        $profile = Player::with('user')
            ->where('id', $id)
            ->firstOrFail();

        return view('player.profile.overview', compact('profile'));
    }

    /**
     * Show the profile settings page. 
     */
    public function docsetting()
    {
        $id = Auth::user()->player->id;

        $profile = Player::with('user')
            ->where('id', $id)
            ->firstOrFail();

        $specializations = Specialization::all();

        return view('player.setting', compact('profile', 'specializations'));
    }

    /**
     * Update the player's profile.
     */
    public function docupdate(Request $request, $id)
    {
        // Validate incoming data
        $request->validate([
            'Name' => 'required|string|max:255',
            'phoneno' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:255',
            'dob' => 'nullable|date|before:today',
            'qualification' => 'nullable|string|max:255',
            'gender' => 'nullable|string|in:m,f',
        ]);
    
        // Find the player by ID
        $player = Player::with('user')->findOrFail($id);
    
        // Update user information
        $player->user->update([
            'name' => $request->Name,
            'updated_at' => now(),
        ]);
    
        // Update player-specific details
        $player->update([
            'phoneno' => $request->phoneno,
            'gender' => $request->gender,
            'address' => $request->address,
            'qualification' => $request->qualification,
            'dob' => $request->dob,
            'updated_at' => now(),
        ]);
    
        // Redirect to profile overview with a success message
        return redirect()->route('playerprofile')->with('success', 'Profile updated successfully.');
    }
    

    /**
     * Show the player's password settings page.
     */
    public function docpass()
    {
        $id = Auth::user()->player->id;

        $profile = Player::with('user')
            ->where('id', $id)
            ->first();

        return view('player.profile.security', compact('profile'));
    }

    /**
     * Update the player's password.
     */
    public function docemailupdate(Request $request, $id)
    {
        $user = Player::findOrFail($id);

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
            'updated_at' => now(),
        ]);

        return redirect()->route('playerprofile');
    }

    /**
     * Update the player's email.
     */
    public function docpassemail(Request $request, $id)
    {
        $user = Player::findOrFail($id);

        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', new DifferentEmail($user->email), 'unique:users,email'],
        ]);

        $user->update([
            'email' => $request->email,
            'updated_at' => now(),
        ]);

        return redirect()->route('playerprofile');
    }

    /**
     * Show the details of a specific schedule (training or match).
  
  *  public function show($id, $type)
  *  {
   *     if ($type === 'training') {
    *        $schedule = ScheduleTraining::with('group', 'time_id')->findOrFail($id);
     *   } elseif ($type === 'match') {
     *       $schedule = ScheduleMatch::with('group', 'time_id')->findOrFail($id);
     *   } else {
      *      return redirect()->back()->with('error', 'Invalid schedule type.');
      *  }

     *   return view('player.scheduledetail', compact('schedule'));
   * }
   */


    /**
     * Update the status and remarks for a schedule.
     */
    //public function update(Request $request, $id)
    //{
      //  $request->validate([
        //    'status' => 'required|string',
          //  'remark' => 'nullable|string|max:255',
        //]);

        //$schedule = ScheduleTraining::find($id) ?? ScheduleMatch::find($id);

       // if (!$schedule) {
        //    return redirect()->back()->with('error', 'Schedule not found.');
        //}

        //$schedule->update([
          //  'status' => $request->status,
            //'remark' => $request->remark,
            //'updated_at' => now(),
        //]);

        //return redirect()->back()->with('success', 'Schedule updated successfully.');
    //}

    /**
     * Generate a report for a schedule.
     */
    public function report(Request $request, $id)
    {
        $request->validate([
            'docmsg' => 'required|string|max:255',
        ]);

        $schedule = ScheduleTraining::find($id) ?? ScheduleMatch::find($id);

        if (!$schedule) {
            return redirect()->back()->with('error', 'Schedule not found.');
        }

        $schedule->update([
            'docmsg' => $request->docmsg,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Report updated successfully.');
    }



    //embedded scheduling
    public function getAllSchedules()
    {
        try {
            $playerId = auth()->user()->id;
    
            // Fetch trainings
            $trainings = ScheduleTraining::whereHas('players', function ($query) use ($playerId) {
                    $query->where('player_id', $playerId);
                })
                ->with(['time', 'group'])
                ->get()
                ->map(function ($training) {
                    return [
                        'id' => $training->id,
                        'title' => 'Training: ' . $training->name,
                        'start' => $training->date . 'T' . ($training->time->time ?? '00:00:00'),
                        'group' => $training->group->name ?? 'N/A',
                        'description' => $training->description ?? 'No description',
                        'status' => $training->status ?? 'Pending',
                        'type' => 'training',
                        'color' => '#5bc0de',
                    ];
                });
    
            // Fetch matches
            $matches = ScheduleMatch::whereHas('players', function ($query) use ($playerId) {
                    $query->where('player_id', $playerId);
                })
                ->with(['time', 'group'])
                ->get()
                ->map(function ($match) {
                    return [
                        'id' => $match->id,
                        'title' => 'Match: ' . $match->name,
                        'start' => $match->date . 'T' . ($match->time->time ?? '00:00:00'),
                        'group' => $match->group->name ?? 'N/A',
                        'description' => $match->description ?? 'No description',
                        'status' => $match->status ?? 'Pending',
                        'type' => 'match',
                        'color' => '#f56954',
                    ];
                });
    
            // Merge events
            $events = $trainings->merge($matches); 
            return response()->json($events);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return response()->json(['error' => 'Unable to fetch schedules'], 500);
        }
    }
    

    // Fetch training schedule data for FullCalendar
    public function getTrainingSchedules()
    {
        // Fetch only the schedules for the logged-in player's group
        $groupId = Auth::user()->player->group_id;
    
        if (!$groupId) {
            return response()->json([]); // Return empty if no group ID exists
        }
    
        $trainings = ScheduleTraining::where('group_id', $groupId) // Match logged-in player's group
            ->with(['time', 'group']) // Include relationships
            ->get()
            ->map(function ($training) {
                return [
                    'id'    => $training->id,
                    'title' => $training->name . ' - ' . $training->venue,
                    'start' => $training->date . 'T' . ($training->time->time ?? '00:00:00'),
                    'group' => $training->group->name ?? 'N/A',
                    'status' => $training->status ?? 'Pending',
                ];
            });
    
        return response()->json($trainings); // Return the data as JSON
    }
     
    
    public function getMatchSchedules()
    {
        // Fetch only the schedules for the logged-in player's group
        $groupId = Auth::user()->player->group_id;
    
        if (!$groupId) {
            return response()->json([]); // Return empty if no group ID exists
        }
    
        $matches = ScheduleMatch::where('group_id', $groupId) // Strictly match player's group_id
            ->with(['time', 'group']) // Include relationships for time and group
            ->get()
            ->map(function ($match) {
                return [
                    'id'          => $match->id,
                    'title'       => $match->name . ' - ' . $match->venue,
                    'start'       => $match->date . 'T' . ($match->time->time ?? '00:00:00'),
                    'group'       => $match->group->name ?? 'N/A',
                    'description' => $match->description ?? 'N/A', // Add description here
                    'status'      => $match->status ?? 'Pending',
                ];
            });
    
        return response()->json($matches); // Return the data as JSON
    }
    
    
// Attendance View
public function attendanceView()
{
    return view('player.attendance');
}

 // Fetch training schedule data for FullCalendar
 public function fetchPlayerSchedules()
{
    try {
        $player = auth()->user()->player;
        if (!$player || !$player->group_id) {
            return response()->json(['error' => 'Player or Group ID not found.'], 404);
        }

        $groupId = $player->group_id;

        // Fetch training schedules with attendance status
        $trainings = DB::table('trainings')
            ->where('group_id', $groupId)
            ->select('id', 'name', 'date', 'group_id', DB::raw('(SELECT COUNT(*) FROM attendances WHERE attendances.training_id = trainings.id) as attendance_set'))
            ->get()
            ->map(function ($training) {
                return [
                    'id' => $training->id,
                    'title' => 'Training: ' . $training->name,
                    'start' => $training->date,
                    'type' => 'Training',
                    'group' => $training->group_id,
                    'attendanceSet' => $training->attendance_set > 0, // Check if attendance is set
                    'color' => '#5f9ea0', // Blue for Training
                ];
            });

        // Fetch match schedules with attendance status
        $matches = DB::table('matches')
            ->where('group_id', $groupId)
            ->select('id', 'name', 'date', 'group_id', DB::raw('(SELECT COUNT(*) FROM attendances WHERE attendances.match_id = matches.id) as attendance_set'))
            ->get()
            ->map(function ($match) {
                return [
                    'id' => $match->id,
                    'title' => 'Match: ' . $match->name,
                    'start' => $match->date,
                    'type' => 'Match',
                    'group' => $match->group_id,
                    'attendanceSet' => $match->attendance_set > 0, // Check if attendance is set
                    'color' => '#b768a2', // Purple for Match
                ];
            });

        $allSchedules = $trainings->merge($matches)->sortBy('start');

        return response()->json($allSchedules->values());
    } catch (\Exception $e) {
        return response()->json(['error' => 'Unable to fetch schedules.'], 500);
    }
}







// Mark Attendance
public function markAttendance(Request $request)
{
    try {
        // Validate the request
        $validated = $request->validate([
            'schedule_id' => 'required|integer',
            'type' => 'required|string|in:Training,Match',
            'attendance' => 'required|string|in:Present,Absent',
        ]);

        // Ensure the user is a player
        if (!auth()->user()->player) {
            return response()->json(['error' => 'Player profile not found for the current user.'], 404);
        }

        // Determine the column to search based on the type
        $column = $validated['type'] === 'Training' ? 'training_id' : 'match_id';

        // Fetch the corresponding attendance record
        $attendance = Attendance::where('player_id', auth()->user()->player->id)
            ->where($column, $validated['schedule_id'])
            ->first();

        if (!$attendance) {
            return response()->json(['error' => 'Attendance record not found.'], 404);
        }

        // Update the attendance status
        $attendance->update(['attendance' => $validated['attendance']]);

        return response()->json([
            'success' => true,
            'message' => 'Your attendance has been marked as ' . $validated['attendance'] . '.',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Something went wrong: ' . $e->getMessage(),
        ], 500);
    }
}


//notification
public function fetchNotifications()
{
    $notifications = Notification::where('user_id', auth()->id())
        ->where('is_read', false)
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json(['notifications' => $notifications]);
}

public function deleteAllNotifications()
{
    Notification::where('user_id', auth()->id())->update(['is_read' => true]);

    return response()->json(['success' => true]);
}


// Delete a single notification
public function deleteNotification(Request $request)
{
    $notification = Notification::where('id', $request->id)
                                ->where('user_id', auth()->id())
                                ->first();

    if ($notification) {
        $notification->delete();
        return response()->json(['success' => true, 'message' => 'Notification deleted successfully.']);
    }

    return response()->json(['success' => false, 'error' => 'Notification not found.'], 404);
}


}