<?php require_once APP_ROOT . '/app/Views/layouts/header.php'; ?>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow border-0 mt-5">

                <div class="card-body p-4">

                    <h2 class="mb-4 text-center">
                        Anmeldung
                    </h2>

                    <?php if (!empty($_SESSION['error'])): ?>

                        <div class="alert alert-danger">
                            <?= $_SESSION['error']; ?>
                        </div>

                        <?php unset($_SESSION['error']); ?>

                    <?php endif; ?>

                    <form method="post" action="/login">

                        <div class="mb-3">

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

                        <div class="mb-4">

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

                        <button
                            type="submit"
                            class="btn btn-dark w-100"
                        >
                            Login
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once APP_ROOT . '/app/Views/layouts/footer.php'; ?>