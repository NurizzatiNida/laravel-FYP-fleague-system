<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ScheduleTraining;
use App\Models\ScheduleMatch;
use App\Models\Admin;
use App\Models\Player;
use App\Models\Coach;
use App\Models\Attendance;
use App\Models\User;
use App\Models\Specialization;
use App\Rules\DifferentEmail;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // Total trainings and matches
        $totalTraining = ScheduleTraining::count();
        $totalMatch = ScheduleMatch::count();
    
        // Total players and coaches
        $totalplayer = Player::count();
        $totalcoach = Coach::count();

         // Fetch the latest training
        $latestTraining = ScheduleTraining::orderBy('date', 'desc')->first();

         // Fetch the latest match
        $latestMatch = ScheduleMatch::orderBy('date', 'desc')->first();
        
       // Fetch coaches with their user and specialization relationships
        $listCoach = Coach::with(['user'])->get();
    
        // Randomly selected players with user and specialization relationships
        $listTrainingPlayer = ScheduleTraining::with('player.user', 'player.specialization')
        ->inRandomOrder()
        ->take(6)
        ->get()
        ->pluck('player');
    
         $listMatchPlayer = ScheduleMatch::with('player.user', 'player.specialization')
        ->inRandomOrder()
        ->take(6)
        ->get()
        ->pluck('player');
    

        // Combine the players into a single list for easier use
        $listplayer = $listTrainingPlayer->merge($listMatchPlayer);
    
        // Get the current year
        $currentYear = \Carbon\Carbon::now()->year;
    
        // Initialize monthly counts for trainings and matches
        $monthlyTrainingCounts = [];
        $monthlyMatchCounts = [];
    
        // Get the count of trainings for each month
        for ($month = 1; $month <= 12; $month++) {
            $monthlyTrainingCounts[\Carbon\Carbon::create()->month($month)->format('M')] = ScheduleTraining::whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $month)
                ->count();
        }
    
        // Get the count of matches for each month
        for ($month = 1; $month <= 12; $month++) {
            $monthlyMatchCounts[\Carbon\Carbon::create()->month($month)->format('M')] = ScheduleMatch::whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $month)
                ->count();
        }
    
        // Combine monthly counts into one array
        $monthlyCounts = [ 
            'trainings' => $monthlyTrainingCounts,
            'matches' => $monthlyMatchCounts,
        ];
    
        // Return the admin view with data
        return view('admin.index', compact(
            'totalTraining',
            'totalMatch',
            'totalplayer',
            'totalcoach',
            'listplayer',
            'listCoach',
            'monthlyCounts',
            'latestTraining',
            'latestMatch'
        ));
    }
    


//list of player
    public function playerList()
    {
        $players = User::where('role', 1)
            ->join('players', 'users.id', '=', 'players.user_id')
            ->leftJoin('groups', 'players.group_id', '=', 'groups.id')
            ->select('players.*', 'users.name as player_name', 'users.id', 'users.name', 'groups.name as group_name', 'users.created_at')
            ->orderBy('users.created_at', 'desc')
            ->paginate(10);

        return view('admin.playerlist', compact('players'));
    }



    public function searchPlayerList(Request $request)
    {
        $query = $request->input('query');
        $players = User::where('role', 1) // Assuming role = 1 for players
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                  ->orWhere('id', 'like', "%$query%")
                  ->orWhere('group_id', 'like', "%$query%");
            })
            ->paginate(10); // Paginate results
    
        // Render table rows dynamically for AJAX
        $table_data = view('partials.player_table', compact('players'))->render();
    
        return response()->json([
            'table_data' => $table_data,
            'pagination' => (string) $players->links(),
        ]);
    }
    
    public function viewPlayer($id)
    {
        $player = DB::table('users')
            ->join('players', 'users.id', '=', 'players.user_id')
            ->leftJoin('groups', 'players.group_id', '=', 'groups.id')
            ->where('users.id', $id)
            ->select(
                'users.id', 
                'users.name', 
                'users.email', 
                'players.address', 
                'players.gender', 
                'players.phoneno', 
                'players.dob', 
                'groups.name as group_name', 
                'users.created_at'
            )
            ->first();
    
        if (!$player) {
            return redirect()->route('admin.playerlist')->with('error', 'Player not found.');
        }
    
        return view('admin.playerdetails', compact('player'));
    }
  
    public function deletePlayer($id)
    {
        // Check if the player exists
        $player = DB::table('players')->where('user_id', $id)->first();
    
        if (!$player) {
            return redirect()->route('admin.playerlist')->with('error', 'Player not found.');
        }
    
        // Delete the player from the database
        DB::table('players')->where('user_id', $id)->delete();
        DB::table('users')->where('id', $id)->delete();
    
        return redirect()->route('admin.playerlist')->with('success', 'Player deleted successfully.');
    }
    
