<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\Services\UserServiceInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * The user service instance
     *
     * @var UserServiceInterface
     */
    protected $userService;

    /**
     * UserController constructor
     *
     * @param UserServiceInterface $userService
     */
    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Display a listing of users
     *
     * @return Response
     */
    public function index(): Response
    {
        // Example: Get users through service
        // $users = $this->userService->getAllUsers();
        
        return Inertia::render('Users/Index', [
            // 'users' => $users,
        ]);
    }

    /**
     * Show the form for creating a new user
     *
     * @return Response
     */
    public function create(): Response
    {
        return Inertia::render('Users/Create');
    }

    /**
     * Store a newly created user
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = $this->userService->createUser($validated);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user
     *
     * @param int $id
     * @return Response
     */
    public function show(int $id): Response
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            abort(404);
        }

        return Inertia::render('Users/Show', [
            'user' => $user,
        ]);
    }

    /**
     * Show the form for editing the specified user
     *
     * @param int $id
     * @return Response
     */
    public function edit(int $id): Response
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            abort(404);
        }

        return Inertia::render('Users/Edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the specified user
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
        ]);

        $user = $this->userService->updateUser($id, $validated);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(int $id)
    {
        $this->userService->deleteUser($id);

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}

