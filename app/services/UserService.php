<?php

namespace App\services;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class UserService {

    public function __construct() {}

    public function index(){

        $users = User::with("profile")->get();

        return $users;
    }

    // public function delete(int $id): bool{
    //     return DB::transaction(function () use ($id) {
    //         $user = User::findOrFail($id);
    //         $user->profile()->delete();

    //         return $user->delete();
    //     });
    // }

    public function deleteAll(): void{
        Schema::disableForeignKeyConstraints();

        Profile::truncate();   // child table first
        User::truncate();

        Schema::enableForeignKeyConstraints();
    }
}