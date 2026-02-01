<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;
use App\Models\PhoneNumber;
use App\Models\Post;

class DemoController extends Controller {
    function index(Request $request) {
        // $users = User::with('profile','phoneNumbers','posts','posts.tags')->find(1);
        $users = User::with('profile','phoneNumbers','posts','posts.tags')->find(1);
        return $users;
    }
    
}