//Training report  

public function trainingReport()
{
    $trainings = DB::table('trainings')
        ->leftJoin('groups', 'trainings.group_id', '=', 'groups.id')
        ->leftJoin('times', 'trainings.time_id', '=', 'times.id') // Join the times table
        ->select(
            'trainings.*', 
            'groups.name as group_name', 
            'times.time as training_time' // Select the time column from the times table
        )
        ->orderBy('trainings.date', 'asc')
        ->paginate(10);


        
    return view('admin.trainingreport', compact('trainings'));
}




public function searchTrainingReportList(Request $request)
{
    $query = $request->input('query');
    $trainings = DB::table('trainings')
        ->leftJoin('groups', 'trainings.group_id', '=', 'groups.id')
        ->leftJoin('times', 'trainings.time_id', '=', 'times.id')
        ->select(
            'trainings.*',
            'groups.name as group_name',
            'times.time as training_time'
        )
        ->when($query, function ($q) use ($query) {
            $q->where('trainings.name', 'like', '%' . $query . '%');
        })
        ->orderBy('trainings.date', 'asc')
        ->paginate(10);

    $table_data = view('partials.training_table', compact('trainings'))->render();
    $pagination = $trainings->links('pagination::bootstrap-4')->render();

    return response()->json([
        'table_data' => $table_data,
        'pagination' => $pagination
    ]);
}

    

    public function viewTraining($id)
    {
        // Fetch training details
        $training = DB::table('trainings')
            ->leftJoin('groups', 'trainings.group_id', '=', 'groups.id')
            ->leftJoin('times', 'trainings.time_id', '=', 'times.id')
            ->select(
                'trainings.*',
                'groups.name as group_name',
                'times.time as training_time'
            )
            ->where('trainings.id', $id)
            ->first();
    
        if (!$training) {
            return redirect()->route('admin.trainingreport')
                ->with('error', 'Training not found.');
        }

    // Decode the JSON image field and correct slashes
    $training->images = $training->image ? array_map(function ($img) {
        return asset('storage/' . str_replace('\\', '/', $img)); // Convert path to URL format
    }, json_decode($training->image, true)) : [];
    
        // Fetch players in the group associated with the training
        $players = DB::table('players')
            ->leftJoin('users', 'players.user_id', '=', 'users.id') // Join with users table to get user name
            ->where('players.group_id', $training->group_id)
            ->select(
                'players.id as player_id',
                'players.user_id',
                'users.name',
                'players.group_id'
            )
            ->get();
    
        // Fetch attendance records for the training
        $attendanceRecords = DB::table('attendances')
            ->where('training_id', $id)
            ->select('player_id', 'attendance')
            ->get();
    
        // Combine players with their attendance records
        $attendanceData = $players->map(function ($player) use ($attendanceRecords) {
            $attendance = $attendanceRecords->firstWhere('player_id', $player->player_id);
            return [
                'player_id' => $player->player_id,
                'user_id' => $player->user_id,
                'name' => $player->name,
                'group_id' => $player->group_id,
                'attendance' => $attendance->attendance ?? 'Pending', // Default to Pending
            ];
        });
    
        return view('admin.trainingdetails', compact('training', 'attendanceData'));
    }
    
    

    

    
    public function generateTrainingReport($id)
    {
        // Fetch the training details from the database
        $training = DB::table('trainings')
            ->leftJoin('groups', 'trainings.group_id', '=', 'groups.id')
            ->leftJoin('times', 'trainings.time_id', '=', 'times.id')
            ->select(
                'trainings.*',
                'groups.name as group_name',
                'times.time as training_time'
            )
            ->where('trainings.id', $id)
            ->first();
    
        // Check if training exists
        if (!$training) {
            return redirect()->route('admin.trainingreport')
                ->with('error', 'Training not found.');
        }
    
        // Define attendance status
        $attendanceSet = DB::table('attendances')
            ->where('training_id', $id)
            ->exists();
    
        $attendanceStatus = $attendanceSet 
            ? '<span style="color: green;">Attendance already set for this training.</span>' 
            : '<span style="color: red;">Attendance not yet set.</span>';
    
        // Fetch players and their attendance for the training
        $players = DB::table('players')
            ->leftJoin('users', 'players.user_id', '=', 'users.id')
            ->leftJoin('attendances', function ($join) use ($id) {
                $join->on('players.id', '=', 'attendances.player_id')
                    ->where('attendances.training_id', '=', $id);
            })
            ->where('players.group_id', $training->group_id)
            ->select(
                'players.id as player_id', 
                'players.user_id',
                'users.name',
                'players.group_id',
                'attendances.attendance as attendance_status'
            )
            ->get();
    
        // Generate attendance table
        $attendanceTable = '';
        foreach ($players as $player) {
            $attendanceTable .= "
                <tr>
                    <td>{$player->player_id}</td>
                    <td>{$player->user_id}</td>
                    <td>{$player->name}</td>
                    <td>{$player->group_id}</td>
                    <td>" . ucfirst($player->attendance_status ?? 'Pending') . "</td>
                </tr>";
        }

        // Decode training images
        $images = !empty($training->image) ? json_decode($training->image, true) : [];

        // Generate images display
        $imagesDisplay = '';
        if (!empty($images)) {
            foreach ($images as $image) {
                $imagePath = url('storage/' . ltrim(str_replace('\\', '/', $image), '/'));
                $imagesDisplay .= "<a href=\"{$imagePath}\" target=\"_blank\">
                                    <img src=\"{$imagePath}\" alt=\"Training Image\" style=\"max-width: 100px; margin-right: 10px;\">
                                   </a>";
            }
        } else {
            $imagesDisplay = '<p>No images available.</p>';
        }
    
        // Define the HTML content for the report 
        $htmlContent = "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Training Report</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 20px;
                }
                .title {
                    text-align: center;
                    font-size: 24px;
                    font-weight: bold;
                    margin-bottom: 20px;
                }
                .table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                }
                .table th, .table td {
                    border: 1px solid #ddd;
                    padding: 8px;
                }
                .table th {
                    background-color: #f2f2f2;
                    text-align: left;
                }
                .images {
                margin-bottom: 20px;
                }
            </style>
        </head>
        <body>
            <div class=\"title\">Training Report</div>
            <table class=\"table\">
                <tr>
                    <th>Training ID:</th>
                    <td>{$training->id}</td>
                </tr>
                <tr>
                    <th>Training Name:</th>
                    <td>{$training->name}</td>
                </tr>
                <tr>
                    <th>Date:</th>
                    <td>" . \Carbon\Carbon::parse($training->date)->format('d-m-Y') . "</td>
                </tr>
                <tr>
                    <th>Time:</th>
                    <td>" . ($training->training_time ?? 'N/A') . "</td>
                </tr>
                <tr>
                    <th>Group:</th>
                    <td>{$training->group_name}</td>
                </tr>
                <tr>
                    <th>Venue:</th>
                    <td>{$training->venue}</td>
                </tr>
                <tr>
                    <th>Images:</th>
                    <td class=\"images\">{$imagesDisplay}</td>
                </tr>
                <tr>
                    <th>Status:</th>
                    <td>" . ucfirst($training->status) . "</td>
                </tr>
                <tr>
                    <th>Remarks:</th>
                    <td>" . ($training->Remark ?? 'Not Updated Yet') . "</td>
                </tr>
                <tr>
                    <th>Attendance Status:</th>
                    <td>{$attendanceStatus}</td>
                </tr>
            </table>
    
            <h3>Player Attendance</h3>
            <table class=\"table\">
                <thead>
                    <tr>
                        <th>Player ID</th>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Group ID</th>
                        <th>Attendance</th>
                    </tr>
                </thead>
                <tbody>
                    {$attendanceTable}
                </tbody>
            </table>
        </body>
        </html>";
    
        // Define the file name
        $fileName = "training_report_{$id}.html";
    
        // Define the headers to download the file
        $headers = [
            'Content-Type' => 'text/html',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];
    
        // Return the response to download the file
        return response($htmlContent, 200, $headers);
    }
    

    
