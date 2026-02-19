<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AuthController extends Controller
{
    public function login()
    {
        $user = User::find(1);
        Auth::login($user);
        return redirect()->route('home');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }

    public function onlyAdmins()
    {
        // if (Auth::user()->role !== 'admin') {
        //     echo 'Vc n é admin';
        // } else {
        //     echo 'só admin';
        // }

        if (Gate::allows('user_is_admin')) {
            echo 'só admin';
        } else {
            echo 'vc n é admin';
        }

        // if(Auth::user()->can('user_is_admin')){
        //      echo 'só admin';
        //      return;
        // }else{
        //      echo 'n é admin';
        // }
    }

    public function onlyUser()
    {
        // if(Gate::allows('user_is_admin')){
        //     echo 'só admin';
        // }
        // else{
        //     echo 'vc n é admin';
        // }
        // ou

        if (Gate::denies('user_is_admin')) {
            echo 'n é admin';
        } else {
            echo ' é admin';
        }
    }
}
