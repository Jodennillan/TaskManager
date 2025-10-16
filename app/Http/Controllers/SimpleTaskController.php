<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimpleTaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index(Request $request)
{
    $perPage = 2;

    // Start query
    $query = Auth::user()->tasks()->latest();

    // Apply status filter
    if ($request->has('status') && $request->status != 'all') {
        $query->where('status', $request->status);
    }

    // Apply search filter
    if ($request->has('search') && $request->search != '') {
        $query->where('title', 'like', '%'.$request->search.'%');
    }

    // Paginate after filters
    $tasks = $query->paginate($perPage)->withQueryString();

    $counts = [
        'total' => Auth::user()->tasks()->count(),
        'pending' => Auth::user()->tasks()->where('status', 'pending')->count(),
        'progress' => Auth::user()->tasks()->where('status', 'progress')->count(),
        'complete' => Auth::user()->tasks()->where('status', 'complete')->count(),
    ];

    return Inertia::render('SimplePage', [
        'tasks' => $tasks, // paginator object
        'counts' => $counts,
        'filters' => $request->only(['search', 'status']),
    ]);
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Tasks/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'required|nullable',
            'status'=>'required|in:pending,progress,complete',
            'due_date' => 'nullable|date|after_or_equal:today'
        ]);

        Auth::user()->tasks()->create([
            'title'=>$request->title,
            'description'=>$request->description,
            'status'=>$request->status,
            'due_date' => $request->due_date,
        ]);

        return redirect ()->route ('simple')->with('success', 'Task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task=Auth::user()->tasks()->findOrFail($id);
        return Inertia::render('Tasks/Show',[
            'task'=>$task
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task= Auth::user()->tasks()->findOrFail($id);
        return Inertia::render('Tasks/Edit',[
            'task'=>$task
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
      $task = Auth::user()->tasks()->findOrFail($id);

      $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'required|in:pending,progress,complete',
        'due_date' => 'nullable|date',
      ]);

      $task->update($request->only('title','description','status','due_date'));

      return redirect()->route('simple')->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
  public function destroy($id)
{
    $task = Auth::user()->tasks()->findOrFail($id);
    $task->delete();

    return redirect()->back()->with('success', 'Task deleted successfully');
}

}
