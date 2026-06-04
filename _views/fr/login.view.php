<?= path::path_include('header-no-auth'); ?>

    <body>

        <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

            <form action="connexion_super_user" method="post" class='connexion_super_user'>
                <div class="login-wrapper wd-300 wd-xs-400 pd-25 pd-xs-40 bg-white rounded shadow-base">
                    <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal"><img style="width: 150px;" src="<?= LOGO ?>" alt=""></span> <span class="tx-normal"></span></div>
                    <br>
                    <div class="section-alert">
                    </div>
                    <div class="form-group">
                    <input type="text" class="form-control" placeholder="Login" name="login" required>
                    </div><!-- form-group -->
                    <div class="form-group">
                        <div class="input-group">
                            <input type="password" class="form-control" placeholder="Mot de passe" name="password" id="login_password" required>
                            <div class="input-group-append">
                                <button class="btn" type="button" id="toggle_password" style="height: 38px; padding: 0 12px; background: #e9ecef; border: 1px solid #ced4da; border-left: 0; display: flex; align-items: center; justify-content: center;">
                                    <svg id="toggle_password_icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6c757d" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div><!-- form-group -->
                    <button type="submit" class="btn btn-info btn-block" id="connexion_super_user" >Connexion</button>

                    <div class="mg-t-60 tx-center">Veuillez contacter le support technique en cas de problème</div>
                </div><!-- login-wrapper -->
                <?= TokenGenerate('_super_login') ?>
            </form>
        </div><!-- d-flex -->

        <script>
            document.getElementById('toggle_password').addEventListener('click', function () {
                var passwordInput = document.getElementById('login_password');
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    this.innerHTML = '<svg id="toggle_password_icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6c757d" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19C5 19 1 12 1 12a20.29 20.29 0 0 1 5.06-5.94"></path><path d="M9.9 4.24A10.66 10.66 0 0 1 12 5c7 0 11 7 11 7a20.25 20.25 0 0 1-3.23 4.31"></path><path d="M14.12 14.12A3 3 0 0 1 9.88 9.88"></path><path d="M1 1l22 22"></path></svg>';
                } else {
                    passwordInput.type = 'password';
                    this.innerHTML = '<svg id="toggle_password_icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6c757d" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
                }
            });
        </script>
    </body>
<?= path::path_include('footer-no-auth'); ?>