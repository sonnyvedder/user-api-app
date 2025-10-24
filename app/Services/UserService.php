<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\UserResource;

class UserService
{
    public static function index($request)
    {

        $users = User::withCount('orders')->limit($request->input('limit', 10))->offset($request->input('offset', 0))->get();
        if(null !== $request->input('search')) {
            $users = User::whereRaw('LOWER(name) like ?', [ '%' .strtolower($request->input('search')) . '%'])->orWhereRaw('LOWER(email) like ?', [ '%' .strtolower($request->input('search')) . '%'])->
            limit($request->input('limit', 10))->offset($request->input('offset', 0))->get();
        }

        foreach($users as $key => $user){
            if($request->input('user_role') == 'Administrator'){
                $users[$key]->can_edit = 'true';
            } else {
                if($request->input('user_id') == $user->id){
                    $users[$key]->can_edit = 'true';
                } else {
                    if($request->input('user_role') == 'Manager' && $user->role == 'User'){
                        $users[$key]->can_edit = 'true';
                    } else {
                        $users[$key]->can_edit = 'false';
                    }
                }
            }
        }

        return new UserResource($users);
    }

    public static function getCount($request)
    {
        if(null !== $request->input('search')) {
            return User::whereRaw('LOWER(name) like ?', [ '%' .strtolower($request->input('search')) . '%'])->orWhereRaw('LOWER(email) like ?', [ '%' .strtolower($request->input('search')) . '%'])->count();
        }
        return User::count();
    }

    public static function store($data)
    {
        DB::beginTransaction();
        try {
            $user = User::create($data);
            DB::commit();

            return $user;//response()->json($user, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'An error occurred while creating the user.'], 500);
        }
    }

    public static function getUserAdmin(){
        $user = User::where('role', 'Administrator')->first();

        return $user;
    }
}
