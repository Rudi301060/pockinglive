<div class="container py-4">

    <div class="mx-auto" style="max-width: 80%;">

        <h2 class="mb-4">Mein Profil</h2>

        <?php if (!empty($_SESSION['success'])): ?>

        <div class="alert alert-success">
            <?= $_SESSION['success']; ?>
        </div>

        <?php unset($_SESSION['success']); endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>

        <div class="alert alert-danger">
            <?= $_SESSION['error']; ?>
        </div>

        <?php unset($_SESSION['error']); endif; ?>

        <div class="card shadow-sm">

            <div class="card-body">

                <form method="post" action="/profile/update">

                    <div class="row g-3">

                        <!-- Zugangsdaten -->

                        <div class="col-12">
                            <h4>Zugangsdaten</h4>
                            <hr>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Benutzername
                            </label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                value="<?= htmlspecialchars($member['username']); ?>"
                                required>
                        </div>

                        <!-- Persönliche Daten -->

                        <div class="col-12 mt-4">
                            <h4>Persönliche Daten</h4>
                            <hr>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Vorname
                            </label>

                            <input
                                type="text"
                                name="firstname"
                                class="form-control"
                                value="<?= htmlspecialchars($member['firstname']); ?>"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Nachname
                            </label>

                            <input
                                type="text"
                                name="lastname"
                                class="form-control"
                                value="<?= htmlspecialchars($member['lastname']); ?>"
                                required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">
                                Straße
                            </label>

                            <input
                                type="text"
                                name="street"
                                class="form-control"
                                value="<?= htmlspecialchars($member['street']); ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                PLZ
                            </label>

                            <input
                                type="text"
                                name="zip"
                                class="form-control"
                                value="<?= htmlspecialchars($member['zip']); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Ort
                            </label>

                            <input
                                type="text"
                                name="city"
                                class="form-control"
                                value="<?= htmlspecialchars($member['city']); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                E-Mail
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="<?= htmlspecialchars($member['email']); ?>"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Telefon
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                value="<?= htmlspecialchars($member['phone']); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Geburtsdatum
                            </label>

                            <input
                                type="date"
                                name="birthdate"
                                class="form-control"
                                value="<?= htmlspecialchars($member['birthdate']); ?>">
                        </div>

                        <!-- Mitgliedschaft -->

                        <div class="col-12 mt-4">
                            <h4>Mitgliedschaft</h4>
                            <hr>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                Mitgliedsnummer
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($member['member_number']); ?>"
                                disabled>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                Status
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($member['status']); ?>"
                                disabled>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                Eintrittsdatum
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= date('d.m.Y', strtotime($member['entry_date'])); ?>"
                                disabled>
                        </div>

                        <!-- Speichern -->

                        <div class="col-12 mt-4 d-grid">

                            <button
                                type="submit"
                                class="btn btn-primary btn-lg">

                                Profil speichern

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>