<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Task::query();
        //search
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%')
                ->orWhere('description', 'like', '%' . $request->q . '%');
        }
        //status
        if ($request->filled('status') && in_array($request->status, [
            Task::NOT_STARTED,
            Task::IN_PROGRESS,
            Task::COMPLETED
        ])) {
            $query->where('status', $request->status);
        }
        //order by time
        if ($request->sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($request->sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->latest();
        }
        $tasks = $query->with('user')->paginate(10)->withQueryString();
        return view('task.index', compact('tasks'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('task.create');
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $data = array_merge($request->all(), [
            'user_id' => FacadesAuth::id(),
        ]);
        Task::create($data);
        return redirect()->route('tasks.index')->with('success', 'Create new task successfully');


        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::findOrFail($id);
        return view('task.show', compact('task'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Task::findOrFail($id);
        return view('task.edit', compact('task'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTaskRequest $request, string $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->only('title', 'description', 'due_date', 'status'));
        return redirect()->route('tasks.index')
            ->with('success', 'Update completed');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id)->delete();
        return redirect()->route('tasks.index')->with('success', 'Delete task successfully');
        //
    }
    public function updateStatus(Request $request, $id)
    {
        $validate = $request->validate([
            'status' => 'required|in  0,1,2'
        ]);
        $task = Task::findOrFail($id);
        $task->update([
            'status' => $validate['status']
        ]);
        return response()->json([
            'success' => true,
            'message' => 'update status complete',
            'status' => $task->status,
        ]);
    }
}