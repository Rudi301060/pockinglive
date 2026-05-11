<?php require_once APP_ROOT . '/app/Views/layouts/header.php'; ?>

<div class="container mt-4">

    <h1>Admin Dashboard</h1>

    <div class="card p-4 mt-3">

        <h3>Willkommen im Adminbereich</h3>

        <p>
            Du bist erfolgreich als Administrator eingeloggt.
        </p>

        <div class="mt-3">

            <a href="/dashboard" class="btn btn-dark">
                Dashboard
            </a>

            <a href="/members" class="btn btn-primary">
                Mitgliederverwaltung
            </a>

            <a href="/logout" class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>

</div>

<?php require_once APP_ROOT . '/app/Views/layouts/footer.php'; ?>