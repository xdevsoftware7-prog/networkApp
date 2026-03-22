@props(['publication'])
<div class="col justify-content-center w-100">
    <div class="card my-3">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <strong>{{ $publication->profile->name }}</strong>
                <strong>{{ $publication->created_at->format('Y-m-d') }}</strong>
            </div>
            <div class="text-center">
                <img style="width: 200px;"
                    src="{{ $publication->image ? asset('storage/' . $publication->image) : asset('storage/default_img.png') }}"
                    class="card-img-top" alt="...">
            </div>

        </div>
        <div class="card-body">
            <h5 class="card-title">{{ $publication->titre }}</h5>
            <p class="card-text text-secondary">{{ $publication->body }}</p>

            <hr>

            <div class="reactions-container d-flex align-items-center gap-2">
                @php
                    // Mapping des icônes Font Awesome 6
                    $reactions = [
                        'heart' => ['icon' => 'fa-heart', 'color' => 'text-danger'],
                        'smile' => ['icon' => 'fa-face-smile', 'color' => 'text-warning'],
                        'support' => ['icon' => 'fa-thumbs-up', 'color' => 'text-primary'],
                        'unsupport' => ['icon' => 'fa-thumbs-down', 'color' => 'text-secondary'],
                    ];

                    $userReaction = $publication->likers->where('id', Auth::id())->first()?->pivot->reaction_type;
                @endphp

                @foreach ($reactions as $key => $data)
                    <button
                        class="btn btn-light btn-sm btn-reaction {{ $userReaction === $key ? 'border-primary shadow-sm' : '' }}"
                        data-id="{{ $publication->id }}" data-type="{{ $key }}" title="{{ ucfirst($key) }}">

                        <i
                            class="fa-solid {{ $data['icon'] }} {{ $userReaction === $key ? $data['color'] : 'text-muted opacity-50' }}"></i>
                    </button>
                @endforeach

                <span class="ms-2 small text-muted">
                    <strong class="like-count">{{ $publication->likers->count() }}</strong> réactions
                </span>
            </div>
        </div>
        <div class="card-footer">
            @can('update', $publication)
                <a href="{{ route('publications.edit', $publication->id) }}" class="btn btn-outline-primary">Modifier</a>
            @endcan
            @can('delete', $publication)
                <button class="btn btn-outline-danger" data-bs-toggle="modal"
                    data-bs-target="#delete_{{ $publication->id }}" data-id="{{ $publication->id }}">Supprimer</button>
                <div class="modal fade" id="delete_{{ $publication->id }}" tabindex="-1"
                    aria-labelledby="exampleModalLabel" aria-hidden="false">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Confirmation de Suppression</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Voulez Vriament supprimer cette publication?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <form class="d-inline" action="{{ route('publications.destroy', $publication->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger" type="submit">Confirmer</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan
            <div class="mt-3">
                <form action="{{ route('commentaires.store', $publication->id) }}" method="POST" class="mb-3">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="contenu" class="form-control form-control-sm"
                            placeholder="Écrire un commentaire..." required>
                        <button class="btn btn-sm btn-primary" type="submit">Envoyer</button>
                    </div>
                </form>

                <div class="text-muted small">
                    <a href="{{ route('publications.show', $publication->id) }}" class="text-decoration-none">
                        Voir les {{ $publication->commentaires->count() }} commentaires
                    </a>
                </div>
            </div>
            <div class="mt-4 border border-secondary p-2">
                <h4>Commentaires ({{ $publication->commentaires->count() }})</h4>
                <hr>

                @foreach ($publication->commentaires as $commentaire)
                    <div class="d-flex mb-3 border-bottom pb-2">
                        <div class="ms-2">
                            <strong>{{ $commentaire->profile->name }}</strong>
                            <small class="text-muted">{{ $commentaire->created_at->diffForHumans() }}</small>
                            <p class="mb-0">{{ $commentaire->contenu }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
