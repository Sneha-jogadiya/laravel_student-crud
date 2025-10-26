@extends('layouts/app')

@section('content')

@if(session('success'))
    <div class="alert alert-success mx-5">
        {{session('success')}}
    </div>
@endif
<div class="d-flex justify-content-between align-items-center mx-5">

<h2>Students List</h2>
<a href="{{route('students.create')}}" class="btn btn-dark ml-3">Create new</a>
</div>

<br>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Roll No</th>
            <th>firstname</th>
            <th>lastname</th>
            <th>gender</th>
            <th>Operations</th>
        </tr>
    </thead>

    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{$student->rollno}}</td>
            <td>{{$student->firstname}}</td>
            <td>{{$student->lastname}}</td>
            <td>{{$student->gender}}</td>
            <td class="d-flex gap-2"> <a href="{{route('students.edit',$student->id)}}" class="btn btn-primary" style="height:40px">Edit</a>
            <form action="{{route('students.destroy',$student->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('are You sure want to delete the student?')">
                    delete</button>

            
            </form>
        </td>
        </tr>
        @endforeach
    </tbody>
</table>






                