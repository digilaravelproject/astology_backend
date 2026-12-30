<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Astrologer;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Default to regular users unless a specific type is requested
        $type = $request->input('type', 'user');

        $query = User::query()->latest()->where('user_type', $type);

        // Filtering logic
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if (in_array($status, ['active', 'inactive'])) {
                $query->where('profile_completed', $status === 'active');
            }
        }

        // Include relationships we show on the list
        $query->with(['astrologer', 'wallet']);

        $users = $query->paginate(15)->appends($request->all());

        $totalUsers = User::where('user_type', 'user')->count();

        return view('admin.users.index', compact('users', 'totalUsers', 'type'));
    }

    /**
     * AJAX: return paginated user data as JSON for real-time table refresh.
     */
    public function getData(Request $request)
    {
        $type = $request->input('type', 'user');

        $query = User::query()->latest()->where('user_type', $type);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if (in_array($status, ['active', 'inactive'])) {
                $query->where('profile_completed', $status === 'active');
            }
        }

        $users = $query->with(['astrologer', 'wallet'])->paginate(15)->appends($request->all());

        return response()->json([
            'data' => $users->getCollection()->map(function ($user) {
                $walletBalance = optional($user->wallet)->balance ?? 0;
                $statusLabel = $user->profile_completed ? 'Active' : 'Inactive';
                $joinedIst = $user->created_at?->copy()->setTimezone('Asia/Kolkata');
                return [
                    'id'          => $user->id,
                    'name'        => $user->name,
                    'email'       => $user->email ?? '-',
                    'phone'       => $user->phone ?? '-',
                    'wallet'      => number_format($walletBalance, 2),
                    'user_type'   => $user->user_type,
                    'joined'      => $joinedIst?->format('d M Y') ?? '-',
                    'joined_time' => $joinedIst ? ($joinedIst->format('h:i A') . ' IST') : '',
                    'status'      => $statusLabel,
                    'status_key'  => $user->profile_completed ? 'active' : 'inactive',
                ];
            })->values(),
            'total'   => $users->total(),
            'from'    => $users->firstItem() ?? 0,
            'to'      => $users->lastItem() ?? 0,
            'current' => $users->currentPage(),
            'last'    => $users->lastPage(),
        ]);
    }

    /**
     * AJAX: bulk delete selected users.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|exists:users,id',
        ]);

        $deleted = 0;
        DB::transaction(function () use ($request, &$deleted) {
            foreach ($request->ids as $id) {
                $user = User::where('user_type', 'user')->find($id);
                if (!$user) {
                    continue;
                }

                $userId = $user->id;

                // Clean up user media folder (best effort)
                try {
                    Storage::disk('public')->deleteDirectory('users/' . $userId);
                    if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                        Storage::disk('public')->delete($user->profile_photo);
                    }
                } catch (\Throwable $e) {
                    Log::warning("Failed to delete user storage files for ID {$userId}: " . $e->getMessage());
                }

                // Wallet & transactions
                if (Schema::hasTable('wallets')) {
                    $walletIds = DB::table('wallets')->where('user_id', $userId)->pluck('id')->all();
                    if (!empty($walletIds) && Schema::hasTable('wallet_transactions')) {
                        DB::table('wallet_transactions')->whereIn('wallet_id', $walletIds)->delete();
                    }
                    DB::table('wallets')->where('user_id', $userId)->delete();
                }

                // Sessions linked to this user row only
                foreach (['chat_sessions', 'call_sessions'] as $tbl) {
                    if (Schema::hasTable($tbl)) {
                        DB::table($tbl)
                            ->where('consumer_id', $userId)
                            ->orWhere('provider_id', $userId)
                            ->delete();
                    }
                }

                // Other user-owned records
                foreach ([
                    'kundlis',
                    'matrimony_profiles',
                    'app_notifications',
                    'user_devices',
                    'astrologer_reviews',
                    'astrologer_communities',
                ] as $tbl) {
                    if (Schema::hasTable($tbl) && Schema::hasColumn($tbl, 'user_id')) {
                        DB::table($tbl)->where('user_id', $userId)->delete();
                    }
                }

                // Revoke Sanctum tokens and delete ONLY this user row
                $user->tokens()->delete();
                $user->delete();

                $deleted++;
            }
        });

        return response()->json([
            'status'  => 'success',
            'message' => "{$deleted} user(s) deleted successfully.",
            'deleted' => $deleted,
        ]);
    }
    public function create()
    {
        $plans = Plan::pluck('name', 'id');
        return view('admin.users.form', compact('plans'))->with('user', null);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userType = $request->input('user_type', 'user');

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->where(fn ($query) => $query->where('user_type', $userType)),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->where(fn ($query) => $query->where('user_type', $userType)),
            ],
            'password' => 'required|string|min:8',
            'user_type' => 'required|in:user,astrologer',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gender' => 'nullable|in:male,female',
            'date_of_birth' => 'nullable|date',
            'time_of_birth' => 'nullable',
            'place_of_birth' => 'nullable|string|max:255',
            'languages' => 'nullable|string|max:255',
        ]);

        $data = $this->prepareUserData($request);
        $data['password'] = Hash::make($request->password);

        $user = User::create($data);

        if ($request->user_type === 'astrologer') {
            Astrologer::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'years_of_experience' => $request->years_of_experience ?? 0,
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::with('astrologer')->findOrFail($id);
        $plans = Plan::pluck('name', 'id');
        return view('admin.users.form', compact('user', 'plans'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = User::with(['astrologer', 'wallet'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $userType = $request->input('user_type', $user->user_type);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->where(fn ($query) => $query->where('user_type', $userType))
                    ->ignore($user->id),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'phone')
                    ->where(fn ($query) => $query->where('user_type', $userType))
                    ->ignore($user->id),
            ],
            'user_type' => 'required|in:user,astrologer',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gender' => 'nullable|in:male,female',
            'date_of_birth' => 'nullable|date',
            'time_of_birth' => 'nullable',
            'place_of_birth' => 'nullable|string|max:255',
            'languages' => 'nullable|string|max:255',
        ]);

        $data = $this->prepareUserData($request);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Manage astrologer profile
        if ($request->user_type === 'astrologer') {
            $astrologer = Astrologer::firstOrCreate(
                ['user_id' => $user->id],
                ['status' => 'pending']
            );
            
            if ($request->has('years_of_experience')) {
                $astrologer->update([
                    'years_of_experience' => $request->years_of_experience,
                ]);
            }
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove only the regular user account and its associated records.
     * Any separate astrologer account sharing the same phone/email is untouched.
     */
    public function destroy($id)
    {
        $user = User::where('user_type', 'user')->findOrFail($id);

        try {
            DB::transaction(function () use ($user) {
                $userId = $user->id;

                // Clean up user media folder (best effort)
                try {
                    Storage::disk('public')->deleteDirectory('users/' . $userId);
                    if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                        Storage::disk('public')->delete($user->profile_photo);
                    }
                } catch (\Throwable $e) {
                    Log::warning("Failed to delete user storage files for ID {$userId}: " . $e->getMessage());
                }

                // Wallet & transactions
                if (Schema::hasTable('wallets')) {
                    $walletIds = DB::table('wallets')->where('user_id', $userId)->pluck('id')->all();
                    if (!empty($walletIds) && Schema::hasTable('wallet_transactions')) {
                        DB::table('wallet_transactions')->whereIn('wallet_id', $walletIds)->delete();
                    }
                    DB::table('wallets')->where('user_id', $userId)->delete();
                }

                // Sessions linked to this user row only
                foreach (['chat_sessions', 'call_sessions'] as $tbl) {
                    if (Schema::hasTable($tbl)) {
                        DB::table($tbl)
                            ->where('consumer_id', $userId)
                            ->orWhere('provider_id', $userId)
                            ->delete();
                    }
                }

                // Other user-owned records
                foreach ([
                    'kundlis',
                    'matrimony_profiles',
                    'app_notifications',
                    'user_devices',
                    'astrologer_reviews',
                    'astrologer_communities',
                ] as $tbl) {
                    if (Schema::hasTable($tbl) && Schema::hasColumn($tbl, 'user_id')) {
                        DB::table($tbl)->where('user_id', $userId)->delete();
                    }
                }

                // Revoke Sanctum tokens and delete ONLY this user row
                $user->tokens()->delete();
                $user->delete();
            });

            return redirect()->route('admin.users.index')
                ->with('success', 'User deleted successfully. Any linked astrologer account with the same number remains untouched.');
        } catch (\Throwable $e) {
            Log::error("Admin delete user failed for ID {$id}: " . $e->getMessage());
            return redirect()->route('admin.users.index')
                ->with('error', 'Failed to delete user. Please check server logs for details.');
        }
    }

    protected function prepareUserData(Request $request): array
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'user_type' => $request->user_type,
            'city' => $request->city,
            'country' => $request->country,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'time_of_birth' => $request->time_of_birth,
            'place_of_birth' => $request->place_of_birth,
            'languages' => $request->filled('languages') ? array_values(array_filter(array_map('trim', explode(',', $request->languages)))) : [],
        ];

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('profile_photos', $filename, 'public');
            $data['profile_photo'] = $path;
        }

        return $data;
    }

    /**
     * Toggle the status of an astrologer.
     */
    public function toggleStatus(Request $request, $id)
    {
        $user = User::with('astrologer')->findOrFail($id);

        if ($user->user_type !== 'astrologer' || !$user->astrologer) {
            return back()->with('error', 'User is not an astrologer.');
        }

        $newStatus = $request->input('status');
        
        if (in_array($newStatus, ['approved', 'pending', 'rejected'])) {
            $user->astrologer->update(['status' => $newStatus]);
            return back()->with('success', 'Astrologer status updated successfully.');
        }

        return back()->with('error', 'Invalid status.');
    }
}
