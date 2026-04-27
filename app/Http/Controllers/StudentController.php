<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');

        //get all data
        // $students = Student::all();

        //search data
        if ($search){
            $students = Student::where('name', 'like', '%' . $search . '%')
                ->orWhere('student_id', 'like', '%' . $search . '%')
                ->orWhere('course', 'like', '%' . $search . '%')
                ->orWhere('year_level', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('phone', 'like', '%' . $search . '%')
                ->orWhere('address', 'like', '%' . $search . '%')
                ->orWhere('gender', 'like', '%' . $search . '%')
                ->orWhere('birthday', 'like', '%' . $search . '%')
                ->get();
        } else{
            $students = Student::latest()->get();
        }

        //generate qrcode from data
        // foreach ($students as $student){
        //     $student->qr = QrCode::size(100)->generate(
        //         'Student ID:' . $student->student_id . '\n' . 
        //         'Name:' . $student->name . '\n' . 
        //         'Course:' . $student->course . '\n' . 
        //         'Year Level:' . $student->year_level . '\n' . 
        //         'Email:' . $student->email
        //     );
        // }
        return view('students.index', compact('students', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|unique:students',
            'name' => 'required',
            'course' => 'required',
            'year_level' => 'required',
            'email' => 'required|email',
            'phone' => 'required|min:11',
            'address' => 'required|max:255',
            'gender' => 'required|in:male,female,other',
            'birthday' => 'required|date',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $picturePath = null;
        if ($request->hasFile('picture')) {
            $picturePath = $request->file('picture')->store('students', 'public');
        }

        $student = new Student();
        $student->student_id = $request->student_id;
        $student->name = $request->name;
        $student->course = $request->course;
        $student->year_level = $request->year_level;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->address = $request->address;
        $student->gender = $request->gender;
        $student->birthday = $request->birthday;
        $student->picture = $picturePath;
        $student->save();

        return redirect()->route('students.index')->with('success', 'Student Added Successfully!!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $qr = QrCode::size(200)->generate(
            'Student ID:' . $student->student_id . '\n' . 
                'Name:' . $student->name . '\n' . 
                'Course:' . $student->course . '\n' . 
                'Year Level:' . $student->year_level . '\n' . 
                'Email:' . $student->email . '\n' .
                'Phone:' . $student->phone . '\n' .
                'Address:' . $student->address . '\n' .
                'Gender:' . $student->gender . '\n' .
                'Birthday:' . $student->birthday
        );
        return view('students.show', compact('student', 'qr'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
         $request->validate([
            'student_id' => [
                'required',
                Rule::unique('students', 'student_id')->ignore($student->id),
            ],
            'name' => 'required',
            'course' => 'required',
            'year_level' => 'required',
            'email' => 'required|email',
            'phone' => 'required|min:11',
            'address' => 'required|max:255',
            'gender' => 'required|in:male,female',
            'birthday' => 'required|date',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('picture')) {
            if ($student->picture) {
                Storage::disk('public')->delete($student->picture);
            }
            $student->picture = $request->file('picture')->store('students', 'public');
        }

        $student->student_id = $request->student_id;
        $student->name = $request->name;
        $student->course = $request->course;
        $student->year_level = $request->year_level;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->address = $request->address;
        $student->gender = $request->gender;
        $student->birthday = $request->birthday;
        $student->save();

        return redirect()->route('students.index')->with('success', 'Student Updated Successfully!!!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        if ($student->picture) {
        Storage::disk('public')->delete($student->picture);
        }

        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student Deleted Successfully!!!');
    }
}
