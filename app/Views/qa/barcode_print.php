<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>PT. Dion Farma Abadi</title>
    <style>
        @page {
            size: 95mm 80mm landscape;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            width: 95mm;
            height: 80mm;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: sans-serif;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        h2 {
            font-size: larger;
        }

        .wrapper {
            width: 80mm;
            max-height: 70mm;
            text-align: center;
            margin-top: 30%;
            margin-right: 25%;
        }

        .qrcode {
            margin-bottom: 2mm;
        }

        .qrcode img {
            width: 45mm;
            height: 45mm;
        }

        .info p {
            margin: 0.5mm 0;
            font-size: larger;
        }

        .user {
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <h2>00<?= $masterBox ?></h2>
        <div class="qrcode">
            <img src="<?= $qrBase64 ?>" alt="QR Code">
        </div>
        <div class="info">
            <p><strong><?= $batchNumber ?></strong></p>
            <p><small><i>DFA, <?= date('d-m-Y H:i:s') ?></i></small></p>
        </div>
        <p class="user"><?= $initial; ?></p>
    </div>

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