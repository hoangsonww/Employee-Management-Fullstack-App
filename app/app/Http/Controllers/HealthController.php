<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    public function __invoke()
    {
        DB::connection()->getPdo();

        return response()->json(['status' => 'ok', 'service' => 'hr-api']);
    }
}