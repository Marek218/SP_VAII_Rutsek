<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">
                    <h1 class="h5 card-title text-center">Vytvoriť účet</h1>
                    <div class="text-center text-danger mb-3"><?= e($message ?? null) ?></div>
                    <form method="post" action="<?= $link->url('auth.register') ?>">
                        <div class="mb-3">
                            <label for="username" class="form-label">Používateľské meno</label>
                            <input name="username" type="text" id="username" class="form-control"
                                   minlength="3" maxlength="32" pattern="[A-Za-z0-9_-]{3,32}"
                                   autocomplete="username" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input name="email" type="email" id="email" class="form-control"
                                   maxlength="255" autocomplete="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Heslo</label>
                            <input name="password" type="password" id="password" class="form-control"
                                   minlength="8" maxlength="72" autocomplete="new-password" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Zopakovať heslo</label>
                            <input name="password_confirmation" type="password" id="password_confirmation"
                                   class="form-control" minlength="8" maxlength="72"
                                   autocomplete="new-password" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary" type="submit" name="submit">Vytvoriť účet</button>
                        </div>
                    </form>
                    <p class="text-center mt-3">
                        Už máš účet?
                        <a href="<?= $link->url('auth.login') ?>">Prihlás sa</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
