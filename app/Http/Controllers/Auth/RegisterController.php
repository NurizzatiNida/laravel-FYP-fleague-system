<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/player/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'], // Phone Number validation
            'dob' => ['required', 'date'], // Date of Birth validation
            'address' => ['required', 'string', 'max:500'], // Address validation
            'group_id' => ['required', 'exists:groups,id'], // Group ID validation
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        // Create the user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 1, // Ensure you are passing the role (1 for player)
        ]);

        // Create associated player profile
        Player::create([
            'user_id' => $user->id,
            'dob' => $data['dob'], // Save Date of Birth
            'phone' => $data['phone'], // Save Phone Number
            'address' => $data['address'], // Save Address
            'group_id' => $data['group_id'], // Assign selected group
        ]);

        return $user;
    }

    public function showRegistrationForm()
    {
        $groups = \App\Models\Group::all(); // Fetch all available groups
        return view('auth.register', compact('groups'));
    }

}
