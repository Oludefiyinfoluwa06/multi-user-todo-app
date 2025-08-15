<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TodoController extends Controller
{
    use AuthorizesRequests;
    public function __construct()
    {
        $this->authorizeResource(Todo::class, 'todo');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = $user->todos()->orderBy('created_at', 'desc');

        if ($request->has('status')) {
            $query->where('status', $request->query('status'));
        }

        $perPage = (int) $request->query('per_page', 15);
        $todos = $query->paginate($perPage);

        return response()->json(['data' => $todos]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,completed,archived',
            'priority' => 'nullable|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $data['user_id'] = $request->user()->id;
        $todo = Todo::create($data);

        return response()->json(['data' => $todo], 201);
    }

    public function show(Todo $todo)
    {
        return response()->json(['data' => $todo]);
    }

    public function update(Request $request, Todo $todo)
    {
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,completed,archived',
            'priority' => 'nullable|in:low,medium,high',
            'due_date' => 'nullable|date',
            'user_id' => 'prohibited',
        ]);

        if (isset($data['status']) && $data['status'] === 'completed') {
            $data['completed_at'] = now();
        }

        $todo->update($data);

        return response()->json(['data' => $todo]);
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return response()->json([], 204);
    }

    public function complete(Todo $todo)
    {
        $todo->update(['status' => 'completed', 'completed_at' => now()]);
        return response()->json(['data' => $todo]);
    }

    public function reopen(Todo $todo)
    {
        $todo->update(['status' => 'pending', 'completed_at' => null]);
        return response()->json(['data' => $todo]);
    }

    public function bulk(Request $request)
    {
        $data = $request->validate([
            'ids' => 'required|array',
            'action' => 'required|in:complete,archive,delete',
        ]);

        $user = $request->user();
        $todos = $user->todos()->whereIn('id', $data['ids'])->get();

        foreach ($todos as $t) {
            if ($data['action'] === 'complete') {
                $t->update(['status' => 'completed', 'completed_at' => now()]);
            } elseif ($data['action'] === 'archive') {
                $t->update(['is_archived' => true]);
            } elseif ($data['action'] === 'delete') {
                $t->delete();
            }
        }

        return response()->json(['data' => ['count' => $todos->count()]]);
    }
}
