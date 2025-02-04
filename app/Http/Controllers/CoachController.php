<?php

namespace App\Http\Controllers;

use Stripe\Stripe;
use Stripe\Charge;
use App\Http\Controllers\Controller;
use App\Models\ScheduleTraining;
use App\Models\ScheduleMatch;
use App\Models\Attendance;
use App\Models\Time;
use App\Models\Coach;
use App\Models\Notification;
use App\Models\Specialization;
use App\Models\Player;
use App\Models\User;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Rules\TomorrowOrLater;
use App\Rules\DifferentEmail;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;



class CoachController extends Controller
{
    public function userindex()
    {
        $scheduleTrainingList = ScheduleTraining::with(['player.user', 'time']) // Added 'time'
            ->where('date', '>=', now()) // Filter upcoming dates
            ->orderBy('date', 'asc')
            ->orderBy('time_id', 'asc') // Use related 'time' field
            ->take(3)
            ->get();

        $scheduleMatchList = ScheduleMatch::with(['player.user', 'time']) // Added 'time'
            ->where('date', '>=', now()) // Filter upcoming dates
            ->orderBy('date','asc')
            ->orderBy('time_id', 'asc') // Use related 'time' field
            ->take(3)
            ->get();

        $upcomingSchedules = $scheduleTrainingList->merge($scheduleMatchList)->sortBy('date');

        $scheduleTrainingStatus = ScheduleTraining::with(['player.user', 'time']) // Added 'time'
            ->orderBy('date', 'asc')
            ->orderBy('time_id', 'asc') // Use related 'time' field
            ->take(3)
            ->get();

        $scheduleMatchStatus = ScheduleMatch::with(['player.user', 'time']) // Added 'time'
            ->orderBy('date', 'asc')
            ->orderBy('time_id', 'asc') // Use related 'time' field
            ->take(3)
            ->get();

        $schedulestatus = $scheduleTrainingStatus->merge($scheduleMatchStatus);

        $schedulesTrainingSchedule = ScheduleTraining::with(['player.user', 'time']) // Added 'time'
            ->orderBy('date', 'asc')
            ->orderBy('time_id', 'asc') // Use related 'time' field
            ->limit(5)
            ->get();

        $schedulesMatchSchedule = ScheduleMatch::with(['player.user', 'time']) // Added 'time'
            ->orderBy('date', 'asc')
            ->orderBy('time_id', 'asc') // Use related 'time' field
            ->limit(5)
            ->get();

        $scheduleschedule = $schedulesTrainingSchedule->merge($schedulesMatchSchedule)->sortBy('date');

        // Fetch player data grouped by group name
        $groupPlayers = DB::table('groups')
            ->leftJoin('players', 'groups.id', '=', 'players.group_id')
            ->select(
                'groups.name as group_name',
                DB::raw('COUNT(DISTINCT players.id) as total_players')
            )
            ->groupBy('groups.name')
            ->get();


        // Fetch training and match schedules grouped by group name
        $groupSchedules = DB::table('groups')
            ->leftJoin('trainings', 'groups.id', '=', 'trainings.group_id')
            ->leftJoin('matches', 'groups.id', '=', 'matches.group_id')
            ->select(
                'groups.name as group_name',
                DB::raw('COUNT(DISTINCT trainings.id) as training_schedules'),
                DB::raw('COUNT(DISTINCT matches.id) as match_schedules')
            )
            ->groupBy('groups.name')
            ->get();


        $doc1 = Player::with('user')
            ->orderBy('id', 'asc')
            ->limit(1)
            ->get();

        $doc2 = Player::with('user')
            ->orderByDesc('id')
            ->limit(1)
            ->get();


        // Return the view with the updated variables
        return view('user.index', compact(
            'schedulestatus',
            'scheduleschedule',
            'upcomingSchedules',
            'groupSchedules',
            'groupPlayers',
            'doc1',
            'doc2'
        ));
    

    }



    //list
    public function traininglist()
    {
        $scheduleTrainingList = ScheduleTraining::with(['player', 'time']) // Include 'time' relationship
            ->orderBy('date') // Use 'date' column from 'ScheduleTraining'
            ->orderBy('time_id') // Use 'time' column from related 'times' table
            ->paginate(10);
    
        $trainings = ScheduleTraining::with('time')->get(); // Fetch trainings with related times
        
        $groups = Group::all(); // Fetch all groups for the dropdown filter
    
        return view('user.training-list', compact('scheduleTrainingList', 'trainings', 'groups'));
    }
    
    
    
    public function matchList()
    {
        $scheduleMatchList = ScheduleMatch::with(['player', 'time']) // Include 'time' relationship
        ->orderBy('date') // Use 'date' column from 'ScheduleTraining'
        ->orderBy('time_id') // Use 'time' column from related 'times' table
        ->paginate(10);

        $matches = ScheduleMatch::with('time')->get(); // Fetch trainings with related times

        $groups = Group::all(); // Fetch all groups for the dropdown filter

        return view('user.match-list', compact('scheduleMatchList', 'matches', 'groups'));
        }
        
    
    
    //create
    public function createTraining()
    {
        $times = Time::all();
        $groups = Group::all();

        return view('user.booking-training', compact('times', 'groups'));
    }

    public function createMatch()
    {
        $times = Time::all();
        $groups = Group::all();
        
        return view('user.booking-match', compact('times', 'groups'));
    }
    
