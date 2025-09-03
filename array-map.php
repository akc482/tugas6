<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Array Map</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #e0f7fa;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .calculator {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        text-align: center;
        width: 300px;
    }
    .calculator h2 {
        margin-bottom: 15px;
    }
    input[type="text"] {
        width: 90%;
        padding: 8px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
    }
    .operators {
        margin: 10px 0;
    }
    .operators label {
        margin: 0 8px;
        font-weight: bold;
    }
    input[type="submit"] {
        background: #0097a7;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background: #00796b;
    }
    .result {
        margin-top: 15px;
        font-size: 16px;
        font-weight: bold;
    }
</style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator Array-Map</h2>
        <form method="GET">
            <input type="text" required name="angka1" placeholder="Angka 1"><br>
            <input type="text" required name="angka2" placeholder="Angka 2"><br>
            <div class="operators">
                <label>+</label><input type="radio" value="+" name="op" required>
                <label>-</label><input type="radio" value="-" name="op">
                <label>*</label><input type="radio" value="*" name="op">
                <label>/</label><input type="radio" value="/" name="op">
            </div>
            <input type="submit" value="Hitung">
        </form>

        <div class="result">
        <?php
            if(isset($_GET['angka1']) && isset($_GET['angka2']) && isset($_GET['op'])){
                $a = $_GET['angka1'];
                $b = $_GET['angka2'];
                $op = $_GET['op'];

                // daftar operator dengan array_map
                $ops = [
                    '+' => fn($x,$y) => $x + $y,
                    '-' => fn($x,$y) => $x - $y,
                    '*' => fn($x,$y) => $x * $y,
                    '/' => fn($x,$y) => $y == 0 ? "Tidak bisa dibagi 0!" : $x / $y
                ];

                // pilih operator & jalankan
                if(array_key_exists($op, $ops)){
                    $hasil = $ops[$op]($a,$b);
                    echo "Hasil: " . $hasil;  
                } else {
                    echo "Operator tidak valid!";
                }
            }
        ?>
        </div>
    </div>
</body>
</html>
