<?php
function luasPermukaanTabung($r, $t) {
    return 2 * pi() * $r * ($r + $t);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Luas Permukaan Tabung</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            width: 360px;
            text-align: center;
        }
        h2 {
            margin-bottom: 15px;
            color: #333;
        }
        input {
            padding: 10px;
            width: 80%;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            margin-top: 10px;
            font-size: 14px;
        }
        button:hover {
            background: #0056b3;
        }
        .result {
            margin-top: 15px;
            font-weight: bold;
            color: #222;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Hitung Luas Permukaan Tabung</h2>
        <form method="POST">
            <input type="number" name="r" placeholder="Jari-jari (r)" required><br>
            <input type="number" name="t" placeholder="Tinggi (t)" required><br>
            <button type="submit">Hitung</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $r = $_POST['r'];
            $t = $_POST['t'];
            $luas = luasPermukaanTabung($r, $t);
            echo "<div class='result'>Luas Permukaan Tabung = " . number_format($luas, 2) . "</div>";
        }
        ?>
    </div>
</body>
</html>
