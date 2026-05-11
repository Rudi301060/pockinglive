<?php

if (empty($_SESSION['user'])) {

    header('Location: /login');
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {

    die('403 Zugriff verweigert');
}
?>

<div class="container py-4">

    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="/dashboard" class="btn btn-dark">
            Dashboard
        </a>

        <a href="/members/create" class="btn btn-primary">
            Neues Mitglied
        </a>

        <a href="/logout" class="btn btn-secondary">
            Logout
        </a>

    </div>

    <h1 class="mb-4">
        Mitgliederverwaltung
    </h1>

    <?php if (!empty($_SESSION['success'])) : ?>

        <div class="alert alert-success">

            <?= htmlspecialchars($_SESSION['success']) ?>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])) : ?>

        <div class="alert alert-danger">

            <?= htmlspecialchars($_SESSION['error']) ?>

        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Name</th>

                            <th>E-Mail</th>

                            <th>Benutzername</th>

                            <th>Status</th>

                            <th>Rolle</th>

                            <th>Aktion</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($members as $member) : ?>

                        <tr>

                            <td>
                                <?= (int)$member['id'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $member['firstname']
                                    . ' ' .
                                    $member['lastname']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($member['email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($member['username']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($member['status']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($member['role']) ?>
                            </td>

                            <td>

                                <a
                                    class="btn btn-sm btn-primary"
                                    href="/members/edit?id=<?= (int)$member['id'] ?>"
                                >
                                    Bearbeiten
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>