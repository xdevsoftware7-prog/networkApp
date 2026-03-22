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
            <p class="card-text">{{ $publication->body }}</p>
            <span>J'aime</span>
            <span>Commentaire</span>
        </div>
        <div class="card-footer">
            <form class="d-inline" action="{{ route('restorePublication', $publication->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">Restore</button>
            </form>
            <button class="btn btn-outline-danger" data-bs-toggle="modal"
                data-bs-target="#delete_{{ $publication->id }}" >Supprimer</button>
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
                            Voulez Vriament supprimer cette publication une fois pour toute?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <form class="d-inline" action="{{ route('hardDeletePublication', $publication->id) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger" type="submit">Confirmer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
