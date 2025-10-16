<?php

namespace App\Http\Controllers;

use App\Http\Resources\CoursesResource;
use App\Models\Courses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CoursesController extends Controller
{
    /**
     * We want to fetch all courses with this function
     *  whenenver user hits the  api/courses endpoint.
     */
    public function index()
    {
      $courses = Courses::get();
      if($courses->count() > 0){
        return CoursesResource::collection($courses);
      } else{
        return response()->json([
            'message' => 'No courses available'
        ],200);
      }
    }

    /**
     * we want to add a course to the list of existing courses in the database/Api
     */
    public function store(Request $request)
    {
            $validator = validator::make($request->all(),[   
                    'Course_title'=> 'required | string',
                    'Course_code'=> 'required | integer ',
                    'Academic_session' => 'required | integer',
                    'Semester' => 'required | string',
                    'Credit_unit'=> 'required | integer',
                    'Credit_type' => 'required | string'
            ]);
            if($validator->fails()){
                return response()->json([
                    'message' => 'All Fields are required'
                ],422);
            }

            Courses::create([
                'Course_title'=>$request->Course_title,
                'Course_code'=>$request->Course_code,
                'Academic_session'=>$request->Academic_session,
                'Semester'=>$request->Semester,
                'Credit_unit'=>$request->Credit_unit,
                'Credit_type'=>$request->Credit_type
            ]);

            return response()->json([
                'message'=> 'Course information uploaded successfully!',
                'data' => new CoursesResource($request)
            ],201);

        }

        /**
         * we want to display a single course details.
         */
        public function show(Courses $courses)
        {
            return new CoursesResource($courses);
        }

        /**
         * Update the specified resource in storage.
         */
        public function update(Request $request, Courses $courses)
        {
            
            $validator = validator::make($request->all(),[   
                'Course_title'=> 'required | string',
                'Course_code'=> 'required | integer ',
                'Academic_session' => 'required | integer',
                'Semester' => 'required | string',
                'Credit_unit'=> 'required | integer',
                'Credit_type' => 'required | string'
        ]);
        if($validator->fails()){
            return response()->json([
                'message' => 'All Fields are required'
            ],422);
        }

       $courses->update([
            'Course_title'=>$request->Course_title,
            'Course_code'=>$request->Course_code,
            'Academic_session'=>$request->Academic_session,
            'Semester'=>$request->Semester,
            'Credit_unit'=>$request->Credit_unit,
            'Credit_type'=>$request->Credit_type
        ]);

        return response()->json([
            'message'=> 'Course information uploaded successfully!',
            'data' => new CoursesResource($request)
        ],201);


    }

    /**
     * we want to delete a single course from the database.
     */
    public function destroy(Courses $courses)
    {
        $courses->delete();
        return response()->json(['message'=>'Course Deleted Sucessfully'],200);
    }
}
