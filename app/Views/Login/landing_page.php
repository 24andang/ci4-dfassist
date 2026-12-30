<?= $this->extend('\Login\layouts\layout') ?>

<?= $this->section('content') ?>

<div class="background-animation">
    <?php for ($i = 0; $i < 30; $i++) : ?>
        <div class="circle" style="width: <?= rand(20, 100); ?>px; height: <?= rand(20, 100); ?>px; top: <?= rand(-100, 100); ?>%; left: <?= rand(-100, 100); ?>%; animation-delay: <?= rand(0, 10); ?>s;"></div>
    <?php endfor; ?>
</div>

<?= $this->include('\Login\layouts\navbar') ?>

<div class="d-flex justify-content-center align-items-center" style="margin-top:20%">

    <img src="assets/dfassist1.png" alt="Welcome Image" class="welcome-image">

    <div class="text-white ms-5">
        <small>
            <strong>Info Update :</strong><br>
            - Untuk pembuatan Overtime, jika jam 12 Malam (00:00) dapat dibuat menjadi (23:59)
        </small>
    </div>

</div>

<style>
    .biodata-header {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 14px 30px;
        border-radius: 16px;
        font-size: 1.5rem;
        font-weight: 700;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 1px;
        background: linear-gradient(270deg, #0d6efd, #6610f2, #20c997, #0dcaf0);
        background-size: 600% 600%;
        animation: gradientGlow 4s ease infinite, float 3s ease-in-out infinite;
        box-shadow: 0 0 15px rgba(13, 110, 253, 0.6);
    }

    .biodata-icon {
        font-size: 1.9rem;
        animation: bounce 1.8s infinite;
    }

    /* Animasi warna kelap-kelip */
    @keyframes gradientGlow {
        0% {
            background-position: 0% 50%;
            box-shadow: 0 0 15px rgba(13, 110, 253, 0.6);
        }

        50% {
            background-position: 100% 50%;
            box-shadow: 0 0 25px rgba(32, 201, 151, 0.9);
        }

        100% {
            background-position: 0% 50%;
            box-shadow: 0 0 15px rgba(13, 110, 253, 0.6);
        }
    }

    /* Efek melayang */
    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-6px);
        }
    }

    /* Icon loncat */
    @keyframes bounce {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.25);
        }
    }
</style>



<?= $this->endSection() ?>