    //store & notification
    public function storeTraining(Request $request)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|max:255',
            'date' => 'required|date|after_or_equal:today', 
            'time_id' => 'required|exists:times,id',
            'group_id' => 'required|exists:groups,id',
            'venue' => 'required|max:255',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate multiple images
        ]);

        try {

            $imagePaths = [];

            // Handle multiple image uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    // Get the original file name
                    $originalName = $image->getClientOriginalName();
    
                    // Save the image with the original file name
                    $imagePath = $image->storeAs('public/training_images', $originalName);
    
                    // Remove 'public/' from the path
                    $relativePath = str_replace('public/', '', $imagePath);
    
                    $imagePaths[] = $relativePath; // Store the relative path for later use
                }
            }

            $training = ScheduleTraining::create([
                'name' => $request->name,
                'date' => $request->date,
                'time_id' => $request->time_id,
                'group_id' => $request->group_id,
                'venue' => $request->venue,
                'image' => json_encode($imagePaths), // Save multiple image paths as JSON
            ]);

            $players = Player::where('group_id', $request->group_id)->get();
            foreach ($players as $player) {
                Notification::create([
                    'user_id' => $player->user_id,
                    'message' => "New training schedule: {$training->name} on {$training->date}",
                    'is_read' => false,
                ]);
            }
    
            return redirect()->route('training-list')->with('success', 'Training created successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function storeMatch(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'date' => 'required|date|after_or_equal:today',
            'time_id' => 'required|exists:times,id',
            'group_id' => 'required|exists:groups,id',
            'description' => 'required|max:1000',
            'venue' => 'required|max:255',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate multiple images
        ]);

    
        try {
 
            $imagePaths = [];

            // Handle multiple image uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    // Get the original file name
                    $originalName = $image->getClientOriginalName();
    
                    // Save the image with the original file name
                    $imagePath = $image->storeAs('public/match_images', $originalName);
    
                    // Remove 'public/' from the path
                    $relativePath = str_replace('public/', '', $imagePath);
    
                    $imagePaths[] = $relativePath; // Store the relative path for later use
                }
            }

            $match = ScheduleMatch::create([
                'name' => $request->name,
                'date' => $request->date,
                'time_id' => $request->time_id,
                'group_id' => $request->group_id,
                'description' => $request->description,
                'venue' => $request->venue,
                'image' => json_encode($imagePaths), // Save multiple image paths as JSON
                'status' => 'Pending',
            ]);
    
            $players = Player::where('group_id', $request->group_id)->get();
            foreach ($players as $player) {
                Notification::create([
                    'user_id' => $player->user_id,
                    'message' => "New match schedule: {$match->name} on {$match->date}",
                    'is_read' => false,
                ]);
            }
    
            return redirect()->route('match-list')->with('success', 'Match created successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    
    
//profile
    public function profile()
    {
        $id = Auth::user()->coach->id;

        $profile = Coach::with('user')
            ->where('user_id', $id)
            ->get();
        // dd($profile);
        // dd($schedule);
        return view('user.profile', compact('profile'));
    }

    public function usersetting()
    {
        $id = Auth::user()->coach->id;
        $profile = Coach::with('user')
            ->where('user_id', $id)
            ->get();
        return view('user.profile-setting', compact('profile'));
    }

    public function update(Request $request, $id)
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

        // dd($user->name);


        $user->coach->update([
            'phoneno' => $request->phoneno,
            'gender' => $request->gender,
            'address' => $request->address,
            'dob' => $request->dob,
            'updated_at' => now(),
        ]);

        return to_route('profile');
    }

    public function usersecurity()
    {
        $id = Auth::user()->coach->id;
        $profile = Coach::with('user')
            ->where('user_id', $id)
            ->get();

        return view('user.security', compact('profile'));
    }

    public function userpassupdate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'password' => Hash::make($request->password),
            'updated_at' => now(),
        ]);
        return to_route('profile');
    }

    public function useremailupdate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'email' => ['string', 'email', 'max:255', new DifferentEmail($user->email), 'unique:users'],
        ]);
        $user->update([
            'email' => $request->email,
            'updated_at' => now(),
        ]);
        return to_route('profile');
    }

//scheduletraininglist

    public function scheduleTrainingList(Request $request)
    {
        $trainings = ScheduleTraining::with(['group', 'time'])->orderBy('date', 'asc')->paginate(10); // Fetch all training schedules
        return view('user.training-list', compact('trainings'));
    }

    public function scheduleMatchList(Request $request)
    {
        $matches = ScheduleMatch::with(['group', 'time'])->orderBy('date', 'asc')->paginate(10); // Fetch all training schedules
        return view('user.match-list', compact('matches'));
    }


//search
    public function searchTrainingList(Request $request)
    {
        $query = $request->get('query', '');
        $trainings = ScheduleTraining::with(['group', 'time'])
            ->when($query, function ($queryBuilder) use ($query) {
                $queryBuilder->where('name', 'like', "%{$query}%")
                    ->orWhere('venue', 'like', "%{$query}%")
                    ->orWhere('date', 'like', "%{$query}%")
                    ->orWhereHas('time', function ($subQuery) use ($query) {
                        $subQuery->where('time', 'like', "%{$query}%");
                    })
                    ->orWhereHas('group', function ($subQuery) use ($query) {
                        $subQuery->where('name', 'like', "%{$query}%");
                    });
            })
            ->orderBy('date', 'asc')
            ->paginate(10);
    
        return response()->json([
            'data' => $trainings->items(),
            'pagination' => $trainings->links('vendor.pagination.bootstrap-4')->render(),
            'current_page' => $trainings->currentPage(),
            'per_page' => $trainings->perPage(),
        ]);
    }

    public function searchMatchList(Request $request)
    {
        $query = $request->get('query', '');
        $matches = ScheduleMatch::with(['group', 'time'])
            ->when($query, function ($queryBuilder) use ($query) {
                $queryBuilder->where('name', 'like', "%{$query}%")
                    ->orWhere('venue', 'like', "%{$query}%")
                    ->orWhere('date', 'like', "%{$query}%")
                    ->orWhereHas('time', function ($timeQuery) use ($query) {
                        $timeQuery->where('time', 'like', "%{$query}%");
                    })
                    ->orWhereHas('group', function ($groupQuery) use ($query) {
                        $groupQuery->where('name', 'like', "%{$query}%");
                    });
            })
            ->orderBy('date', 'asc')
            ->paginate(10);
    
        return response()->json([
            'data' => $matches->items(),
            'pagination' => $matches->links('vendor.pagination.bootstrap-4')->render(),
            'current_page' => $matches->currentPage(),
            'per_page' => $matches->perPage(),
        ]);
    }
    



