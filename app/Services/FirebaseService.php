<?php

namespace App\Services;

use Kreait\Firebase\Factory;

class FirebaseService
{
    protected $database;

    public function __construct()
    {
        $firebaseConfigPath = base_path(env('FIREBASE_CREDENTIALS'));

        $firebase = (new Factory)
            ->withServiceAccount($firebaseConfigPath)
            ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

        $this->database = $firebase->createDatabase();
    }

    public function getDatabase()
    {
        return $this->database;
    }

    
}