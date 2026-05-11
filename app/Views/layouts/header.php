<?php

$homeLink = '/login';

if (isset($_SESSION['user'])) {

    switch (strtolower($_SESSION['user']['role'])) {

        case 'admin':
        case 'administrator':
            $homeLink = '/dashboard';
            break;

        case 'mitglied':
        case 'member':
            $homeLink = '/profile';
            break;

        default:
            $homeLink = '/profile';
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>KiP Mitgliederverwaltung</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
<header class="navbar navbar-dark px-4 py-3">

    <div class="container">

        <a href="<?= $homeLink ?>" class="navbar-brand fw-bold">
            KiP-Verwaltung
        </a>

        <?php if (isset($_SESSION['user'])): ?>

            <div class="d-flex align-items-center gap-3 text-white">

                <span>
                    <?= htmlspecialchars($_SESSION['user']['username']) ?>
                </span>

                <a href="/logout" class="btn btn-outline-light btn-sm">
                    Logout
                </a>

            </div>

        <?php endif; ?>

    </div>

</nav>