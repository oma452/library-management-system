<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    /**
     * Display a listing of members.
     */
    public function index(Request $request)
    {
        $query = Member::with('user');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('member_id', 'like', "%{$search}%");
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->paginate(15);

        return view('admin.members.index', compact('members'));
    }

    /**
     * Show the form for creating a new member.
     */
    public function create()
    {
        return view('admin.members.create');
    }

    /**
     * Store a newly created member in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
        ]);

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'member',
        ]);

        // Create member profile
        Member::create([
            'user_id' => $user->id,
            'member_id' => 'MEM' . str_pad($user->id, 6, '0', STR_PAD_LEFT),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'membership_date' => now(),
            'expiry_date' => now()->addYear(), // Default 1 year membership
            'status' => 'active',
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', 'Member added successfully.');
    }

    /**
     * Display the specified member.
     */
    public function show(Member $member)
    {
        $member->load(['user', 'transactions.book', 'activeLoans.book']);
        
        $activeLoans = $member->activeLoans()->count();
        $overdueLoans = $member->overdueLoans()->count();

        return view('admin.members.show', compact('member', 'activeLoans', 'overdueLoans'));
    }

    /**
     * Show the form for editing the specified member.
     */
    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    /**
     * Update the specified member in storage.
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $member->user_id],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'status' => ['required', 'in:active,suspended,expired'],
        ]);

        // Update user
        $member->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Update member
        $member->update([
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', 'Member updated successfully.');
    }

    /**
     * Update member status only.
     */
    public function updateStatus(Request $request, Member $member)
    {
        $request->validate([
            'status' => ['required', 'in:active,suspended,expired'],
        ]);

        $member->status = $request->status;
        $member->save();

        return back()->with('success', 'Member status updated to ' . $request->status . '.');
    }

    /**
     * Renew member's membership.
     */
    public function renewMembership(Request $request, Member $member)
    {
        $request->validate([
            'years' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $member->renewMembership($request->years);

        return back()->with('success', "Membership renewed for {$request->years} year(s). New expiry date: " . $member->expiry_date->format('M d, Y'));
    }

    /**
     * Remove the specified member from storage.
     */
    public function destroy(Member $member)
    {
        // Check if member has active loans
        if ($member->activeLoans()->exists()) {
            return back()->with('error', 'Cannot delete member with active loans.');
        }

        $member->user->delete(); // This will cascade delete the member

        return redirect()->route('admin.members.index')
            ->with('success', 'Member deleted successfully.');
    }
}
