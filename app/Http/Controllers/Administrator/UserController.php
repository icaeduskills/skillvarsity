<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    //
    public function view(Request $request, $email)
    {
        try {
            $user = User::where('email', base64_decode($email))->first();
            $query = \App\Models\LoginHistory::where('user_id', $user->id);
            if ($request->has('date') && $request->date != '') {
                $query->whereDate('login_at', $request->date);
            }
            $loginHistories = $query->orderBy('id', 'desc')->get();
            $activities = \App\Models\Activity::where('user_id', $user->id)->orderBy('id', 'desc')->get();
            return view('administrator.users.view', compact('user', 'loginHistories', 'activities'));
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
