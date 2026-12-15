<?php

namespace App\services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterService {

    public function register(array $data) : User{

        $user = DB::transaction(function () use($data) {
            $user = User::create([
                "name" => $data["name"],
                "email" => $data["email"],
                "password" => Hash::make($data["password"])
                
            ]);

            return $user;   
        });

        $user->profile()->create([
            "full_name" =>$data["full_name"],
            "phone_number" =>$data["phone_number"],
            "address" =>$data["address"],
        ]);        

        return $user;
    }
}