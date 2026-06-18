<?php

namespace App\Http\Controllers;

use App\Models\Students;
use Illuminate\Http\Request;

class StudentController extends Controller

{
    //index
        public function index()
    {
        $students = Students::all();
        return view('students.list')->with('students', $students);

    }

    //Create
    public function create()
    {
        return view('students.create');
    }

    //Store
    public function store()
    {
        Students::create(
            [
                'name' => request()->name,
                'email' => request()->email,
                'phone' => request()->phone
            ]
        );

        return redirect('/students');
    }

    //Edit
    public function edit($id)
    {

        //    dd($categ);
        $student = Students::find($id);
        return view('students.edit', compact('student'));
    }

    //update
    public function update(Request $request, $id)
    {
        $student = Students::findOrFail($id);

        $student->update($request->only(['name', 'email','phone']));

        return redirect()->route('students.index');
    }

    //delete
    public function delete($id) {
        Students::destroy($id);
        return redirect('Students');
    }
}