//show
    public function showTraining($id)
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
        $times = Time::all();

         // Check if attendance has already been set for this training
        $attendanceSet = Attendance::where('training_name', $id)->exists();

        // Pass the data to the view
        return view('user.training-detail', compact('training', 'times', 'attendanceSet'));
    }

    public function showMatch($id)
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
        $times = Time::all();

         // Check if attendance has already been set for this match
        $attendanceSet = Attendance::where('match_name', $id)->exists();

        // Pass the data to the view
        return view('user.match-detail', compact('match', 'times', 'attendanceSet'));
    }


    public function getRemarkAttribute($value)
    {
        return $value ?? 'Not Updated Yet';
    }
    

    //update 
    public function updateTraining(Request $request, $id)
    {
        try {
            // Validate the input
            $request->validate([
                'name' => 'required|string|max:255',
                'date' => 'required|date',
                'time_id' => 'required|exists:times,id',
                'venue' => 'required|string|max:255',
                'remark' => 'nullable|string|max:255', // Allow null or a valid string
                'status' => 'required|string|in:Pending,Approved,Cancelled',
            ]);

            // Find and update the training
            $training = ScheduleTraining::findOrFail($id);
            $training->update([
                'name' => $request->name,
                'date' => $request->date,
                'time_id' => $request->time_id, // Ensure time is passed correctly
                'venue' => $request->venue,
                'Remark' => $request->Remark ?? $training->remark, // Retain the old value if Remark is not provided
                'status' => $request->status,
            ]);

            return response()->json(['success' => true, 'message' => 'Training updated successfully!']);
        } catch (\Exception $e) {
            // Return error response
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateMatch(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'date' => 'required|date',
                'time_id' => 'required|exists:times,id',
                'description' => 'nullable|string|max:1000',
                'venue' => 'required|string|max:255',
                'remark' => 'nullable|string|max:255', // Allow null or a valid string
                'status' => 'required|string|in:Pending,Approved,Cancelled',
            ]);

            $match = ScheduleMatch::findOrFail($id);
            $match->update([
                'name' => $request->name,
                'date' => $request->date,
                'time_id' => $request->time_id,
                'description' => $request->description,
                'venue' => $request->venue,
                'Remark' => $request->Remark ?? $match->remark, // Retain the old value if Remark is not provided
                'status' => $request->status, // Ensure status is updated
            ]);

            return response()->json(['success' => true, 'message' => 'Match updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    } 

    public function updateMatchResult(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'result' => 'required|string|max:255',
            ]);
    
            $match = ScheduleMatch::findOrFail($id);
            $match->result = $validated['result'];
            $match->save();
    
            return response()->json(['success' => true, 'message' => 'Match result updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }
    
     

//update training report 
    public function updateTrainingReport(Request $request, $id)
    {
        // Validate the input
        $request->validate([
            'docmsg' => 'required|string|max:1000', // Ensure the report message is present and valid
        ]);
    
        // Find the training by ID
        $training = ScheduleTraining::find($id);
    
        // Update the report message
        $training->DocMsg = $request->docmsg;
        $training->updated_at = now();
        $training->update();
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Training report updated successfully!');
    }
    
    public function updateMatchReport(Request $request, $id)
    {
        // Validate the input
        $request->validate([
            'docmsg' => 'required|string|max:1000', // Ensure the report message is present and valid
        ]);
    
        // Find the match by ID
        $match = ScheduleMatch::find($id);
    
        // Check if the match exists
        if (!$match) {
            return redirect()->back()->with('error', 'Match not found!');
        }
    
        // Update the report message
        $match->DocMsg = $request->docmsg;
        $match->updated_at = now();
        $match->save(); // Save changes to the database
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Match report updated successfully!');
    }
    

// Approved All Schedules
    public function approvedSchedulesAll(Request $request)
    {
        // Fetch Approved Trainings
        $approvedTrainings = ScheduleTraining::with('group', 'time')
            ->where('status', 'Approved')
            ->get()
            ->map(function ($item) {
                $item->setAttribute('type', 'Training'); // Dynamically add the 'type' property
                return $item;
            });

        // Fetch Approved Matches
        $approvedMatches = ScheduleMatch::with('group', 'time')
            ->where('status', 'Approved')
            ->get()
            ->map(function ($item) {
                $item->setAttribute('type', 'Match'); // Dynamically add the 'type' property
                return $item;
            });

        // Combine and paginate both data sets
        $approvedSchedules = $approvedTrainings->merge($approvedMatches)->sortBy('date');

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $approvedSchedules->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedSchedules = new LengthAwarePaginator(
            $currentItems,
            $approvedSchedules->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('user.approvedSchedulesAll', compact('paginatedSchedules'));
    }



    //search approve all
    public function searchApprovedSchedulesAll(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->get('query', '');
            $perPage = 10; // Define the number of items per page

            // Fetch Approved Training Schedules
            $trainingData = ScheduleTraining::with('group', 'time')
                ->where('status', 'Approved')
                ->when($query, function ($queryBuilder) use ($query) {
                    return $queryBuilder->where(function ($subQuery) use ($query) {
                        $subQuery->where('name', 'like', "%{$query}%")
                            ->orWhere('venue', 'like', "%{$query}%")
                            ->orWhere('date', 'like', "%{$query}%")
                            ->orWhereHas('time', function ($timeQuery) use ($query) {
                                $timeQuery->where('time', 'like', "%{$query}%");
                            })
                            ->orWhereHas('group', function ($groupQuery) use ($query) {
                                $groupQuery->where('name', 'like', "%{$query}%");
                            });
                    });
                })
                ->orderBy('date', 'asc')
                ->paginate($perPage, ['*'], 'trainingPage');

            // Fetch Approved Match Schedules
            $matchData = ScheduleMatch::with('group', 'time')
                ->where('status', 'Approved')
                ->when($query, function ($queryBuilder) use ($query) {
                    return $queryBuilder->where(function ($subQuery) use ($query) {
                        $subQuery->where('name', 'like', "%{$query}%")
                            ->orWhere('venue', 'like', "%{$query}%")
                            ->orWhere('date', 'like', "%{$query}%")
                            ->orWhereHas('time', function ($timeQuery) use ($query) {
                                $timeQuery->where('time', 'like', "%{$query}%");
                            })
                            ->orWhereHas('group', function ($groupQuery) use ($query) {
                                $groupQuery->where('name', 'like', "%{$query}%");
                            });
                    });
                })
                ->orderBy('date', 'asc')
                ->paginate($perPage, ['*'], 'matchPage');

            // Combine Data
            $combinedData = $trainingData->getCollection()->merge($matchData->getCollection())->sortBy('date');
            
            // Generate Table Rows
            $output = '';
            if ($combinedData->count() > 0) {
                $index = 1;
                foreach ($combinedData as $item) {
                    $output .= '
                        <tr>
                            <td>' . $index++ . '</td>
                            <td>' . ($item instanceof ScheduleTraining ? 'Training' : 'Match') . '</td>
                            <td>' . $item->name . '</td>
                            <td>' . date('d-m-Y', strtotime($item->date)) . '</td>
                            <td>' . ($item->time->time ?? 'N/A') . '</td>
                            <td>' . ($item->group->name ?? 'N/A') . '</td>
                            <td>' . ($item->venue ?? 'N/A') . '</td>
                            <td><span class="badge badge-light-success">Completed</span></td>
                        </tr>';
                }
            } else {
                $output = '
                    <tr>
                        <td colspan="8" class="text-center">No approved schedules found.</td>
                    </tr>';
            }

            // Combine Pagination for Training and Match Schedules
            $pagination = $trainingData->appends(['query' => $query])->links('vendor.pagination.bootstrap-4')->render()
                . $matchData->appends(['query' => $query])->links('vendor.pagination.bootstrap-4')->render();

            return response()->json([
                'table_data' => $output,
                'pagination' => $pagination,
            ]);
        }
    }


    

    //allSchedule
    public function allSchedule()
    {
        $scheduleTrainingList = ScheduleTraining::with(['player'])
            ->orderBy('date') // Ensure column name matches database
            ->orderBy('time')
            ->get();

        $scheduleMatchList = ScheduleMatch::with(['player'])
            ->orderBy('date') // Ensure column name matches database
            ->orderBy('time')
            ->get();

        $combinedSchedules = $scheduleTrainingList->merge($scheduleMatchList)->sortBy('date');

        return view('user.allSchedule', compact('combinedSchedules'));
    }

//search all schedule
    public function searchAllSchedule(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->get('query');

            $scheduleTrainingList = ScheduleTraining::with(['player'])
                ->when($query, function ($queryBuilder) use ($query) {
                    $queryBuilder->where('name', 'like', "%{$query}%")
                        ->orWhere('date', 'like', "%{$query}%")
                        ->orWhere('venue', 'like', "%{$query}%");
                })
                ->orderBy('date')
                ->orderBy('time')
                ->get();

            $scheduleMatchList = ScheduleMatch::with(['player'])
                ->when($query, function ($queryBuilder) use ($query) {
                    $queryBuilder->where('name', 'like', "%{$query}%")
                        ->orWhere('date', 'like', "%{$query}%")
                        ->orWhere('venue', 'like', "%{$query}%");
                })
                ->orderBy('date')
                ->orderBy('time')
                ->get();

            $combinedSchedules = $scheduleTrainingList->merge($scheduleMatchList)->sortBy('date');

            $output = '';
            if ($combinedSchedules->count() > 0) {
                foreach ($combinedSchedules as $index => $schedule) {
                    $rowCount = $index + 1;
                    $output .= '
                    <tr>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . $rowCount . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . $schedule->name . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . date('d-m-Y', strtotime($schedule->date)) . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . ($schedule->time->time ?? 'N/A') . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . ($schedule->venue ?? 'N/A') . '</a></td>
                        <td>' . (
                            $schedule->status == 'Approved' ? '<span class="badge badge-light-success fs-8 fw-bolder my-2">Completed</span>' :
                            ($schedule->status == 'Cancelled' ? '<span class="badge badge-light-danger fs-8 fw-bolder my-2">Rejected</span>' :
                                ($schedule->status == 'Rescheduled' ? '<span class="badge badge-danger fs-8 fw-bolder my-2">Rescheduled</span>' :
                                    '<span class="badge badge-light-warning fs-8 fw-bolder my-2">In Progress</span>')
                            )
                        ) . '</td>
                        <td>
                            <div class="d-flex justify-content-end flex-shrink-0">
                                <a href="' . route('scheduleDetail.show', $schedule->id) . '" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                                    <span class="svg-icon svg-icon-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z" fill="black" />
                                            <path opacity="0.3" d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z" fill="black" />
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </td>
                    </tr>';
                }
            } else {
                $output = '
                <tr>
                    <td align="center" colspan="7">No Data Found</td>
                </tr>';
            }

            return response()->json(['table_data' => $output]);
        }
    }



//upcoming schedule
    public function upcomingSchedules()
    {
        // Fetch upcoming training schedules
        $trainingSchedules = ScheduleTraining::with(['group', 'time'])
            ->where('date', '>=', now()) // Only upcoming dates
            ->orderBy('date', 'asc')
            ->orderBy('time_id', 'asc')
            ->take(5)
            ->get();

        // Fetch upcoming match schedules
        $matchSchedules = ScheduleMatch::with(['group', 'time'])
            ->where('date', '>=', now()) // Only upcoming dates
            ->orderBy('date', 'asc')
            ->orderBy('time_id', 'asc')
            ->take(5)
            ->get();


        // Return the view with upcoming schedules
        return view('coach.upcoming-schedules', compact('upcomingSchedules'));
    }




    public function statuslist()
    {
        return view('user.training-list'); // Update the view path to the correct one for the training list
    }

    public function searchstatuslist(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->get('query');
            $coachId = Auth::user()->coach->id; // Get the logged-in coach's ID

            if ($query != '') {
                $data = ScheduleTraining::with('group', 'time')
                    ->where('group_id', $coachId) // Filter by the coach's group ID
                    ->when($query, function ($query, $search) {
                        return $query->where(function ($query) use ($search) {
                            $query
                                ->orWhereHas('time', function ($query) use ($search) {
                                    $query->where('time', 'like', "%{$search}%");
                                })
                                ->orWhere('date', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
                        });
                    })
                    ->orderBy('date')
                    ->orderBy('time')
                    ->paginate(10);
            } else {
                $data = ScheduleTraining::with('group', 'time')
                    ->where('group_id', $coachId) // Filter by the coach's group ID
                    ->orderBy('date')
                    ->orderBy('time')
                    ->paginate(10);
            }

            $output = '';
            $rowCount = ($data->currentPage() - 1) * $data->perPage() + 1;

            if ($data->isNotEmpty()) {
                foreach ($data as $row) {
                    $output .= '
                    <tr>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . $rowCount . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . $row->name . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . date('d-m-Y', strtotime($row->date)) . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . $row->time->time . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . $row->group->name . '</a></td>
                        <td>
                            <div class="d-flex justify-content-end flex-shrink-0">
                                <a href="' . route('trainingdetail.show', [$row->id]) . '" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                                    <span class="svg-icon svg-icon-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z" fill="black" />
                                            <path opacity="0.3" d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z" fill="black" />
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </td>
                    </tr>';
                    $rowCount++;
                }
            } else {
                $output = '
                <tr>
                    <td align="center" colspan="6">No Data Found</td>
                </tr>';
            }

            return response()->json(['table_data' => $output, 'pagination' => (string) $data->links('vendor.pagination.bootstrap-4')]);
        }

        
    }

    public function matchStatusList()
    {
        return view('user.match-list'); // Update the view path to the correct one for the match list
    }
    
    public function searchMatchStatusList(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->get('query');
            $coachId = Auth::user()->coach->id; // Get the logged-in coach's ID
    
            if ($query != '') {
                $data = ScheduleMatch::with('group', 'time')
                    ->where('group_id', $coachId) // Filter by the coach's group ID
                    ->when($query, function ($query, $search) {
                        return $query->where(function ($query) use ($search) {
                            $query
                                ->orWhereHas('time', function ($query) use ($search) {
                                    $query->where('time', 'like', "%{$search}%");
                                })
                                ->orWhere('date', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
                        });
                    })
                    ->orderBy('date')
                    ->orderBy('time')
                    ->paginate(10);
            } else {
                $data = ScheduleMatch::with('group', 'time')
                    ->where('group_id', $coachId) // Filter by the coach's group ID
                    ->orderBy('date')
                    ->orderBy('time')
                    ->paginate(10);
            }
    
            $output = '';
            $rowCount = ($data->currentPage() - 1) * $data->perPage() + 1;
    
            if ($data->isNotEmpty()) {
                foreach ($data as $row) {
                    $output .= '
                    <tr>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . $rowCount . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . $row->name . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . date('d-m-Y', strtotime($row->date)) . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . $row->time->time . '</a></td>
                        <td><a class="text-dark fw-bolder text-hover-primary d-block fs-6">' . $row->group->name . '</a></td>
                        <td>
                            <div class="d-flex justify-content-end flex-shrink-0">
                                <a href="' . route('matchdetail.show', [$row->id]) . '" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                                    <span class="svg-icon svg-icon-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z" fill="black" />
                                            <path opacity="0.3" d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z" fill="black" />
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </td>
                    </tr>';
                    $rowCount++;
                }
            } else {
                $output = '
                <tr>
                    <td align="center" colspan="6">No Data Found</td>
                </tr>';
            }
    
            return response()->json(['table_data' => $output, 'pagination' => (string) $data->links('vendor.pagination.bootstrap-4')]);
        }
    }
    

    // List all players
    public function listPlayers()
    {
        // Fetch players with groups and apply pagination
        $players = Player::query()
            ->join('users', 'players.user_id', '=', 'users.id')
            ->leftJoin('groups', 'players.group_id', '=', 'groups.id')
            ->select(
                'players.id',
                'users.name as player_name',
                'groups.name as group_name',
                'players.created_at'
            )
            ->orderBy('players.created_at', 'desc')
            ->paginate(10);

        // Fetch all groups for the filter dropdown 
        $groups = Group::all();

        return view('user.player-list', compact('players', 'groups'));
    }



    // Search and filter players dynamically
    public function searchPlayers(Request $request)
    {
        $query = $request->get('query', ''); // Search query
        $groupId = $request->get('group_id', ''); // Group filter

        $players = Player::query()
            ->join('users', 'players.user_id', '=', 'users.id')
            ->leftJoin('groups', 'players.group_id', '=', 'groups.id')
            ->select(
                'players.id',
                'users.name as player_name',
                'groups.name as group_name',
                'players.created_at'
            )
            ->when($query, function ($q) use ($query) {
                $q->where('users.name', 'LIKE', "%{$query}%");
            })
            ->when($groupId, function ($q) use ($groupId) {
                $q->where('players.group_id', $groupId);
            })
            ->orderBy('players.created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'table_data' => view('partials.player_table', compact('players'))->render(),
            'pagination' => $players->appends([
                'query' => $query,
                'group_id' => $groupId,
            ])->links('pagination::bootstrap-4')->render(),
        ]);
    }







    // Filter players by group dynamically
    public function filterPlayerByGroup(Request $request)
    {
        try {
            $query = $request->input('query', '');
            $groupId = $request->input('group_id', null);

            $players = Player::query()
                ->join('users', 'players.user_id', '=', 'users.id')
                ->leftJoin('groups', 'players.group_id', '=', 'groups.id')
                ->select(
                    'players.id',
                    'users.name as player_name',
                    'groups.name as group_name',
                    'players.created_at'
                )
                ->when($query, function ($q) use ($query) {
                    $q->where('users.name', 'LIKE', "%{$query}%");
                })
                ->when($groupId, function ($q) use ($groupId) {
                    $q->where('players.group_id', $groupId);
                })
                ->orderBy('players.created_at', 'desc')
                ->paginate(10);

            return response()->json([
                'table_data' => view('user.player-list', compact('players'))->render(),
                'pagination' => (string) $players->links('pagination::bootstrap-4'),
            ]);
        } catch (\Exception $e) {
            \Log::error('FilterPlayerByGroup Error: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred. Please check the logs.'], 500);
        }
    }



    // View a single player's details
    public function viewPlayer($id)
    {
        $player = Player::with('group')->findOrFail($id); // Fetch player along with their group
        return view('user.player-details', compact('player')); // Pass the player data to the view
    }

    public function deletePlayer($id)
    {
        try {
            // Fetch the player by ID
            $player = Player::findOrFail($id);

            // Delete the player
            $player->delete();

            // Redirect back with a success message
            return redirect()->route('user.player-list')->with('success', 'Player deleted successfully.');
        } catch (\Exception $e) {
            // Redirect back with an error message if something goes wrong
            return redirect()->route('user.player-list')->with('error', 'Failed to delete the player.');
        }
    }


    //delete
    public function deleteTraining($id)
    {
        try {
            // Find and soft delete the training
            $training = ScheduleTraining::findOrFail($id);
            $training->delete();
    
            return response()->json(['success' => true, 'message' => 'Training deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    public function deleteMatch($id)
    {
        try {
            // Find and soft delete the match
            $match = ScheduleMatch::findOrFail($id);
            $match->delete();
    
            return response()->json(['success' => true, 'message' => 'Match deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    public function searchDeletedSchedules(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->get('query', '');
            $perPage = 10;
    
            // Fetch deleted training schedules
            $deletedTrainings = ScheduleTraining::onlyTrashed()
                ->when($query, function ($queryBuilder) use ($query) {
                    return $queryBuilder->where('name', 'like', "%{$query}%")
                        ->orWhere('venue', 'like', "%{$query}%")
                        ->orWhere('date', 'like', "%{$query}%");
                })
                ->get()
                ->map(function ($item) {
                    $item->type = 'Training'; // Add type to identify it
                    return $item;
                });
    
            // Fetch deleted match schedules
            $deletedMatches = ScheduleMatch::onlyTrashed()
                ->when($query, function ($queryBuilder) use ($query) {
                    return $queryBuilder->where('name', 'like', "%{$query}%")
                        ->orWhere('venue', 'like', "%{$query}%")
                        ->orWhere('date', 'like', "%{$query}%");
                })
                ->get()
                ->map(function ($item) {
                    $item->type = 'Match'; // Add type to identify it
                    return $item;
                });
    
            // Combine results
            $combinedData = $deletedTrainings->merge($deletedMatches)->sortByDesc('deleted_at');
    
            // Manual pagination
            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $currentItems = $combinedData->slice(($currentPage - 1) * $perPage, $perPage)->values();
            $paginatedData = new LengthAwarePaginator(
                $currentItems,
                $combinedData->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url()]
            );
    
            
        }
    }
 

    public function viewDeletedSchedules()
    {
        $deletedTrainings = ScheduleTraining::onlyTrashed()
        ->with('group') // Load relationships
        ->select(
            'id as schedule_id',
            DB::raw("'trainings' as type"),
            'name',
            'date',
            'time_id',
            'venue',
            'status',
            'remark as remarks',
            'deleted_at'
        );
    
        $deletedMatches = ScheduleMatch::onlyTrashed()
        ->with('group') // Load relationships
        ->select(
            'id as schedule_id',
            DB::raw("'matches' as type"),
            'name',
            'date',
            'time_id',
            'venue',
            'status',
            'remark as remarks',
            'deleted_at'
        );
    
        // Ensure both have matching column structure
        $deletedSchedules = $deletedTrainings->unionAll($deletedMatches)->orderByDesc('deleted_at')->paginate(10);
    
        return view('user.deletedSchedules', compact('deletedSchedules'));
    }


    // Restore soft-deleted schedule
    public function restoreSchedule($id)
    {
        // Check which model the ID belongs to
        $training = ScheduleTraining::onlyTrashed()->find($id);
        $match = ScheduleMatch::onlyTrashed()->find($id);

        if ($training) {
            $training->restore();
            return redirect()->back()->with('success', 'Training restored successfully!');
        } elseif ($match) {
            $match->restore();
            return redirect()->back()->with('success', 'Match restored successfully!');
        }

        return redirect()->back()->with('error', 'Schedule not found.');
    }

    // Permanently delete a schedule
    public function permanentlyDeleteSchedule($id)
    {
        // Check which model the ID belongs to
        $training = ScheduleTraining::onlyTrashed()->find($id);
        $match = ScheduleMatch::onlyTrashed()->find($id);

        if ($training) {
            $training->forceDelete();
            return redirect()->back()->with('success', 'Training permanently deleted.');
        } elseif ($match) {
            $match->forceDelete();
            return redirect()->back()->with('success', 'Match permanently deleted.');
        }

        return redirect()->back()->with('error', 'Schedule not found.');
    }
        

    //embedded

    public function scheduleManagementView()
    {
        return view('user.schedule-management'); // Correct path
    }

    public function getAllSchedules()
    {
        $trainings = ScheduleTraining::with(['time', 'group'])
            ->get()
            ->map(function ($training) {
                return [
                    'id'    => $training->id,
                    'title' => 'Training: ' . $training->name . ' - ' . $training->venue,
                    'start' => $training->date . 'T' . ($training->time->time ?? '00:00:00'),
                    'type'  => 'Training',
                ];
            });

        $matches = ScheduleMatch::with(['time', 'group'])
            ->get()
            ->map(function ($match) {
                return [
                    'id'    => $match->id,
                    'title' => 'Match: ' . $match->name . ' - ' . $match->venue,
                    'start' => $match->date . 'T' . ($match->time->time ?? '00:00:00'),
                    'type'  => 'Match',
                ];
            });

        $events = $trainings->merge($matches);
        return response()->json($events);
    }

    // Update schedule (drag-and-drop functionality)
    public function updateSchedule(Request $request)
    {
        $scheduleType = $request->input('type');
        $scheduleId = $request->input('id');
        $updatedDate = $request->input('start');

        if ($scheduleType == 'Training') {
            $schedule = ScheduleTraining::findOrFail($scheduleId);
        } elseif ($scheduleType == 'Match') {
            $schedule = ScheduleMatch::findOrFail($scheduleId);
        }

        if ($schedule) {
            $schedule->date = explode('T', $updatedDate)[0]; // Extract date
            $schedule->save();
            return response()->json(['success' => true, 'message' => 'Schedule updated successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Failed to update schedule']);
    }


    //attendance

    public function getSchedules(Request $request)
    {
        $trainings = ScheduleTraining::with(['time', 'group'])
            ->get()
            ->map(function ($training) {
                $attendanceSet = Attendance::where('training_id', $training->id)->exists();

                return [
                    'id' => $training->id,
                    'title' => 'Training: ' . $training->name,
                    'start' => $training->date,
                    'type' => 'training',
                    'group' => $training->group_id,
                    'attendanceSet' => $attendanceSet, // Include attendance status
                ];
            });

        $matches = ScheduleMatch::with(['time', 'group'])
            ->get()
            ->map(function ($match) {
                $attendanceSet = Attendance::where('match_id', $match->id)->exists();

                return [
                    'id' => $match->id,
                    'title' => 'Match: ' . $match->name,
                    'start' => $match->date,
                    'type' => 'match',
                    'group' => $match->group_id,
                    'attendanceSet' => $attendanceSet, // Include attendance status
                ];
            });

        return response()->json($trainings->merge($matches));
    }



    
    
    public function fetchSchedulePlayers($id)
    {
        $training = ScheduleTraining::find($id);
        $match = ScheduleMatch::find($id);
    
        if ($training) {
            $players = Player::where('group_id', $training->group_id)
                ->with(['attendances' => function ($query) use ($training) {
                    $query->where('training_id', $training->id);
                }])
                ->get();
        } elseif ($match) {
            $players = Player::where('group_id', $match->group_id)
                ->with(['attendances' => function ($query) use ($match) {
                    $query->where('match_id', $match->id);
                }])
                ->get();
        } else {
            return response()->json(['error' => 'Schedule not found.'], 404);
        }
    
        return response()->json($players->map(function ($player) {
            return [
                'user_id' => $player->user->id ?? null,
                'user_name' => $player->user->name ?? 'Unknown',
                'attendance' => $player->attendances->first()->attendance ?? 'Not Marked',
            ];
        }));
    }
    
    public function getTrainingDetails($id)
    {
        $training = ScheduleTraining::with('attendances')->findOrFail($id);
    
        $attendanceSet = $training->attendances()->exists(); // Check if attendance is already set
    
        return view('training-detail', [
            'training' => $training,
            'attendanceSet' => $attendanceSet,
        ]);
    }
    
    public function getMatchDetails($id)
    {
        $match = ScheduleMatch::with('attendances')->findOrFail($id);
    
        $attendanceSet = $match->attendances()->exists(); // Check if attendance is already set
    
        return view('match-detail', [
            'match' => $match,
            'attendanceSet' => $attendanceSet,
        ]);
    }



    public function filterTrainingByGroup(Request $request)
    {
        $group_id = $request->get('group_id', null);
        $query = $request->get('query', null);

        $trainings = ScheduleTraining::with(['group', 'time'])
            ->when($group_id, function ($queryBuilder) use ($group_id) {
                $queryBuilder->where('group_id', $group_id);
            })
            ->when($query, function ($queryBuilder) use ($query) {
                $queryBuilder->where('name', 'like', "%{$query}%")
                    ->orWhere('venue', 'like', "%{$query}%");
            })
            ->orderBy('date', 'asc')
            ->paginate(10);

        return response()->json([
            'data' => $trainings->items(),
            'pagination' => $trainings->links('pagination::bootstrap-4')->render(),
            'current_page' => $trainings->currentPage(),
            'per_page' => $trainings->perPage(),
        ]);
    }

    public function filterMatchByGroup(Request $request)
    {
        $group_id = $request->get('group_id', null);
        $query = $request->get('query', null);

        $matches = ScheduleMatch::with(['group', 'time'])
            ->when($group_id, function ($queryBuilder) use ($group_id) {
                $queryBuilder->where('group_id', $group_id);
            })
            ->when($query, function ($queryBuilder) use ($query) {
                $queryBuilder->where('name', 'like', "%{$query}%")
                    ->orWhere('venue', 'like', "%{$query}%");
            })
            ->orderBy('date', 'asc')
            ->paginate(10);

        return response()->json([
            'data' => $matches->items(),
            'pagination' => $matches->appends([
                'group_id' => $group_id,
                'query' => $query,
            ])->links('pagination::bootstrap-4')->render(),
            'current_page' => $matches->currentPage(),
            'per_page' => $matches->perPage(),
        ]);
    }

    public function updatedrag(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'start' => 'required|date',
            'type' => 'required|string'
        ]);

        try {
            if ($validated['type'] === 'Training') {
                $event = ScheduleTraining::findOrFail($validated['id']);
            } elseif ($validated['type'] === 'Match') {
                $event = ScheduleMatch::findOrFail($validated['id']);
            } else {
                return response()->json(['success' => false, 'message' => 'Invalid event type'], 400);
            }

            $event->date = $validated['start'];
            $event->save();

            return response()->json(['success' => true, 'message' => 'Schedule updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function attendancePage($type, $name)
    {
        $training_id = null;
        $match_id = null;

        if ($type === 'training') {
            $training = ScheduleTraining::where('name', $name)->first();
            $training_id = $training ? $training->id : null;
        } elseif ($type === 'match') {
            $match = ScheduleMatch::where('name', $name)->first();
            $match_id = $match ? $match->id : null;
        }

        $players = Player::whereHas('group', function ($query) use ($type, $name) {
            if ($type === 'training') {
                $query->whereHas('trainings', function ($query) use ($name) {
                    $query->where('name', $name);
                });
            } elseif ($type === 'match') {
                $query->whereHas('matches', function ($query) use ($name) {
                    $query->where('name', $name);
                });
            }
        })->with(['user', 'group', 'attendances' => function ($query) use ($type, $name) {
            $query->where("{$type}_name", $name);
        }])->get();

        // Check if all players have valid attendance records
        $attendances = Attendance::where("{$type}_name", $name)->get();
        $editMode = $players->every(function ($player) use ($attendances) {
            $attendance = $attendances->firstWhere('player_id', $player->id);
            return $attendance && in_array($attendance->attendance, ['Present', 'Absent']);
        }) ? false : true;

        return view('user.attendances', compact('type', 'name', 'players', 'editMode', 'training_id', 'match_id'));
    }


    public function saveAttendance(Request $request)
    {
        // Log the incoming request for debugging
        \Log::info('Submitted Attendance Data:', $request->all());

        // Validate the request
        $data = $request->validate([
            'type' => 'required|string',
            'name' => 'required|string',
            'training_id' => 'nullable|exists:trainings,id',
            'match_id' => 'nullable|exists:matches,id',
            'attendances' => 'required|array',
        ]);

        // Loop through attendance data and update/create records
        foreach ($data['attendances'] as $playerId => $attendanceStatus) {
            \Log::info("Processing Player ID: {$playerId} with Attendance: {$attendanceStatus}");

            $player = Player::find($playerId);

            if ($player) {
                Attendance::updateOrCreate(
                    [
                        'player_id' => $playerId,
                        "{$data['type']}_name" => $data['name'],
                        'training_id' => $data['type'] === 'training' ? $data['training_id'] : null,
                        'match_id' => $data['type'] === 'match' ? $data['match_id'] : null,
                    ],
                    [
                        'attendance' => $attendanceStatus, // Store the exact value submitted
                        'player_name' => $player->user->name,
                        'group_name' => $player->group->name,
                        'date' => now(),
                    ]
                );
            }
        }

        // Logically determine attendance status based on existing attendance records
        if ($data['type'] === 'training') {
            $attendanceExists = Attendance::where('training_id', $data['training_id'])->exists();
            $attendanceStatus = $attendanceExists ? 'set' : 'not_set';
        } elseif ($data['type'] === 'match') {
            $attendanceExists = Attendance::where('match_id', $data['match_id'])->exists();
            $attendanceStatus = $attendanceExists ? 'set' : 'not_set';
        } else {
            $attendanceStatus = 'not_set';
        }

        \Log::info("Attendance Status for {$data['type']}: {$attendanceStatus}");

        // Pass the dynamically determined attendance status to the view using session flash data
        return redirect()->route('attendance.page', ['type' => $data['type'], 'name' => $data['name']])
            ->with('success', 'Attendance updated successfully.')
            ->with('attendance_status', $attendanceStatus);
    }
    

    public function editAttendance($type, $name)
    {
        $training_id = null;
        $match_id = null;

        // Fetch training or match ID
        if ($type === 'training') {
            $training = ScheduleTraining::where('name', $name)->first();
            $training_id = $training ? $training->id : null;
        } elseif ($type === 'match') {
            $match = ScheduleMatch::where('name', $name)->first();
            $match_id = $match ? $match->id : null;
        }

        $players = Player::whereHas('group', function ($query) use ($type, $name) {
            if ($type === 'training') {
                $query->whereHas('trainings', function ($query) use ($name) {
                    $query->where('name', $name);
                });
            } elseif ($type === 'match') {
                $query->whereHas('matches', function ($query) use ($name) {
                    $query->where('name', $name);
                });
            }
        })->with(['user', 'group', 'attendances' => function ($query) use ($type, $name) {
            $query->where("{$type}_name", $name);
        }])->get();

        $attendances = Attendance::where("{$type}_name", $name)->get();
        $editMode = true; // Enable editing mode

        return view('user.attendances', compact('type', 'name', 'players', 'attendances', 'editMode', 'training_id', 'match_id'));
    }



    //dashboard
    public function dashboard()
    {
        $groupSchedules = DB::table('groups')
            ->leftJoin('trainings', 'groups.id', '=', 'trainings.group_id')
            ->leftJoin('matches', 'groups.id', '=', 'matches.group_id')
            ->select(
                'groups.name as group_name',
                DB::raw('COUNT(trainings.id) as training_schedules'),
                DB::raw('COUNT(matches.id) as match_schedules')
            )
            ->groupBy('groups.name')
            ->get();

        $groupPlayers = DB::table('groups')
            ->leftJoin('players', 'groups.id', '=', 'players.group_id')
            ->select(
                'groups.name as group_name',
                DB::raw('COUNT(players.id) as total_players')
            )
            ->groupBy('groups.name')
            ->get();

        return view('user.index', compact('groupSchedules', 'groupPlayers'));
    }


    //image upload








}





    