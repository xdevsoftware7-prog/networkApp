<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Publication;
use App\Models\PublicationProfileLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function likePub(Request $request, Publication $publication)
    {
        $user = Auth::user();
        $type = $request->input('type'); // 'heart', 'smile', etc.

        // On vérifie si l'utilisateur a déjà cette réaction précise
        $existing = $user->likedPublications()
            ->where('publication_id', $publication->id)
            ->wherePivot('reaction_type', $type)
            ->exists();

        if ($existing) {
            //user veut supprimer sa réaction
            $user->likedPublications()->detach($publication->id);
            $status = 'detached';
        } else {
            // On met à jour ou on crée la réaction
            $user->likedPublications()->syncWithoutDetaching([
                $publication->id => ['reaction_type' => $type]
            ]);
            $status = 'attached';
        }

        return response()->json([
            'status' => $status,
            'type' => $type,
            'count' => $publication->likers()->count()
        ]);
    }
}
