<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;

class DashboardController extends Controller
{
    private function data(): array
    {
        return [
            'totalCourse'       => Course::count(),
            'courseOpen'        => Course::where('status', 'open')->count(),
            'totalParticipant'  => Participant::count(),
            'totalEnrollment'   => Enrollment::count(),
            'latestEnrollments' => Enrollment::with(['participant', 'course'])->latest()->take(5)->get(),
        ];
    }

    public function admin()
    {
        return view('admin.dashboard', $this->data());
    }

    public function operator()
    {
        return view('operator.dashboard', $this->data());
    }
}