<?php

if (empty($_SESSION['user'])) {

    header('Location: /login');
    exit;
}

if (($_SESSION['user']['role'] ?? '') !== 'admin') {

    die('403 Zugriff verweigert');
}

require_once APP_ROOT . '/app/Views/layouts/header.php';
?>

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-xl-10">

            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white">

                    <h1 class="h4 mb-0">
                        Mitglied anlegen
                    </h1>

                </div>

                <div class="card-body">

                    <form method="post" action="/members/store">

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
                                    required
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Passwort
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    required
                                >

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-4">

                                <label class="form-label">
                                    Rolle
                                </label>

                                <select
                                    name="role"
                                    class="form-select"
                                >

                                    <option value="mitglied">
                                        Mitglied
                                    </option>

                                    <option value="vorstand">
                                        Vorstand
                                    </option>

                                    <option value="admin">
                                        Administrator
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-6 mb-4">

                                <label class="form-label">
                                    Eintrittsdatum
                                </label>

                                <input
                                    type="date"
                                    name="entry_date"
                                    class="form-control"
                                    value="<?= date('Y-m-d') ?>"
                                    required
                                >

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
                            >

                        </div>

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Mitglied speichern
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

<?php require_once APP_ROOT . '/app/Views/layouts/footer.php'; ?>