<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;


class EnrollmentController extends Controller
{public function enroll(Request $request)
{
    DB::table('enrollments')->insert([
        'user_id' => $request->user_id,
        'course_name' => $request->course_name,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        "message" => "Enroll berhasil"
    ]);
}

}
