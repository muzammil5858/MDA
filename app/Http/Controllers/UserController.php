<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LoginBiometric;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $data = User::orderBy('id', 'DESC')->paginate(5);

        return view('users.index', compact('data'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a user.
     */
    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();

        $sectors = \App\Models\Sector::orderBy('name')->get(['id', 'name']);

        return view('users.create', compact('roles', 'sectors'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'name'     => 'required',
            'email'    => 'nullable',
            'password' => 'required|same:confirm-password',
            'roles'    => 'required',
            'cnic'     => 'required',
            'phoneno'  => 'required|size:11',
            'sectors' => 'required|array|min:1',
            'sectors.*' => 'required|integer|distinct|exists:sectors,id',
        ]);

        $input = $data;

        $sectorIds = array_map('intval', $data['sectors']);
        unset($input['sectors']);
        // Keep the existing storage column; its values are sector IDs.
        $input['town'] = json_encode($sectorIds);

        if (auth()->user()->hasRole('front-desk')) {
            $input['source'] = 'fd-' . auth()->user()->id;
        }

        $input['password'] = Hash::make($input['password']);

        $user = User::create($input);

        if (!empty($request->biometric)) {
            $bio = collect(json_decode($request->biometric))->first();

            if ($bio) {
                LoginBiometric::create([
                    'cnic'        => $bio->cnic,
                    'image'       => $bio->image,
                    'code'        => $bio->code,
                    'template'    => $bio->template,
                    'device_type' => 'Secugen',
                    'status'      => $bio->status,
                    'timestamp'   => $bio->timestamp,
                ]);
            }
        }

        $user->assignRole($request->input('roles'));

        if (auth()->user()->hasRole('front-desk')) {
            return redirect()->route('fd.index')
                ->with('success', 'User created successfully');
        }

        return redirect()->route('users.index')
            ->with('success', 'User created successfully');
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);

        if ($user->town && is_string($user->town)) {
            $user->town = json_decode($user->town, true);
        }

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);

        $roles = Role::pluck('name', 'name')->all();

        $userRole = $user->roles->pluck('name', 'name')->all();

        return view('users.edit', compact('user', 'roles', 'userRole'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        /*
         * Basic validation rules.
         */
        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'password' => 'nullable|string|min:8|same:confirm-password',
            'roles'    => 'required|array|min:1',
            'roles.*'  => 'required|exists:roles,name',
            'cnic'     => 'required',
            'town'     => 'required|array|min:1',
            'town.*'   => 'required|integer|distinct|exists:sectors,id',
            'blocks'   => 'required|array',
        ];

        /*
         * Validate that every selected sector has at least
         * one block, and every block belongs to that sector.
         */
        foreach ((array) $request->input('town', []) as $sectorId) {
            $rules["blocks.$sectorId"] = 'required|array|min:1';

            $rules["blocks.$sectorId.*"] = [
                'required',
                'integer',
                Rule::exists('blocks', 'id')
                    ->where(function ($query) use ($sectorId) {
                        $query->where('sector_id', $sectorId);
                    }),
            ];
        }

        $messages = [
            'name.required' => 'Please enter the user name.',
            'email.required' => 'Please enter the email address.',
            'email.email' => 'Please enter a valid email address.',
            'roles.required' => 'Please select at least one role.',
            'roles.min' => 'Please select at least one role.',
            'cnic.required' => 'Please enter the CNIC.',
            'town.required' => 'Please select at least one sector.',
            'town.array' => 'Invalid sector selection.',
            'town.min' => 'Please select at least one sector.',
            'blocks.required' => 'Please select blocks for every selected sector.',
            'blocks.*.required' => 'Please select at least one block for every selected sector.',
            'blocks.*.array' => 'Invalid block selection.',
            'blocks.*.min' => 'Please select at least one block for every selected sector.',
            'blocks.*.*.exists' => 'The selected block does not belong to its sector.',
            'blocks.*.*.integer' => 'Invalid block selected.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.same' => 'Password and confirm password must match.',
        ];

        $validated = Validator::make(
            $request->all(),
            $rules,
            $messages
        )->validate();

        /*
         * Keep the current password if no new password is entered.
         */
        $password = $request->filled('password')
            ? Hash::make($validated['password'])
            : $user->password;

        /*
         * Prepare sector IDs and sector-wise block IDs.
         */
        $townIds = array_map('intval', $validated['town']);

        $selectedBlocks = [];

        foreach ($townIds as $sectorId) {
            $selectedBlocks[$sectorId] = array_values(
                array_unique(
                    array_map(
                        'intval',
                        $validated['blocks'][$sectorId]
                    )
                )
            );
        }

        /*
         * Save user data and roles inside a transaction.
         */
        DB::transaction(function () use (
            $user,
            $validated,
            $password,
            $townIds,
            $selectedBlocks
        ) {
            $user->update([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'cnic'     => $validated['cnic'],
                'town'     => json_encode($townIds),
                'blocks'   => json_encode($selectedBlocks),
                'password' => $password,
            ]);

            $user->syncRoles($validated['roles']);
        });

        if (auth()->user()->hasRole('front-desk')) {
            return redirect()->route('fd.index')
                ->with('success', 'User updated successfully');
        }

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully');
    }
}
