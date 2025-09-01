<?php
function volumeKerucut($r, $t) {
    return (1/3) * pi() * pow($r, 2) * $t;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Volume Kerucut</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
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
            width: 380px;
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
        <h2>Hitung Volume Kerucut</h2>
        <form method="GET">
            <input type="number" name="r" placeholder="Jari-jari (r)" required><br>
            <input type="number" name="t" placeholder="Tinggi (t)" required><br>
            <button type="submit">Hitung</button>
        </form>

        <?php
        if (isset($_GET['r']) && isset($_GET['t'])) {
            $r = $_GET['r'];
            $t = $_GET['t'];
            $volume = volumeKerucut($r, $t);
            echo "<div class='result'>Volume Kerucut = " . number_format($volume, 2) . "</div>";
        }
        ?>
    </div>
</body>
</html>
