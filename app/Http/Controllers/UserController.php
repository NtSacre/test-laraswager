<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UserRequest;
use Exception;

class UserController extends Controller
{
    public function index()
    {
        try {
            $users = User::with('todos')->get();

            return response()->json($users, 200);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Erreur lors de la récupération des utilisateurs'
            ], 500);
        }
    }

    public function store(UserRequest $request)
    {
        try {

            $user = User::create($request->validated());

            return response()->json([
                'message' => 'Utilisateur créé',
                'data' => $user
            ], 201);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Action non autorisée'
            ], 401);
        }
    }

    public function show(User $user)
    {
        try {

            $user->load('todos');

            return response()->json($user, 200);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }
    }

    public function update(UserRequest $request, User $user)
    {
        try {

            $user->update($request->validated());

            return response()->json([
                'message' => 'Utilisateur mis à jour',
                'data' => $user
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Erreur de mise à jour'
            ], 500);
        }
    }

    public function destroy(User $user)
    {
        try {

            $user->delete();

            return response()->json([
                'message' => 'Utilisateur supprimé'
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'message' => 'Suppression impossible'
            ], 500);
        }
    }
}