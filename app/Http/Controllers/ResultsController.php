<?php

namespace App\Http\Controllers;

use App\Models\results;
use Illuminate\Http\Request;

class ResultsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //we want to fetch all results uploaded by a lecturer
        $result = results::all();  
        if($result){
            return response()->json([$result],200);
        } else{
            return response()->json(['Results not available'],200);
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(results $results)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, results $results)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(results $results)
    {
        //
    }
}
