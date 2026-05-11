<?php

if (empty($_SESSION['user'])) {

    header('Location: /login');
    exit;
}

require_once APP_ROOT . '/app/Views/layouts/header.php';
?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="h3 mb-0">
            Mitgliederverwaltung
        </h1>

        <a
            href="/members/create"
            class="btn btn-primary"
        >
            Mitglied anlegen
        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-body p-0">

            <table class="table table-hover mb-0 align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>
                            Mitgliedsnummer
                        </th>

                        <th>
                            Name
                        </th>

                        <th>
                            Benutzername
                        </th>

                        <th>
                            Rolle
                        </th>

                        <th>
                            Ort
                        </th>

                        <th width="180">
                            Aktionen
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($members as $member): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($member['member_number'] ?? '') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($member['lastname']) ?>,
                                <?= htmlspecialchars($member['firstname']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($member['username']) ?>
                            </td>

                            <td>

                                <?php if ($member['role'] === 'admin'): ?>

                                    <span class="badge bg-danger">
                                        Administrator
                                    </span>

                                <?php elseif ($member['role'] === 'vorstand'): ?>

                                    <span class="badge bg-warning text-dark">
                                        Vorstand
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-secondary">
                                        Mitglied
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?= htmlspecialchars($member['city'] ?? '') ?>
                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a
                                        href="/members/edit?id=<?= $member['id'] ?>"
                                        class="btn btn-sm btn-primary"
                                    >
                                        Bearbeiten
                                    </a>

                                    <?php if (
                                        ($_SESSION['user']['role'] ?? '') === 'admin'
                                    ): ?>

                                        <a
                                            href="/members/delete?id=<?= $member['id'] ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Mitglied wirklich löschen?')"
                                        >
                                            Löschen
                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once APP_ROOT . '/app/Views/layouts/footer.php'; ?>