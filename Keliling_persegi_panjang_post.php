<?php
function kelilingPersegiPanjang($p, $l) {
    return 2 * ($p + $l);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Keliling Persegi Panjang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f6d365, #fda085);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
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
            background: #e91e63;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            margin-top: 10px;
            font-size: 14px;
        }
        button:hover {
            background: #c2185b;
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
        <h2>Hitung Keliling Persegi Panjang</h2>
        <form method="POST">
            <input type="number" name="p" placeholder="Panjang (p)" required><br>
            <input type="number" name="l" placeholder="Lebar (l)" required><br>
            <button type="submit">Hitung</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $p = $_POST['p'];
            $l = $_POST['l'];
            $keliling = kelilingPersegiPanjang($p, $l);
            echo "<div class='result'>Keliling Persegi Panjang = " . number_format($keliling, 2) . "</div>";
        }
        ?>
    </div>
</body>
</html>
