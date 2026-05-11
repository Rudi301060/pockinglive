<div class="card shadow-sm">

    <div class="card-body">

        <h2 class="mb-4">Neues Mitglied anlegen</h2>

        <form method="post" action="/users/store">

            <div class="row g-3">

                <!-- Zugangsdaten -->

                <div class="col-12">
                    <h4>Zugangsdaten</h4>
                    <hr>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Benutzername</label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Passwort</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>
                </div>

                <!-- Persönliche Daten -->

                <div class="col-12 mt-4">
                    <h4>Persönliche Daten</h4>
                    <hr>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Vorname</label>

                    <input
                        type="text"
                        name="firstname"
                        class="form-control"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nachname</label>

                    <input
                        type="text"
                        name="lastname"
                        class="form-control"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">E-Mail</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Telefon</label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Geburtsdatum</label>

                    <input
                        type="date"
                        name="birthdate"
                        class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Eintrittsdatum</label>

                    <input
                        type="date"
                        name="entry_date"
                        class="form-control"
                        value="<?= date('Y-m-d'); ?>"
                        required>
                </div>

                <!-- Adresse -->

                <div class="col-12 mt-4">
                    <h4>Adresse</h4>
                    <hr>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Straße</label>

                    <input
                        type="text"
                        name="street"
                        class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">PLZ</label>

                    <input
                        type="text"
                        name="zip"
                        class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Ort</label>

                    <input
                        type="text"
                        name="city"
                        class="form-control">
                </div>

                <!-- Mitgliedschaft -->

                <div class="col-12 mt-4">
                    <h4>Mitgliedschaft</h4>
                    <hr>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status</label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="aktiv">Aktiv</option>
                        <option value="passiv">Passiv</option>
                        <option value="ausgetreten">Ausgetreten</option>

                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Mitgliedsbeitrag (€)</label>

                    <input
                        type="number"
                        step="0.01"
                        name="contribution"
                        class="form-control"
                        value="0.00">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Mitgliedsnummer</label>

                    <input
                        type="text"
                        name="member_number"
                        class="form-control">
                </div>

                <!-- Bankdaten -->

                <div class="col-12 mt-4">
                    <h4>Bankdaten / SEPA</h4>
                    <hr>
                </div>

                <div class="col-md-6">
                    <label class="form-label">IBAN</label>

                    <input
                        type="text"
                        name="iban"
                        class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">BIC</label>

                    <input
                        type="text"
                        name="bic"
                        class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kontoinhaber</label>

                    <input
                        type="text"
                        name="account_holder"
                        class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">SEPA-Mandat Datum</label>

                    <input
                        type="date"
                        name="sepa_mandate_date"
                        class="form-control">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Mandatsreferenz</label>

                    <input
                        type="text"
                        name="sepa_mandate_reference"
                        class="form-control">
                </div>

                <!-- Notizen -->

                <div class="col-12 mt-4">
                    <h4>Notizen</h4>
                    <hr>
                </div>

                <div class="col-12">
                    <textarea
                        name="notes"
                        rows="5"
                        class="form-control"></textarea>
                </div>

                <!-- Speichern -->

                <div class="col-12 mt-4 d-grid">
                    <button class="btn btn-primary btn-lg">
                        Mitglied speichern
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>