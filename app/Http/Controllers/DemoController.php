<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;

class DemoController extends Controller {
    function index(Request $request) {
        // $users = User::all();
        // return $users;
        // return response()->json($users);

        // $user = User::find(4);
        // $user->name = "Jane Doe";
        // $user->save();
        // return response()->json($user);

        // $user = User::where('name','=','John Doe')->get();
        // $user = User::whereName('John Doe')->get();
        // return $user;

        // $users = User::where('name','like','%doe%')->where('email','like','%example.net')->get();
        // $users = User::whereIn('id',[2,3,5])->get();
        // return $users;

        // try {
        //     //code...
        //     $user = User::findOrFail(20);
        //     return $user;
        // } catch (ModelNotFoundException $e) {
        //     //throw $th;
        //     return "Doesn't Exist";
        // }

        // $user = User::find(20);
        // if(!$user){
        //     return "not Found";
        // }

        $userExist = User::where('id', '=', 20)->exists();
        dd($userExist);

    }

    function profileEntry() {
        // $profile = new Profile();
        // $profile->bio ="Hello This is a Bio";
        // $profile->user_id = 1;
        // $profile->save();

        // $profile = Profile::create([
        //     'bio'=>"New Bio",
        //     'user_id'=>2
        // ]);

        // $profiles = Profile::insert(
        //     [
        //         ['bio'=>'New Bio Again','user_id'=>3],
        //         ['bio'=>'New Bio Again.....','user_id'=>4]
        //     ]
        // );

        // $profile = Profile::updateOrCreate([
        //     'bio' => "New Bio",
        //     'user_id' => 5
        // ]);

        $profile = Profile::create([
            'bio'=>"New Bio",
            'user_id'=>6
        ]);
        $lastInsertedId = $profile->id;
        return $lastInsertedId;
        // return $profile;
    }

    function update(Request $request){
        // $profile = Profile::find(5);
        // $profile->bio = "Amazing Bio";
        // $profile->save();

        // $profile = Profile::find(5)->update(['bio'=>'Hello Again']);
        // return $profile;

        Profile::find(5)->delete();
        return "Deleted";
    }

    function rellationDemo(Request $request){
        // $user = User::find(4);
        // $profile = $user->profile()->get();
        // return $profile;

        // $user = User::with(['profile'])->find(4);
        // return $user;
        $user = user::find(7);
        $user->profile()->create(['bio'=>"WOW!"]);
        return $user;
    }

    
}

