<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoryPostrequest;
use App\Http\Resources\ResourceCar;
use Illuminate\Http\Request;

class CarControler extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return ResourceCar::collection($posts);
    }

    public function store(StoryPostrequest $request)
    {
        $post = Post::create($request);
        return new ResourceCar($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoryPostrequest $request, string $id)
    {
        // $post->update($request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
