<?php
namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
class TaskController extends Controller
{
    public function index(Request $request)
    {
        // doar categoriile și sarcinile utilizatorului autentificat
        $categories = $request->user()->categories;
        $query = $request->user()->tasks()->with('category');
        if ($request->filled('category')) {
            $query->where('id_category', $request->category);
        }
        $tasks = $query->get();
        return view('tasks.index', compact('tasks', 'categories'));
    }
    public function create(Request $request)
    {
        $categories = $request->user()->categories;
        return view('tasks.create', compact('categories'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline'    => 'nullable|date',
            // categoria trebuie să existe și să aparțină utilizatorului
            'id_category' => ['required', Rule::exists('categories', 'id_category')
                                ->where('user_id', $request->user()->id)],
        ]);
        // user_id se completează automat prin relația user -> tasks
        $request->user()->tasks()->create($request->only([
            'title', 'description', 'deadline', 'id_category'
        ]));
        return redirect()->route('tasks.index')
                         ->with('success', 'Sarcină adăugată!');
    }
    public function edit(Request $request, Task $task)
    {
        Gate::authorize('update', $task);
        $categories = $request->user()->categories;
        return view('tasks.edit', compact('task', 'categories'));
    }
    public function update(Request $request, Task $task)
    {
        Gate::authorize('update', $task);
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline'    => 'nullable|date',
            'id_category' => ['required', Rule::exists('categories', 'id_category')
                                ->where('user_id', $request->user()->id)],
        ]);
        $task->update($request->only([
            'title', 'description', 'deadline', 'id_category'
        ]));
        return redirect()->route('tasks.index')
                         ->with('success', 'Sarcină actualizată!');
    }
    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);
        $task->delete();
        return redirect()->route('tasks.index')
                         ->with('success', 'Sarcină ștearsă!');
    }
    // Marcare ca finalizată / nefinalizată
    public function toggleStatus(Task $task)
    {
        Gate::authorize('update', $task);
        $task->update(['status' => !$task->status]);
        return redirect()->route('tasks.index')
                         ->with('success', 'Status actualizat!');
    }
}
