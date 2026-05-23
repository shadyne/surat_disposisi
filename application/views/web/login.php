<div class="login-outer">
    <div class="login-card">

        <!-- LEFT PANEL -->
        <div class="lp-left">
            <div class="lp-logo-box">
                <img src="foto/default.png" alt="Kemenkes Poltekkes Tasikmalaya">
            </div>

            <div class="lp-brand">
                <div class="lp-brand-name">SINOPAL</div>
                <div class="lp-brand-desc">Sistem Nomor Persuratan<br>dan Link<br><br>D3 RMIK Cirebon<br>Poltekkes Kemenkes Tasikmalaya</div>
            </div>

            <div class="lp-footer">&copy; <?= date('Y') ?> SINOPAL</div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="lp-right">
            <div class="lp-title">Masuk ke akun</div>
            <div class="lp-sub">Silakan isi username dan password Anda</div>

            <?php
            $msg = $this->session->flashdata('msg');
            if ($msg) {
                echo $msg;
                $this->session->unset_userdata('msg');
            }
            ?>

            <form action="<?= base_url('web/login') ?>" method="post">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Masukkan username" required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="pwdInput" class="form-control"
                               placeholder="Masukkan password" required>
                        <span class="input-group-text toggle-pwd" id="togglePwd">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>
                <button type="submit" name="btnlogin" value="1" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>
        </div>

    </div>
</div>

<script>
document.getElementById('togglePwd').addEventListener('click', function () {
    var inp = document.getElementById('pwdInput');
    var ico = document.getElementById('eyeIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        ico.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        inp.type = 'password';
        ico.classList.replace('bi-eye-slash', 'bi-eye');
    }
});

var flashAlert = document.querySelector('.alert');
if (flashAlert) {
    setTimeout(function () {
        flashAlert.style.transition = 'opacity .3s';
        flashAlert.style.opacity = '0';
        setTimeout(function () { flashAlert.remove(); }, 300);
    }, 5000);
}
</script>
