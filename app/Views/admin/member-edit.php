<?php

if (empty($_SESSION['user'])) {

    header('Location: /login');
    exit;
}

if (($_SESSION['user']['role'] ?? '') !== 'admin') {

    die('403 Zugriff verweigert');
}

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-xl-10">

            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white">

                    <h1 class="h4 mb-0">
                        Mitglied bearbeiten
                    </h1>

                </div>

                <div class="card-body">

                    <form method="post" action="/members/update">

                        <input
                            type="hidden"
                            name="member_id"
                            value="<?= $member['id'] ?>"
                        >

                        <input
                            type="hidden"
                            name="user_id"
                            value="<?= $member['user_id'] ?>"
                        >

                        <h5 class="mb-3">
                            Benutzerkonto
                        </h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Benutzername
                                </label>

                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['username']) ?>"
                                >

                            </div>

                          <div class="col-md-6 mb-3">

    <label class="form-label">
        Rolle
    </label>

    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>

        <select
            name="role"
            class="form-select"
        >

            <option
                value="mitglied"
                <?= $member['role'] === 'mitglied'
                    ? 'selected'
                    : '' ?>
            >
                Mitglied
            </option>

            <option
                value="vorstand"
                <?= $member['role'] === 'vorstand'
                    ? 'selected'
                    : '' ?>
            >
                Vorstand
            </option>

            <option
                value="admin"
                <?= $member['role'] === 'admin'
                    ? 'selected'
                    : '' ?>
            >
                Administrator
            </option>

        </select>

    <?php else: ?>

        <input
            type="hidden"
            name="role"
            value="<?= $member['role'] ?>"
        >

        <input
            type="text"
            class="form-control"
            value="<?= ucfirst($member['role']) ?>"
            disabled
        >

    <?php endif; ?>

</div>

                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">
                            Persönliche Daten
                        </h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Vorname
                                </label>

                                <input
                                    type="text"
                                    name="firstname"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['firstname']) ?>"
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Nachname
                                </label>

                                <input
                                    type="text"
                                    name="lastname"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['lastname']) ?>"
                                >

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-8 mb-3">

                                <label class="form-label">
                                    Straße
                                </label>

                                <input
                                    type="text"
                                    name="street"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['street']) ?>"
                                >

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Hausnummer
                                </label>

                                <input
                                    type="text"
                                    name="street_number"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['street_number'] ?? '') ?>"
                                >

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    PLZ
                                </label>

                                <input
                                    type="text"
                                    name="zip"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['zip']) ?>"
                                >

                            </div>

                            <div class="col-md-8 mb-3">

                                <label class="form-label">
                                    Ort
                                </label>

                                <input
                                    type="text"
                                    name="city"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['city']) ?>"
                                >

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    E-Mail
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['email']) ?>"
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Telefon
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['phone']) ?>"
                                >

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Geburtsdatum
                                </label>

                                <input
                                    type="date"
                                    name="birthdate"
                                    class="form-control"
                                    value="<?= $member['birthdate'] ?>"
                                >

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Eintritt
                                </label>

                                <input
                                    type="date"
                                    name="joined_at"
                                    class="form-control"
                                    value="<?= $member['joined_at'] ?? '' ?>"
                                >

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Mitgliedsnummer
                                </label>

                                <input
                                    type="text"
                                    name="member_number"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['member_number'] ?? '') ?>"
                                >

                            </div>

                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">
                            Bankverbindung / SEPA
                        </h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Kontoinhaber
                                </label>

                                <input
                                    type="text"
                                    name="account_holder"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['account_holder'] ?? '') ?>"
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    IBAN
                                </label>

                                <input
                                    type="text"
                                    name="iban"
                                    class="form-control"
                                    value="<?= htmlspecialchars($member['iban'] ?? '') ?>"
                                >

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                BIC
                            </label>

                            <input
                                type="text"
                                name="bic"
                                class="form-control"
                                value="<?= htmlspecialchars($member['bic'] ?? '') ?>"
                            >

                        </div>

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Speichern
                            </button>

                            <a
                                href="/members"
                                class="btn btn-secondary"
                            >
                                Abbrechen
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>