<?php

namespace App\Http\Controllers;

use App\Http\Resources\LecturerResource;
use App\Models\lecturers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LecturersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()  
    {
        $lecturer = lecturers::get();
        if($lecturer-> count() > 0){
            return LecturerResource::collection($lecturer);
        } 
        
        else{
            return response()->json(['No record Found'],200);
            
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), 
            [
                'first_name'=> 'required | string',
                'last_name'=>'required|string',
                'department'=>'required|string',
                'faculty'=>'required|string',
                'rank'=>'required|string',
                'staff_id'=>'required|string',
                'course_assigned'=>'required|string',
                'phone_number'=>'required|int',
            ]
        );

        if($validator->fails()){
            return response()->json([
                'message' => 'all field are required',
                'error' =>$validator->messages()
            ], 422);
        }

        $lecturer = lecturers::create([
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            'department'=>$request->department,
            'faculty'=>$request->faculty,
            'rank'=>$request->rank,
            'staff_id'=>$request->staff_id,
            'course_assigned'=>$request->course_assigned,
            'phone_number'=>$request->phone_number
        ]);

        return response()->json([
            'message'=>'lecturer created successfull',
            'data'=> new LecturerResource($request)
        ],201);
         
    }



    /**
     * Display a single  lecturere data.
     */
    public function show(lecturers $lecturers)
    {
        return new LecturerResource($lecturers);
    }

    /**
     * Update a single lecturer data.
     */
    public function update(Request $request, lecturers $lecturers)
    {
        $validator = Validator::make($request->all(), 
            [
                'first_name'=> 'required | string',
                'last_name'=>'required|string',
                'department'=>'required|string',
                'faculty'=>'required|string',
                'rank'=>'required|string',
                'staff_id'=>'required|string',
                'course_assigned'=>'required|string',
                'phone_number'=>'required|int',
            ]
        );

        if($validator->fails()){
            return response()->json([
                'message' => 'all field are required',
                'error' =>$validator->messages()
            ], 422);
        }

        $lecturers->update([
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            'department'=>$request->department,
            'faculty'=>$request->faculty,
            'rank'=>$request->rank,
            'staff_id'=>$request->staff_id,
            'course_assigned'=>$request->course_assigned,
            'phone_number'=>$request->phone_number
        ]);

        return response()->json([
            'message'=>'lecturer data updated successfull',
            'data'=> new LecturerResource($request)
        ],201);
         
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(lecturers $lecturers)
    {
        $lecturers->delete();
    //     return response()->json([  
    //         'message'=>'Lecturer Data deleted successfully'
    //     ],200);
    // }
    }
}
