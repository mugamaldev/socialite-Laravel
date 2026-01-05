<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Auth;


class SocialiteController extends Controller
{
    public function login() {
        return Socialite::driver('github')->redirect();
    }
    public function redirect() {
        // return Socialite::driver('github')->user();

        $soclialiteUser = Socialite::driver('github')->user(); 

        // $user = User::create([
        //     'name'=>$soclialiteUser->getName(),
        //     'email'=>$soclialiteUser->getEmail(),
        //     'provider_id'=>$soclialiteUser->getId(),
        // ]);

        // Auth::login($user, true);

        // return to_route('dashboard');

        $user = User::updateOrCreate([
            'provider_id'=>$soclialiteUser->getId(),
        ], [
            'name' => $soclialiteUser->getName(),
            'email' => $soclialiteUser->getEmail(),
        ]);

        Auth::login($user, true);

        return to_route('dashboard');
    }
}
