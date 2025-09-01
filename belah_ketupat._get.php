-<?php
function luasBelahKetupat($d1, $d2) {
    return 0.5 * $d1 * $d2;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Luas Belah Ketupat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 350px;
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
        }
        button {
            padding: 10px 20px;
            background: #4CAF50;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #45a049;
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
        <h2>Hitung Luas Belah Ketupat</h2>
        <form method="GET">
            <input type="number" name="d1" placeholder="Diagonal 1" required><br>
            <input type="number" name="d2" placeholder="Diagonal 2" required><br>
            <button type="submit">Hitung</button>
        </form>

        <?php
        if (isset($_GET['d1']) && isset($_GET['d2'])) {
            $d1 = $_GET['d1'];
            $d2 = $_GET['d2'];
            $luas = luasBelahKetupat($d1, $d2);
            echo "<div class='result'>Luas = " . $luas . "</div>";
        }
        ?>
    </div>
</body>
</html>
