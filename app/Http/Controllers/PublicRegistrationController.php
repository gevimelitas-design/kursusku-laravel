<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublicRegistrationController extends Controller
{
    public function create()
    {
        // Hanya course berstatus open yang tampil di form
        $courses = Course::where('status', 'open')->orderBy('name')->get();

        return view('pendaftaran', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where('status', 'open'),
            ],
            'name'  => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'course_id.required' => 'Silakan pilih course.',
            'course_id.exists'   => 'Course tidak tersedia atau pendaftaran sudah ditutup.',
        ]);

        // Email lama -> pakai participant lama, email baru -> buat baru
        $participant = Participant::firstOrNew(['email' => $data['email']]);

        // Cegah pendaftaran ganda ke course yang sama
        if ($participant->exists && Enrollment::where('course_id', $data['course_id'])
                ->where('participant_id', $participant->id)->exists()) {
            return back()->withInput()
                ->withErrors(['email' => 'Email ini sudah terdaftar pada course tersebut.']);
        }

        $participant->name  = $data['name'];
        $participant->phone = $data['phone'];

        if ($request->hasFile('photo')) {
            $participant->photo = $request->file('photo')->store('participants', 'public');
        }

        $participant->save();

        Enrollment::create([
            'course_id'      => $data['course_id'],
            'participant_id' => $participant->id,
        ]);

        return redirect()->route('pendaftaran')
            ->with('success', 'Pendaftaran berhasil! Terima kasih telah mendaftar.');
    }
}