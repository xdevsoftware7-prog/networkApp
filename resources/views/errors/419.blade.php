<x-master title="Session Expire">
    <div class="container text-center py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-body p-5">
                        <h1 class="display-1 text-muted">419</h1>
                        <h2 class="mb-4">Session Expirée</h2>
                        <p class="text-secondary mb-5">
                            Désolé, {{ Auth::user()->name }}, votre session de sécurité a expiré car vous avez été
                            inactif
                            trop longtemps.
                        </p>
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5">
                            Se reconnecter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @section('script')
        <script>
            setTimeout(() => {
                window.location.href = {{ route('showLogin') }}
            }, 5000);
        </script>
    @endsection

</x-master>
