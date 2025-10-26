@extends('layouts/app')

@section('content')

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card-header bg-secondary text-white">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-body p-3">
        <form action="{{route('students.update',$students->id)}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <!-- <div class="mb-3">
                <label for="rollno" class="form-label">Roll No:</label>
                <input type="text" class="form-control" id="rollno" value="{{$students->rollno}}" name="rollno" placeholder="Enter the RollNo">
            </div>   -->

            <div class="mb-3">
                <label for="firstname" class="form-label">firstname:</label>
                <input type="text" class="form-control" id="firstname" value="{{$students->firstname}}" name="firstname" placeholder="Enter the firstname">
            </div>  

            <div class="mb-3">
                <label for="lastname" class="form-label">lastname:</label>
                <input type="text" class="form-control" id="lastname" value="{{$students->lastname}}" name="lastname" placeholder="Enter the lastname">
            </div>  

            <div class="mb-3">
                <label for="gender" class="form-label">gender:</label>
                <input type="radio" name="gender" value="Male" {{ $students->gender == 'Male' ? 'checked' : '' }}> Male
                <input type="radio" name="gender" value="Female" {{ $students->gender == 'Female' ? 'checked' : '' }}> Female            
            </div>  

            <button type="submit" class="btn btn-primary">Edit</button>
            <button type="reset"  class="btn btn-light">Reset </button>

            <a href="{{route('students.index')}}" class="btn btn-light">Back</a>

</form>
</div>
</div>
</div>
</div>
</div>
</div>