//match report


public function matchReport()
{
    $matches = DB::table('matches')
        ->leftJoin('groups', 'matches.group_id', '=', 'groups.id') // Join groups table
        ->leftJoin('times', 'matches.time_id', '=', 'times.id') // Join times table
        ->select(
            'matches.*', 
            'groups.name as group_name', 
            'times.time as match_time' // Select match time
        )
        ->orderBy('matches.date', 'asc') // Sort by match date
        ->paginate(10); // Paginate the results

    return view('admin.matchreport', compact('matches'));
}



    public function searchMatchReportList(Request $request)
    {
        $query = $request->input('query');
        $matches = ScheduleMatch::with('group')
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'LIKE', "%$query%")
                    ->orWhere('venue', 'LIKE', "%$query%");
            })
            ->paginate(10);

        $tableData = view('partials.match_table', compact('matches'))->render();

        return response()->json([
            'table_data' => $tableData,
            'pagination' => $matches->links('pagination::bootstrap-4')->render(),
        ]);
    }
        
    public function viewMatch($id)
{
    // Fetch match details
    $match = DB::table('matches')
        ->leftJoin('groups', 'matches.group_id', '=', 'groups.id')
        ->leftJoin('times', 'matches.time_id', '=', 'times.id')
        ->select(
            'matches.*',
            'groups.name as group_name',
            'times.time as match_time'
        )
        ->where('matches.id', $id)
        ->first();

    if (!$match) {
        return redirect()->route('admin.matchreport')
            ->with('error', 'Match not found.');
    }

     // Decode the images field
     $match->images = $match->image ? array_map(function ($img) {
        return asset('storage/' . str_replace('\\', '/', $img)); // Convert path to URL format
    }, json_decode($match->image, true)) : [];

    // Fetch players in the group associated with the match
    $players = DB::table('players')
        ->leftJoin('users', 'players.user_id', '=', 'users.id')
        ->where('players.group_id', $match->group_id)
        ->select(
            'players.id as player_id',
            'players.user_id',
            'users.name',
            'players.group_id'
        )
        ->get();

    // Fetch attendance records for the match
    $attendanceRecords = DB::table('attendances')
        ->where('match_id', $id)
        ->select('player_id', 'attendance')
        ->get();

    // Combine players with their attendance records
    $attendanceData = $players->map(function ($player) use ($attendanceRecords) {
        $attendance = $attendanceRecords->firstWhere('player_id', $player->player_id);
        return [
            'player_id' => $player->player_id,
            'user_id' => $player->user_id,
            'name' => $player->name,
            'group_id' => $player->group_id,
            'attendance' => $attendance->attendance ?? 'Pending', // Default to Pending
        ];
    });

    return view('admin.matchdetails', compact('match', 'attendanceData'));
}

    
public function generateMatchReport($id)
{
    // Fetch the match details from the database
    $match = DB::table('matches')
        ->leftJoin('groups', 'matches.group_id', '=', 'groups.id')
        ->leftJoin('times', 'matches.time_id', '=', 'times.id') 
        ->select(
            'matches.*',
            'groups.name as group_name',
            'times.time as match_time' 
        )
        ->where('matches.id', $id)
        ->first();

    // Check if match exists
    if (!$match) {
        return redirect()->route('admin.matchreport')
            ->with('error', 'Match not found.');
    }

    // Define attendance status
    $attendanceSet = DB::table('attendances')
        ->where('match_id', $id)
        ->exists();

    $attendanceStatus = $attendanceSet 
        ? '<span style="color: green;">Attendance already set for this match.</span>' 
        : '<span style="color: red;">Attendance not yet set.</span>';

    // Fetch players and their attendance for the match
    $players = DB::table('players')
        ->leftJoin('users', 'players.user_id', '=', 'users.id')
        ->leftJoin('attendances', function ($join) use ($id) {
            $join->on('players.id', '=', 'attendances.player_id')
                ->where('attendances.match_id', '=', $id);
        })
        ->where('players.group_id', $match->group_id)
        ->select(
            'players.id as player_id',
            'players.user_id',
            'users.name',
            'players.group_id',
            'attendances.attendance as attendance_status'
        )
        ->get();

    // Generate attendance table
        $attendanceTable = '';
        foreach ($players as $player) {
            $attendanceTable .= "
                <tr>
                    <td>{$player->player_id}</td>
                    <td>{$player->user_id}</td>
                    <td>{$player->name}</td>
                    <td>{$player->group_id}</td>
                    <td>" . ucfirst($player->attendance_status ?? 'Pending') . "</td>
                </tr>";
        }

        // Decode training images
        $images = !empty($match->image) ? json_decode($match->image, true) : [];

        // Generate images display
        $imagesDisplay = '';
        if (!empty($images)) {
            foreach ($images as $image) {
                $imagePath = url('storage/' . ltrim(str_replace('\\', '/', $image), '/'));
                $imagesDisplay .= "<a href=\"{$imagePath}\" target=\"_blank\">
                                    <img src=\"{$imagePath}\" alt=\"Match Image\" style=\"max-width: 100px; margin-right: 10px;\">
                                   </a>";
            }
        } else {
            $imagesDisplay = '<p>No images available.</p>';
        }

        // Generate the HTML content for the report
        $htmlContent = "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Match Report</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 20px;
                }
                .title {
                    text-align: center;
                    font-size: 24px;
                    font-weight: bold;
                    margin-bottom: 20px;
                }
                .table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                }
                .table th, .table td {
                    border: 1px solid #ddd;
                    padding: 8px;
                }
                .table th {
                    background-color: #f2f2f2;
                    text-align: left;
                }
            </style>
        </head>
        <body>
            <div class=\"title\">Match Report</div>
            <table class=\"table\">
                <tr>
                    <th>Match ID:</th>
                    <td>{$match->id}</td>
                </tr>
                <tr>
                    <th>Match Name:</th>
                    <td>{$match->name}</td>
                </tr>
                <tr>
                    <th>Date:</th>
                    <td>" . (\Carbon\Carbon::parse($match->date)->format('d-m-Y') ?? 'N/A') . "</td>
                </tr>
                <tr>
                    <th>Time:</th>
                    <td>" . ($match->match_time ?? 'N/A') . "</td>
                </tr>
                <tr>
                    <th>Group:</th>
                    <td>{$match->group_name}</td>
                </tr>
                <tr>
                    <th>Description:</th>
                    <td>" . ($match->description ?? 'No description provided') . "</td>
                </tr>
                <tr>
                    <th>Venue:</th>
                    <td>{$match->venue}</td>
                </tr>
                 <tr>
                    <th>Images:</th>
                    <td class=\"images\">{$imagesDisplay}</td>
                </tr>
                <tr>
                    <th>Status:</th>
                    <td>" . ucfirst($match->status) . "</td>
                </tr>
                <tr>
                    <th>Remarks:</th>
                    <td>" . ($match->Remark ?? 'Not Updated Yet') . "</td>
                </tr>
                <tr>
                    <th>Attendance Status:</th>
                    <td>{$attendanceStatus}</td>
                </tr>
            </table>

            <h3>Player Attendance</h3>
            <table class=\"table\">
                <thead>
                    <tr>
                        <th>Player ID</th>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Group ID</th>
                        <th>Attendance</th>
                    </tr>
                </thead>
                <tbody>
                    {$attendanceTable}
                </tbody>
            </table>
        </body>
        </html>";

        // Define the file name
        $fileName = "match_report_{$id}.html";

        // Define the headers to download the file
        $headers = [
            'Content-Type' => 'text/html',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        // Return the response to download the file
        return response($htmlContent, 200, $headers);
    }


    
