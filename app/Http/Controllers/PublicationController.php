<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicationRequest;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PublicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $publications = Publication::with(['profile', 'likers' => function ($query) {
            // On s'assure de charger la pivot pour chaque liker
            $query->select('profiles.id')->withPivot('reaction_type');
        }])->latest()->get();
        // $publications = Publication::with('likers')->orderBy('id', 'desc')->paginate(5);
        return view('publications.index', compact('publications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('publications.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PublicationRequest $request)
    {
        $formData = $request->validated();

        $profile_id = Auth::user()->id;
        $formData['profile_id'] = $profile_id;

        if ($request->has('image')) {
            $formData['image'] = $request->file('image')->store('publications', 'public');
        }


        Publication::create($formData);
        return to_route('publications.index')->with('success', 'publication est bien ajouté');
    }

    /**
     * Display the specified resource.
     */
    public function show(Publication $publication)
    {
        return view('publications.show', compact('publication'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Publication $publication)
    {
        Gate::authorize('update', $publication);
        return view('publications.edit', compact('publication'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PublicationRequest $request, Publication $publication)
    {
        Gate::authorize('update', $publication);
        $formData = $request->validated();

        if ($request->has('image')) {
            if ($publication->image && $publication->image !== 'publications/default.png') {
                Storage::disk('public')->delete($publication->image);
            }
            $formData['image'] = $request->file('image')->store('publications', 'public');
        }


        $publication->update($formData);

        return to_route('publications.index')->with('success', 'publication est bien modifié');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publication $publication)
    {
        Gate::authorize('delete', $publication);
        $publication->delete();
        return to_route('publications.index')->with('success', 'publication est bien supprimer');
    }

    public function showHistorique()
    {
        $publications = Publication::onlyTrashed()->get();
        Gate::authorize('showHistoriquePublications', Publication::class);
        return view('publications.historique', compact('publications'));
    }
    public function hardDelete(string $id)
    {
        $publication = Publication::withTrashed()->findOrFail($id);
        Gate::authorize('forceDelete', $publication);

        if ($publication->image) {
            Storage::disk('public')->delete($publication->image);
        }
        $publication->forceDelete();
        return to_route('publications.index')->with('success', 'publication est supprimer definitivement');
    }
    public function restore(string $id)
    {
        $publication = Publication::withTrashed()->findOrFail($id);
        Gate::authorize('restore', $publication);
        $publication->restore();
        return to_route('publications.index')->with('success', 'publication est bien restorer');
    }
}
