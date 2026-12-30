<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>PT. Dion Farma Abadi</title>
    <style>
        @page {
            size: 95mm 80mm landscape;
            margin: 0;
        }

        html,
        body {
            width: 95mm;
            margin: 0;
            padding: 0;
            font-family: sans-serif;
        }

        /* Hilangkan flex pada body agar elemen menumpuk ke bawah */
        body {
            display: block;
        }

        .wrapper {
            width: 95mm;
            height: 80mm;
            box-sizing: border-box;
            text-align: center;
            padding-top: 5mm;
            /* Sesuaikan padding sebagai pengganti margin % */

            /* Memaksa setiap .wrapper mulai di halaman baru saat print */
            page-break-after: always;

            /* Memastikan konten di dalam wrapper terpusat secara vertikal jika perlu */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        h2 {
            font-size: 24pt;
            margin: 0 0 2mm 0;
        }

        .qrcode img {
            width: 40mm;
            height: 40mm;
            display: block;
        }

        .info p {
            margin: 1mm 0;
            font-size: 14pt;
        }

        .user {
            width: 100%;
            text-align: right;
            padding-right: 5mm;
            font-size: 10pt;
            margin-top: 2mm;
        }
    </style>

</head>

<body>

    <?php foreach ($data as $item) : ?>
        <div class="wrapper">
            <h2>00<?= $item['masterbox'] ?></h2>

            <div class="qrcode">
                <img src="<?= $item['qrcode'] ?>" alt="QR Code">
            </div>

            <div class="info">
                <p><strong><?= $item['batch'] ?></strong></p>
                <p><small><i>DFA, <?= date('d-m-Y H:i:s') ?></i></small></p>
            </div>

            <p class="user"><?= $item['initial']; ?></p>
        </div>
    <?php endforeach; ?>

    <script>
        window.onload = () => {
            window.print();
            setTimeout(() => {
                window.close();
            }, 300);
        };
    </script>

</body>

</html>