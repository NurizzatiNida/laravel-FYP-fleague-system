<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @return string
     */
    protected function redirectTo()
    {
        session()->flash('status', 'Your password has been successfully reset.');
        return '/'; // Redirect all users to the landing page
    }

    /**
     * Validate and reset the user's password.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function reset(Request $request)
    {
        // Custom validation for preventing the same password
        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => __('The selected email is invalid.'),
            ]);
        }

        // Check if the new password matches the current password
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'confirmed', 'min:8'],
        ])->after(function ($validator) use ($user, $request) {
            if (Hash::check($request->password, $user->password)) {
                $validator->errors()->add('password', __('The new password cannot be the same as the current password.'));
            }
        });

        $validator->validate();

        // Call the default reset password process
        return $this->resetPasswordProcess($request);
    }

    /**
     * Handle the password reset process.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    protected function resetPasswordProcess(Request $request)
    {
        $status = $this->broker()->reset(
            $this->credentials($request),
            function ($user, $password) {
                $this->resetPassword($user, $password);
            }
        );

        return $status == \Password::PASSWORD_RESET
            ? $this->sendResetResponse($request, $status)
            : $this->sendResetFailedResponse($request, $status);
    }
}
