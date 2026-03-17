<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Http\Requests\TodoRequest;
use Exception;

class TodoController extends Controller
{
    public function index()
    {
        try {

            $todos = Todo::with('user')->get();

            return response()->json($todos, 200);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Erreur lors de la récupération des tâches'
            ], 500);
        }
    }

    public function store(TodoRequest $request)
    {
        try {

           $data = $request->validated();

if ($request->hasFile('image')) {
    $data['image'] = $request->file('image')->store('todos/images', 'public');
}

if ($request->hasFile('file')) {
    $data['file'] = $request->file('file')->store('todos/files', 'public');
}

$todo = Todo::create($data);

            return response()->json([
                'message' => 'Tâche créée',
                'data' => $todo
            ], 201);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Action non autorisée'
            ], 401);
        }
    }

    public function show(Todo $todo)
    {
        try {

            $todo->load('user');

            return response()->json($todo, 200);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Tâche non trouvée'
            ], 404);
        }
    }

    public function update(TodoRequest $request, Todo $todo)
    {
        try {

           $data = $request->validated();

if ($request->hasFile('image')) {
    $data['image'] = $request->file('image')->store('todos/images', 'public');
}

if ($request->hasFile('file')) {
    $data['file'] = $request->file('file')->store('todos/files', 'public');
}

$todo->update($data);

            return response()->json([
                'message' => 'Tâche mise à jour',
                'data' => $todo
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Erreur de mise à jour'
            ], 500);
        }
    }

    public function destroy(Todo $todo)
    {
        try {

            $todo->delete();

            return response()->json([
                'message' => 'Tâche supprimée'
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Suppression impossible'
            ], 500);
        }
    }
}