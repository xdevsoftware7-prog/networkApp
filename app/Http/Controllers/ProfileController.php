<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Mail\ProfileMailer;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Gate::authorize('viewAny', Profile::class);
        $profiles = Profile::orderBy('id', 'desc')->paginate(6);
        return view('profiles.index', compact('profiles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('profiles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProfileRequest $request)
    {
        $formData = $request->validated();
        $formData['password'] = Hash::make($request->password);
        if ($request->has('image')) {
            $formData['image'] = $request->file('image')->store('profiles', 'public');
        }
        $formData['role'] = 'user';
        $profile = Profile::create($formData);
        Mail::to($request->input('email'))->send(new ProfileMailer($profile));
        return to_route('profiles.index')->with('success', 'Le profile est bien ajouté');
    }

    /**
     * Display the specified resource.
     */
    public function show(Profile $profile)
    {
        $profile->load([
            'publications' => function ($query) {
                $query->latest(); // Pour avoir ses posts du plus récent au plus ancien
            },
            'likedPublications' => function ($query) {
                $query->with('profile'); // Optionnel : charge aussi l'auteur des posts likés
            }
        ]);
        return view('profiles.show', compact('profile'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profile $profile)
    {
        return view('profiles.edit', compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profile $profile)
    {
        $formData = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required|confirmed|min:6',
            'password_confirmation' => 'required',
            'bio' => 'required|min:15',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp'
        ]);

        $formData['password'] = Hash::make($request->input('password'));
        if ($request->has('image')) {
            if ($profile->image) {
                Storage::disk('public')->delete($profile->image);
            }
            $formData['image'] = $request->file('image')->store('profiles', 'public');
        }
        $profile->update($formData);
        return to_route('profiles.index')->with('success', 'Profile est bien midifié');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile)
    {
        $profile->delete();
        return to_route('profiles.index')->with('success', 'Profile est bien supprimé');
    }
    public function showHistorique()
    {
        $profiles = Profile::onlyTrashed()->get();
        Gate::authorize('showHistoriqueProfiles', Profile::class);
        return view('profiles.historique', compact('profiles'));
    }
    public function hardDelete(string $id)
    {
        $profile = Profile::withTrashed()->findOrFail($id);
        Gate::authorize('forceDelete', $profile);
        if ($profile->image) {
            Storage::disk('public')->delete($profile->image);
        }
        $profile->forceDelete();
        return to_route('profiles.index')->with('success', 'profile est supprimer definitivement');
    }
    public function restore(string $id)
    {
        $profile = Profile::withTrashed()->findOrFail($id);
        Gate::authorize('restore', $profile);
        $profile->restore();
        return to_route('profiles.index')->with('success', 'profile est bien restorer');
    }
}
