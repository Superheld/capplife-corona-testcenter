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
                                    <h4 class="text-white font-weight-bolder text-center mt-2 mb-0"><?=lang('Auth.resetYourPassword')?></h4>
                                </div>
                            </div>
                            <div class="card-body">

                                <p><?=lang('Auth.enterCodeEmailPassword')?></p>

                                <form action="<?= route_to('reset-password') ?>" method="post">
                                    <?= csrf_field() ?>

                                    <div class="input-group input-group-outline">
                                        <label class="form-label"  for="token"><?=lang('Auth.token')?></label>
                                        <input type="text" class="form-control <?php if(session('errors.token')) : ?>is-invalid<?php endif ?>"
                                               name="token" value="<?= old('token', $token ?? '') ?>">
                                        <div class="invalid-feedback">
                                            <?= session('errors.token') ?>
                                        </div>
                                    </div>

                                    <br>

                                    <div class="input-group input-group-outline">
                                        <label class="form-label"  for="email"><?=lang('Auth.email')?></label>
                                        <input type="email" class="form-control <?php if(session('errors.email')) : ?>is-invalid<?php endif ?>"
                                               name="email" aria-describedby="emailHelp" value="<?= old('email') ?>">
                                        <div class="invalid-feedback">
                                            <?= session('errors.email') ?>
                                        </div>
                                    </div>

                                    <br>

                                    <div class="input-group input-group-outline">
                                        <label class="form-label" for="password"><?=lang('Auth.newPassword')?></label>
                                        <input type="password" class="form-control <?php if(session('errors.password')) : ?>is-invalid<?php endif ?>"
                                               name="password">
                                        <div class="invalid-feedback">
                                            <?= session('errors.password') ?>
                                        </div>
                                    </div>

                                    <br>


                                    <div class="input-group input-group-outline">
                                        <label class="form-label" for="pass_confirm"><?=lang('Auth.newPasswordRepeat')?></label>
                                        <input type="password" class="form-control <?php if(session('errors.pass_confirm')) : ?>is-invalid<?php endif ?>"
                                               name="pass_confirm">
                                        <div class="invalid-feedback">
                                            <?= session('errors.pass_confirm') ?>
                                        </div>
                                    </div>

                                    <br>

                                    <button type="submit" class="btn btn-info w-100 btn-block"><?=lang('Auth.resetPassword')?></button>
                                </form>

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