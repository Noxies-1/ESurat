<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function catat(string $aktivitas): void
    {
        \Illuminate\Support\Facades\DB::table('log_aktivitas')->insert([
            'user_id' => auth()->id(), 'aktivitas' => $aktivitas, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
