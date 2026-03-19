<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Events\TaskCreated;

class TaskController extends Controller
{
    public function index(Request $request){
        $query = Task::query();
        if($request->has('completed')){
            $tasks->where('completed', $request->completed);
        }
        $tasks = $query->latest()->paginate(10);
        return TaskResource::collection($tasks);
    }
    public function store(StoreTaskRequest $request){
        $task = Task::create($request->validated());
        event(new TaskCreated($task));
        return new TaskResource($task);
    }
    public function update(UpdateTaskRequest $request, $id){
        $task = Task::findOrFail($id);
        $task->update($request->validated());
        return new TaskResource($task);
    }
    public function delete($id){
        $task = Task::findOrFail($id);
        $task->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Task Deleted Successfully'
        ], 200);
    }
}
