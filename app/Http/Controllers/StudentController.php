<?php

namespace App\Http\Controllers;
use App\Http\Resources\StudentResource;
use App\Models\student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class StudentController extends Controller
{
    // we will get the entire students data/record from here
    public function index()
    {
        $students = student::get();
        if ($students->count() > 0) {
            return StudentResource::collection($students);
        } else {
            return response()->json(['message'=>'No Student records available'], 200);
        }
        
    }

    //we want to create a new student data/new record and insert it into the database
    public function store(Request $request)
    {  
        // Valdate user input first and make all fields mandatory
        $validator = Validator::make($request->all(),[
            'first_name'=>'required|string',
            'last_name'=>'required|string',
            'department'=>'required|string',
            'faculty'=>'required|string',
            'matriculation_number'=>'required|integer',
            'level'=>'required|integer'
        ]);

        if($validator->fails()){
            return response()->json([
                'message' => 'all fields are required',
                'error' => $validator->messages()
            ],422);

        }

        $student = student::create(
            [
                'first_name'=>$request->first_name,
                'last_name'=>$request->last_name,
                'department'=>$request->department,
                'faculty'=>$request->faculty,
                'matriculation_number'=>$request->matriculation_number,
                'level'=>$request->level
            ]
        );

        return response()->json([
            'message'=>'Student data uploaded successfully',
            'data'=>new StudentResource($request)
    
        ], 201);
    }


        //we want to display/fetch a specific/individual student data
    public function show(student $student)
    {
      return new StudentResource($student);
    }


    //we want to update a specific student data/record
    public function update(Request $request, student $student)
    {
        // Valdate user input first and make all fields mandatory
        $validator = Validator::make($request->all(),[

            'department'=>'required|string',
            'faculty'=>'required|string',
        ]);

        if($validator->fails()){
            return response()->json([
                'message' => 'all fields are required',
                'error' => $validator->messages()
            ],422);

        }

        $student->update(
            [
                'department'=>$request->department,
                'faculty'=>$request->faculty,
            ]
        );

        return response()->json([
            'message'=>'Student data updated successfully',
            'data'=>new StudentResource($request)
    
        ], 200);
    }


    //we want to delete a specific student data/record from the system forever
    public function destroy(student $student){
                $student->delete();
    }
}