//userlist
public function userList()
{
    $roles = [
        0 => 'Coach',
        1 => 'Player',
        2 => 'Admin'
    ];

    $users = User::select('id', 'name', 'email', 'role', 'created_at')
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    return view('admin.userlist', compact('users', 'roles'));
}


public function search(Request $request)
{
    $query = $request->get('query', '');
    $role = $request->get('role', '');

    $users = User::when($query, function ($q) use ($query) {
            $q->where('name', 'like', '%' . $query . '%')
              ->orWhere('email', 'like', '%' . $query . '%');
        })
        ->when($role !== '', function ($q) use ($role) {
            $q->where('role', $role);
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    $table_data = view('admin.partials.user_table', compact('users'))->render();
    $pagination = $users->links('pagination::bootstrap-4')->render();

    return response()->json([
        'table_data' => $table_data,
        'pagination' => $pagination,
    ]);
}

    
    
 //coach  
    public function coachList()
    {
        $coaches = Coach::join('users', 'coaches.user_id', '=', 'users.id')
            ->leftJoin('specializations', 'coaches.specialization_id', '=', 'specializations.id')
            ->select(
                'coaches.id',
                'users.name',
                'specializations.specialization as specialization_name',
                'coaches.created_at'
            )
            ->orderBy('coaches.created_at', 'desc')
            ->paginate(10);
    
        return view('admin.coachlist', compact('coaches'));
    }

    
    public function viewCoach($id)
    {
        $coach = Coach::with(['user'])
            ->where('id', $id)
            ->firstOrFail();
    
        return view('admin.viewcoach', compact('coach'));
    }
    
    public function searchCoachList(Request $request)
    {
        $query = $request->input('query');
        $page = $request->input('page', 1);

        $coaches = Coach::join('users', 'coaches.user_id', '=', 'users.id')
            ->leftJoin('specializations', 'coaches.specialization_id', '=', 'specializations.id')
            ->select(
                'coaches.id',
                'users.name',
                'specializations.specialization as specialization_name',
                'coaches.created_at'
            )
            ->when($query, function ($queryBuilder) use ($query) {
                $queryBuilder->where('users.name', 'LIKE', "%$query%")
                    ->orWhere('specializations.specialization', 'LIKE', "%$query%");
            })
            ->orderBy('coaches.created_at', 'desc')
            ->paginate(10);

        $view = view('admin.partials.coach_table', compact('coaches'))->render();
        $pagination = view('pagination::bootstrap-4', ['paginator' => $coaches])->render();

        return response()->json(['table_data' => $view, 'pagination' => $pagination]);
    }

    public function deleteCoach($id)
    {
        $coach = Coach::findOrFail($id);

        // Optional: Also delete the user record associated with the coach
        $user = $coach->user;
        if ($user) {
            $user->delete();
        }

        // Delete the coach record
        $coach->delete();

        return redirect()->route('admin.coachlist')->with('success', 'Coach deleted successfully.');
    }

//embedded
    // Fetch all schedules for coaches, teams, and players
    public function getAllSchedules()
    {
        $trainings = ScheduleTraining::with(['time', 'group'])
            ->get()
            ->map(function ($training) {
                return [
                    'id' => $training->id,
                    'title' => 'Training: ' . $training->name,
                    'start' => $training->date . 'T' . ($training->time->time ?? '00:00:00'),
                    'group' => $training->group->name ?? 'N/A',
                    'status' => $training->status ?? 'Pending',
                    'type' => 'training', // Important: Add type
                    'color' => '#5bc0de', // Light blue for training
                    'images' => array_map(function ($image) {
                        return asset('storage/training_images/' . basename($image));
                    }, json_decode($training->image, true) ?? []), // Decode image array
                ];
            });

        $matches = ScheduleMatch::with(['time', 'group'])
            ->get()
            ->map(function ($match) {
                return [
                    'id' => $match->id,
                    'title' => 'Match: ' . $match->name,
                    'start' => $match->date . 'T' . ($match->time->time ?? '00:00:00'),
                    'group' => $match->group->name ?? 'N/A',
                    'description' => $match->description ?? 'N/A',
                    'status' => $match->status ?? 'Pending',
                    'type' => 'match', // Important: Add type
                    'color' => '#f56954', // Light red for matches
                    'images' => array_map(function ($image) {
                        return asset('storage/match_images/' . basename($image));
                    }, json_decode($match->image, true) ?? []), // Decode image array
                ];
            });

        $events = $trainings->merge($matches);
        return response()->json($events);
    }

    // Update schedule (drag-and-drop functionality)
    public function updateSchedule(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|integer',
                'start' => 'required|date',
                'type' => 'required|string'
            ]);
    
            if ($validated['type'] === 'training') {
                $schedule = ScheduleTraining::findOrFail($validated['id']);
            } else {
                $schedule = ScheduleMatch::findOrFail($validated['id']);
            }
    
            $schedule->date = date('Y-m-d', strtotime($validated['start']));
            $schedule->save();
    
            return response()->json(['success' => true, 'message' => 'Schedule updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    

    //create coach
    public function createCoach()
    {
        // Fetch all specializations from the database
        $specializations = Specialization::all();  // Assuming you have a Specialization model
    
        // Return the view with the specializations data
        return view('admin.createCoach', compact('specializations'));
    }
    

    public function storeCoach(Request $request)
    {
        // Validate incoming request data
        $validated = $request->validate([
            'user_id' => 'required|unique:users,id|alpha_num|max:255',
            'user_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'gender' => 'required|in:male,female',
            'phoneno' => 'required|regex:/^\+?[0-9]{7,15}$/',
            'dob' => 'required|date|before:today',
            'specialization_id' => 'required|exists:specializations,id',
            'password' => 'required|string|min:8|confirmed',  // Validation for password
        ]);
    
        // Create a new user (with the password hashed)
        $user = User::create([
            'name' => $validated['user_name'],
            'email' => $validated['user_name'] . '@example.com',  // You can customize this email logic
            'password' => bcrypt($validated['password']),  // Hash the password before saving
            'role' => 0,  // Role set to 0 for coach
        ]);
    
        // Now create the coach linked to the user
        $coach = new Coach();
        $coach->user_id = $user->id;  // Use the ID of the newly created user
        $coach->user_name = $validated['user_name'];
        $coach->address = $validated['address'];
        $coach->gender = $validated['gender'];
        $coach->phoneno = $validated['phoneno'];
        $coach->dob = $validated['dob'];
        $coach->specialization_id = $validated['specialization_id'];
        $coach->save();
    
        // Redirect back with a success message
        return redirect()->route('admin.coach.list')->with('success', 'Coach added successfully! The user can now log in with the password you provided.');
    }
    
        
    



    public function getScheduleAttendance($scheduleId)
    {
        try {
            // Fetch attendance records matching the schedule ID
            $attendanceRecords = DB::table('attendances')
                ->where(function ($query) use ($scheduleId) {
                    $query->where('training_id', $scheduleId)
                          ->orWhere('match_id', $scheduleId);
                })
                ->select('player_name', 'attendance') // Only fetch necessary fields
                ->get();
    
            // Return the attendance data or an empty array
            return response()->json($attendanceRecords, 200);
        } catch (\Exception $e) {
            // Log any server errors for debugging
            Log::error("Error fetching attendance: " . $e->getMessage());
            return response()->json(['error' => 'Server error occurred'], 500);
        }
    }
    




   



























    //Admin Profile
    public function profile()
    {
        $id = Auth::user()->admin->id;
        $profile = Admin::with('user')
            ->where('user_id', $id)
            ->get();
        return view('admin.profile.overview', compact('profile'));
    }

    public function adminsetting()
    {
        $id = Auth::user()->admin->id;
        $profile = Admin::with('user')
            ->where('user_id', $id)
            ->get();

        return view('admin.profile.setting', compact('profile'));
    }
    public function adminupdate(Request $request, $id)
    {

        $user = User::findOrFail($id);

        // dd($request->all());
        $request->validate([
            'Name' => ['required', 'string', 'max:255'],
        ]);

        $user->update([
            'name' => $request->Name,
            'email' => $request->email,
            'updated_at' => now(),
        ]);


        return to_route('adminprofile');
    }

    public function adminpass()
    {
        $id = Auth::user()->admin->id;
        $profile = Admin::with('user')
            ->where('user_id', $id)
            ->get();

        return view('admin.profile.security', compact('profile'));
    }

    public function adminpassupdate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'password' => Hash::make($request->password),
            'updated_at' => now(),
        ]);
        return to_route('adminprofile');
    }

    //Player Profile
    public function playerprofile($id)
    {
        $profile = Player::with('specialization', 'user')
            ->findOrFail($id);

        // $user = Player::findOrFail($id);
        // dd($user->id);
        return view('admin.playerprofile.overview', compact('profile'));
    }

    public function admindocsetting($id)
    {
        $profile = Player::with('specialization', 'user')
            ->findOrFail($id);
        $Specializations = Specialization::all();
        return view('admin.playerprofile.setting', compact('profile', 'Specializations'));
    }
    public function admindocupdate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        // dd($request->all());

        $request->validate([
            'Name' => ['max:255'],
            'phoneno' => ['max:10'],
            'address' => ['max:255'],
            'dob' => ['before:tomorrow'],
        ]);

        $user->update([
            'name' => $request->Name,
            'updated_at' => now(),
        ]);

        $user->player->update([
            'phoneno' => $request->phoneno,
            'gender' => $request->gender,
            'address' => $request->address,
            'specialization_id' => $request->specialization,
            'dob' => $request->dob,
            'updated_at' => now(),
        ]);

        return back();
    }

    public function admindocpass($id)
    {
        $profile = Player::with('specialization', 'user')
            ->findOrFail($id);

        return view('admin.playerprofile.security', compact('profile'));
    }

    public function admindocpassupdate(Request $request, $id)
    {
        $user = User::findOrFail($id);


        $user->update([
            'password' => Hash::make($request->password),
            'updated_at' => now(),
        ]);
        return back();
    }

    public function admindocemail(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'email' => ['string', 'email', 'max:255', new DifferentEmail($user->email), 'unique:users'],
        ]);
        $user->update([
            'email' => $request->email,
            'updated_at' => now(),
        ]);
        return back();
    }


    //Coach Profile
    public function coachprofile($id)
    {
        $profile = Coach::with('user')
            ->findOrFail($id);

        // $user = Player::findOrFail($id);
        // dd($user->id);
        return view('admin.coachprofile.overview', compact('profile'));
    }

    public function coachesetting($id)
    {
        $profile = Coach::with('user')
            ->findOrFail($id);
        return view('admin.coachprofile.setting', compact('profile'));
    }
    public function coachupdate(Request $request, $id)
    {

        $user = User::findOrFail($id);
        // dd($user->player);

        // dd($request->all());
        $request->validate([
            'Name' => ['max:255'],
            'phoneno' => ['max:10'],
            'address' => ['max:255'],
            'dob' => ['before:tomorrow'],
        ]);

        $user->update([
            'name' => $request->Name,
            'updated_at' => now(),
        ]);

        $user->coach->update([
            'phoneno' => $request->phoneno,
            'gender' => $request->gender,
            'address' => $request->address,
            'dob' => $request->dob,
            'updated_at' => now(),
        ]);

        return back();
    }

    public function coachpass($id)
    {
        $profile = Coach::with('user')
            ->findOrFail($id);

        return view('admin.coachprofile.security', compact('profile'));
    } 

    public function coachpassupdate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'password' => Hash::make($request->password),
            'updated_at' => now(),
        ]);
        return back();
    }

    public function coachemailupdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'email' => ['string', 'email', 'max:255', new DifferentEmail($user->email), 'unique:users'],
        ]);
        $user->update([
            'email' => $request->email,
            'updated_at' => now(),
        ]);
        return back();
    }








}
