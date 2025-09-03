<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Sederhana</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .calculator {
        background: #fff;
        padding: 25px 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        text-align: center;
        width: 300px;
    }
    .calculator h2 {
        margin-bottom: 20px;
        color: #333;
    }
    .calculator input[type="text"] {
        width: 90%;
        padding: 10px;
        margin: 10px 0;
        border: 2px solid #ddd;
        border-radius: 10px;
        font-size: 16px;
        transition: 0.3s;
    }
    .calculator input[type="text"]:focus {
        border-color: #667eea;
        outline: none;
    }
    .operators {
        margin: 15px 0;
    }
    .operators label {
        margin: 0 10px;
        font-size: 18px;
        cursor: pointer;
    }
    .calculator input[type="submit"] {
        background: #667eea;
        color: #fff;
        border: none;
        padding: 12px 20px;
        font-size: 16px;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
    }
    .calculator input[type="submit"]:hover {
        background: #5563c1;
    }
    .result {
        margin-top: 20px;
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }
</style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator</h2>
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
            if(isset($_GET['angka1'])){
                $angka1 = $_GET['angka1'];
                $angka2 = $_GET['angka2'];
                $op = $_GET['op'];
                switch ($op) {
                    case "+":
                        echo "Hasil: " . ($angka1 + $angka2);
                        break;
                    case "-":
                        echo "Hasil: " . ($angka1 - $angka2);
                        break;
                    case "*":
                        echo "Hasil: " . ($angka1 * $angka2);
                        break;
                    case "/":
                        if($angka2 == 0){
                            echo "Tidak bisa dibagi 0!";
                        } else {
                            echo "Hasil: " . ($angka1 / $angka2);
                        }
                        break;
                }
            }
        ?>
        </div>
    </div>
</body>
</html>
