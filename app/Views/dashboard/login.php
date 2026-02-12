<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>

    <main class="main-content  mt-0">
        <div class="page-header align-items-start min-vh-100">
            <span class="mask bg-gradient-dark opacity-6"></span>
            <div class="container my-auto">
                <div class="row">
                    <div class="col-lg-4 col-md-8 col-12 mx-auto">
                        <div class="card z-index-0 fadeIn3 fadeInBottom">
                            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                                    <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Anmeldung</h4>
                                </div>
                            </div>
                            <div class="card-body">

                                <form role="form" class="text-start" action="<?= route_to('login') ?>" method="post">
                                    <?= csrf_field() ?>

                                    <div class="input-group input-group-outline my-3">
                                        <label class="form-label">E-Mail</label>
                                        <input type="email" name="login" class="form-control <?php if(session('errors.login')) : ?>is-invalid<?php endif ?>" onfocus="focused(this)" onfocusout="defocused(this)">
                                        <div class="invalid-feedback">
                                            <?= session('errors.login') ?>
                                        </div>
                                    </div>

                                    <div class="input-group input-group-outline mb-3">
                                        <label class="form-label">Passwort</label>
                                        <input type="password" name="password" class="form-control <?php if(session('errors.password')) : ?>is-invalid<?php endif ?>" onfocus="focused(this)" onfocusout="defocused(this)">
                                        <div class="invalid-feedback">
                                            <?= session('errors.password') ?>
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <input type="submit" name="todo" value="Login" class="btn btn-info w-100">
                                    </div>
                                </form>
                                <hr />
                                <p><a href="<?= route_to('forgot') ?>"><?=lang('Auth.forgotYourPassword')?></a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="footer position-absolute bottom-2 py-2 w-100">
                <div class="container">
                    <div class="row align-items-center justify-content-lg-between">
                        <div class="col-12 col-md-6 my-auto">
                            <div class="copyright text-center text-sm text-white text-lg-start">
                                © <script>
                                    document.write(new Date().getFullYear())
                                </script>
                                by
                                <a href="https://netmechanics.de" class="font-weight-bold text-white" target="_blank">Netmechanics</a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </main>

<?= $this->endSection() ?>