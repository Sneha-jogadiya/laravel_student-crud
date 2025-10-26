<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Storage;

class studentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $students=Student::all();
        return view('students.index',compact('students'));    
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'rollno'=>'required|unique:students,rollno',
            'firstname'=>'required|min:5|max:20',
            'lastname'=>'required|min:5|max:20',
            'gender'=>'required|in:Male,Female',
        ]);
        $data=$request->only(['rollno','firstname','lastname','gender']);
        Student::create($data);
        return redirect()->route('students.index')->with('success','user inserted successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $students=Student::findOrFail($id);
        return view('students.edit',compact('students'));    
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'rollno'=>'unique:students,rollno',
            'firstname'=>'required|min:5|max:20',
            'lastname'=>'required|min:5|max:20',
            'gender'=>'required|in:Male,Female',
        ]);
        $data=$request->only(['rollno','firstname','lastname','gender']);
        $students=Student::findOrFail($id);
        $students->update($data);
        return redirect()->route('students.index')->with('success','user updated successfully');
 
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $students=Student::findOrFail($id);
        $students->delete();
        return redirect()->route('students.index')->with('success','user deleted successfully');

    }
}
