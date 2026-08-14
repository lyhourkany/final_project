<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LibrarianController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $librarians = User::where('role', 'librarian')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('librarians.index', compact('librarians', 'search'));
    }

    public function create()
    {
        return view('librarians.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'librarian',
            'is_active' => true,
        ]);

        return redirect()->route('librarians.index')
            ->with('success', 'Librarian account created successfully.');
    }

    public function edit(User $librarian)
    {
        if ($librarian->role !== 'librarian') {
            abort(404);
        }
        return view('librarians.edit', compact('librarian'));
    }

    public function update(Request $request, User $librarian)
    {
        if ($librarian->role !== 'librarian') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $librarian->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $librarian->update($data);

        return redirect()->route('librarians.index')
            ->with('success', 'Librarian account updated successfully.');
    }

    public function toggleStatus(User $librarian)
    {
        if ($librarian->role !== 'librarian') {
            abort(404);
        }

        $librarian->is_active = !$librarian->is_active;
        $librarian->save();

        $statusMessage = $librarian->is_active ? 'enabled' : 'disabled';

        return redirect()->route('librarians.index')
            ->with('success', "Librarian account {$statusMessage} successfully (historical borrowing records are preserved).");
    }
}
