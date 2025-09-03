<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Function</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f8f9fa;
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
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        text-align: center;
        width: 280px;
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
        background: #007bff;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background: #0056b3;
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
        <h2>Kalkulator Function</h2>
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
            function hitung($a, $b, $op) {
                if($op == "+"){
                    return $a + $b;
                } elseif($op == "-"){
                    return $a - $b;
                } elseif($op == "*"){
                    return $a * $b;
                } elseif($op == "/"){
                    if($b == 0){
                        return "Tidak bisa dibagi 0!";
                    } else {
                        return $a / $b;
                    }
                } else {
                    return "Operator tidak valid!";
                }
            }

            if(isset($_GET['angka1']) && isset($_GET['angka2']) && isset($_GET['op'])){
                $a = $_GET['angka1'];
                $b = $_GET['angka2'];
                $op = $_GET['op'];
                echo "Hasil: " . hitung($a, $b, $op);
            }
        ?>
        </div>
    </div>
</body>
</html>
