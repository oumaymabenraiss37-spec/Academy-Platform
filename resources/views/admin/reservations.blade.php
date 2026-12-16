
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Réservations - BEN Formation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Liste des réservations</h1>
            <p class="text-muted mb-0">
                Gestion des demandes des clients - BEN Formation
            </p>
        </div>

        <span class="badge bg-primary fs-6">
            Total : {{ $reservations->count() }}
        </span>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Barre de recherche --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <form action="{{ route('admin.reservations.index') }}" method="GET">
                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Rechercher par nom, email ou téléphone..."
                        value="{{ $search ?? '' }}"
                    >

                    <button type="submit" class="btn btn-primary">
                        Rechercher
                    </button>

                    <a href="{{ route('admin.reservations.index') }}"
                       class="btn btn-secondary">
                        Réinitialiser
                    </a>

                </div>
            </form>

        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Formule</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($reservations as $reservation)

                            <tr>
                                <td>{{ $reservation->id }}</td>
                                <td>{{ $reservation->nom }}</td>
                                <td>{{ $reservation->email }}</td>
                                <td>{{ $reservation->telephone }}</td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $reservation->formule }}
                                    </span>
                                </td>

                                <td>
                                    {{ $reservation->message ?: 'Aucun message' }}
                                </td>

                                <td>
                                    {{ $reservation->created_at
                                        ? \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    <form
                                        action="{{ route('admin.reservations.destroy', $reservation->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette réservation ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Supprimer
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Aucune réservation trouvée.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
