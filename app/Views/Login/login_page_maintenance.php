<?= $this->extend('\Login\layouts\layout') ?>

<?= $this->section('content') ?>

<style>
    /* ==============================
       BACKGROUND ANIMATION
    ============================== */
    .background-animation {
        position: fixed;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: -1;
        background: linear-gradient(135deg, #0f172a, #1e293b, #0f172a);
    }

    .circle {
        position: absolute;
        border-radius: 50%;
        background: rgba(59, 130, 246, 0.12);
        animation: float 15s infinite ease-in-out;
    }

    @keyframes float {
        0% {
            transform: translateY(0) translateX(0);
        }

        50% {
            transform: translateY(-80px) translateX(50px);
        }

        100% {
            transform: translateY(0) translateX(0);
        }
    }

    /* ==============================
       LOGIN CARD
    ============================== */
    .login-card {
        width: 20rem;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
    }

    .login-header {
        background: linear-gradient(135deg, #111827, #1e3a8a);
        color: white;
        text-align: center;
        padding: 20px;
        font-size: 22px;
        font-weight: 600;
    }

    .login-body {
        background: rgba(255, 255, 255, 0.96);
        padding: 25px;
    }

    /* ==============================
       MAINTENANCE MODAL
    ============================== */
    .maintenance-modal .modal-content {
        border: none;
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 25px 80px rgba(0, 0, 0, 0.45);
    }

    .maintenance-header {
        position: relative;
        background: linear-gradient(135deg,
                #0f172a,
                #1d4ed8,
                #2563eb);
        color: white;
        text-align: center;
        padding: 35px 20px 30px;
    }

    .maintenance-icon {
        width: 85px;
        height: 85px;
        margin: 0 auto 15px;
        background: rgba(255, 255, 255, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 42px;
        animation: wrench 2s infinite ease-in-out;
    }

    @keyframes wrench {
        0% {
            transform: rotate(0deg);
        }

        25% {
            transform: rotate(-15deg);
        }

        50% {
            transform: rotate(15deg);
        }

        75% {
            transform: rotate(-10deg);
        }

        100% {
            transform: rotate(0deg);
        }
    }

    .maintenance-title {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .maintenance-subtitle {
        opacity: 0.85;
        font-size: 14px;
    }

    .maintenance-body {
        text-align: center;
        padding: 30px 25px;
        background: white;
    }

    .maintenance-message {
        font-size: 16px;
        color: #374151;
        line-height: 1.7;
    }

    .maintenance-time {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 15px;
        padding: 10px 18px;
        border-radius: 50px;
        background: #eff6ff;
        color: #1d4ed8;
        font-weight: 600;
        font-size: 14px;
    }

    .btn-maintenance {
        margin-top: 25px;
        width: 100%;
        border: none;
        border-radius: 12px;
        padding: 12px;
        font-weight: 600;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        transition: all 0.3s ease;
    }

    .btn-maintenance:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.35);
        color: white;
    }

    .maintenance-footer {
        text-align: center;
        font-size: 12px;
        color: #9ca3af;
        margin-top: 15px;
    }
</style>


<!-- ==============================
     BACKGROUND
============================== -->

<div class="background-animation">

    <?php for ($i = 0; $i < 30; $i++) : ?>

        <div
            class="circle"
            style="
                width: <?= rand(20, 100); ?>px;
                height: <?= rand(20, 100); ?>px;
                top: <?= rand(-100, 100); ?>%;
                left: <?= rand(-100, 100); ?>%;
                animation-delay: <?= rand(0, 10); ?>s;">
        </div>

    <?php endfor; ?>

</div>


<!-- ==============================
     LOGIN
============================== -->

<div class="container-fluid d-flex justify-content-center align-items-center full-height">

    <div class="card login-card">

        <div class="login-header">
            Log In
        </div>

        <div class="login-body">

            <form action="/login" method="post" id="loginForm">

                <?= csrf_field() ?>

                <div class="mb-3">

                    <label for="inisial" class="form-label text-dark">
                        Inisial
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="inisial"
                        name="inisial"
                        maxlength="3"
                        required>

                </div>


                <div class="mb-3">

                    <label for="pass" class="form-label text-dark">
                        Password
                    </label>

                    <input
                        type="password"
                        class="form-control"
                        id="pass"
                        name="pass"
                        required>

                </div>


                <?php if (session()->getFlashdata('msg')) : ?>

                    <div class="alert alert-info" role="alert">

                        <?= session()->getFlashdata('msg') ?>

                    </div>

                <?php endif; ?>


                <!-- SUBMIT -->
                <button
                    type="submit"
                    class="btn btn-primary w-100"
                    id="submitLogin">
                    Submit
                </button>

            </form>

        </div>


        <!-- LUPA PASSWORD -->

        <a
            class="nav-link text-center pb-3"
            data-bs-toggle="dropdown"
            role="button">
            Lupa password ?
        </a>

        <ul class="dropdown-menu">

            <li class="p-2 bg-info text-dark bg-opacity-25">
                Hubungi tim IT, ext. 229.
            </li>

        </ul>


        <?php

        $ip_address = $_SERVER['REMOTE_ADDR'];

        $allowed_ips = [
            '192.168.200.253',
            '192.168.200.27'
        ];

        if (in_array($ip_address, $allowed_ips)) :

        ?>

            <a
                href="/daftar-izin"
                class="btn btn-warning m-3">
                Karyawan Izin
            </a>

        <?php endif; ?>

    </div>

</div>


<!-- ==============================
     MAINTENANCE MODAL
============================== -->

<div
    class="modal fade maintenance-modal"
    id="maintenanceModal"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">


            <!-- HEADER -->

            <div class="maintenance-header">

                <div class="maintenance-icon">
                    🛠️
                </div>

                <div class="maintenance-title">
                    Sedang Maintenance
                </div>

                <div class="maintenance-subtitle">
                    Mohon maaf atas ketidaknyamanannya
                </div>

            </div>


            <!-- BODY -->

            <div class="maintenance-body">

                <div class="maintenance-message">

                    Saat ini sistem sedang dalam proses
                    <strong>pemeliharaan dan peningkatan sistem</strong>.

                    <br>

                    Silakan coba kembali setelah beberapa saat.

                </div>


                <div class="maintenance-time">

                    ⏱️
                    Diperkirakan berlangsung sekitar 1–2 jam

                </div>


                <button
                    type="button"
                    class="btn btn-maintenance"
                    data-bs-dismiss="modal">
                    🔄 Coba Lagi Nanti
                </button>


                <div class="maintenance-footer">

                    Terima kasih atas pengertian dan kesabarannya 🙏

                </div>

            </div>

        </div>

    </div>

</div>


<!-- ==============================
     JAVASCRIPT
============================== -->

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const loginForm = document.getElementById('loginForm');

        const maintenanceModalElement =
            document.getElementById('maintenanceModal');

        const maintenanceModal =
            new bootstrap.Modal(maintenanceModalElement);


        loginForm.addEventListener('submit', function(event) {

            // Mencegah form login dikirim
            event.preventDefault();

            // Tampilkan popup maintenance
            maintenanceModal.show();

        });

    });
</script>


<?= $this->endSection() ?>