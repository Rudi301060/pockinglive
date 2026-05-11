<div class="container mt-5">

    <div class="card shadow-sm">

        <div class="card-body">

            <h2 class="mb-4">
                Mitgliedsdaten ergänzen
            </h2>

            <form method="post" action="/profile/store">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Vorname</label>
                        <input type="text"
                               name="firstname"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nachname</label>
                        <input type="text"
                               name="lastname"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Straße</label>
                        <input type="text"
                               name="street"
                               class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">PLZ</label>
                        <input type="text"
                               name="zip"
                               class="form-control">
                    </div>

                    <div class="col-md-9">
                        <label class="form-label">Ort</label>
                        <input type="text"
                               name="city"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">E-Mail</label>
                        <input type="email"
                               name="email"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Telefon</label>
                        <input type="text"
                               name="phone"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Geburtsdatum</label>
                        <input type="date"
                               name="birthdate"
                               class="form-control">
                    </div>

                </div>

                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-success">
                        Speichern
                    </button>

                    <a href="/logout"
                       class="btn btn-secondary">
                        Abbrechen
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>