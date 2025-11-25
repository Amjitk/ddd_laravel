<?php

namespace App\Application\Controllers;

use App\Application\Requests\StoreUserRequest;
use App\Application\Requests\UpdateUserRequest;
use App\Boundary\Commands\CreateUserCommand;
use App\Boundary\Commands\DeleteUserCommand;
use App\Boundary\Commands\GetAllUsersCommand;
use App\Boundary\Commands\GetUserCommand;
use App\Boundary\Commands\UpdateUserCommand;
use App\Boundary\Handlers\CreateUserHandler;
use App\Boundary\Handlers\DeleteUserHandler;
use App\Boundary\Handlers\GetAllUsersHandler;
use App\Boundary\Handlers\GetUserHandler;
use App\Boundary\Handlers\UpdateUserHandler;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct() {}

    public function index(GetAllUsersHandler $handler): JsonResponse
    {
        $command = new GetAllUsersCommand();
        $data = $handler->handle($command);
        return response()->json(['users' => $data]);
    }

    public function show(int $id, GetUserHandler $handler): JsonResponse
    {
        $command = new GetUserCommand($id);
        $data = $handler->handle($command);

        if (!$data) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json($data);
    }

    public function store(StoreUserRequest $request, CreateUserHandler $handler): JsonResponse
    {
        $command = new CreateUserCommand(
            $request->name,
            $request->email,
            $request->password,
            $request->address
        );

        $data = $handler->handle($command);

        return response()->json($data, 201);
    }

    public function update(UpdateUserRequest $request, int $id, UpdateUserHandler $handler): JsonResponse
    {
        $command = new UpdateUserCommand(
            $id,
            $request->name,
            $request->email,
            $request->password,
            $request->address
        );

        try {
            $data = $handler->handle($command);
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function destroy(int $id, DeleteUserHandler $handler): JsonResponse
    {
        $command = new DeleteUserCommand($id);

        try {
            $handler->handle($command);
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }
}
