<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Function</title>
</head>
<body>
    <h1>Berlatih Function PHP</h1>
    <?php
        echo "<h3> Soal No 1 Greetings </h3>";
        /*
            Soal No 1
            Greetings
            Buatlah sebuah function greetings() yang menerima satu parameter berupa string.
            contoh: greetings("abduh");
            Output: "Halo Abduh, Selamat Datang di Sanbercode!"
        */
        function greetings($nama) {
            echo "Halo " . ucwords($nama) . ", Selamat Datang di Sanbercode!<br>";
        }

        greetings("Bagas");
        greetings("Wahyu");
        greetings("nazwa");

        echo "<br>";

        echo "<h3>Soal No 2 Reverse String</h3>";
        /*
            Soal No 2
            Reverse String
            Buatlah sebuah function reverseString() untuk mengubah string berikut menjadi kebalikannya
            menggunakan function dan looping (for/while/do while).
            NB: DILARANG menggunakan built-in function PHP seperti strrev(), HANYA gunakan LOOPING!
        */
        function reverseString($kata) {
            $panjang = strlen($kata);
            $tampung = "";
            for ($i = $panjang - 1; $i >= 0; $i--) {
                $tampung .= $kata[$i];
            }
            echo $tampung . "<br>";
        }

        reverseString("nazwa");
        reverseString("Sanbercode");
        reverseString("We Are Sanbers Developers");

        echo "<br>";

        echo "<h3>Soal No 3 Tentukan Nilai </h3>";
        /*
            Soal No 3
            Tentukan Nilai
            >= 85 dan <= 100 : "Sangat Baik"
            >= 70 dan < 85   : "Baik"
            >= 60 dan < 70   : "Cukup"
            selain itu       : "Kurang"
        */
        function tentukan_nilai($nilai) {
            if ($nilai >= 85 && $nilai <= 100) {
                return "Sangat Baik";
            } elseif ($nilai >= 70 && $nilai < 85) {
                return "Baik";
            } elseif ($nilai >= 60 && $nilai < 70) {
                return "Cukup";
            } else {
                return "Kurang";
            }
        }

        echo tentukan_nilai(98) . "<br>"; // Sangat Baik
        echo tentukan_nilai(76) . "<br>"; // Baik
        echo tentukan_nilai(67) . "<br>"; // Cukup
        echo tentukan_nilai(43) . "<br>"; // Kurang
    ?>
</body>
</html>