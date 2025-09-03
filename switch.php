<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Sederhana</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #0f172a, #1e293b); /* biru dongker gelap */
        color: #f8fafc;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background: #1e293b;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        width: 320px;
        text-align: center;
    }
    h2 {
        margin-bottom: 20px;
        color: #38bdf8; /* biru cerah */
    }
    input[type="text"] {
        width: 90%;
        padding: 12px;
        margin: 10px 0;
        border: none;
        border-radius: 10px;
        outline: none;
        font-size: 16px;
        background: #334155;
        color: #f8fafc;
        text-align: center;
    }
    label {
        margin: 0 8px;
        font-size: 18px;
        color: #e2e8f0;
        cursor: pointer;
    }
    input[type="radio"] {
        margin: 0 5px;
        transform: scale(1.2);
        accent-color: #38bdf8; /* warna radio biru */
    }
    input[type="submit"] {
        margin-top: 20px;
        padding: 12px 25px;
        background: #0ea5e9; /* biru neon */
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        color: white;
        transition: 0.3s;
    }
    input[type="submit"]:hover {
        background: #38bdf8;
        transform: scale(1.05);
    }
    .result {
        margin-top: 20px;
        font-size: 20px;
        font-weight: bold;
        color: #fbbf24; /* kuning keemasan */
    }
</style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator</h2>
        <form method="GET">
            <input type="text" required name="angka1" placeholder="Angka pertama"><br>
            <input type="text" required name="angka2" placeholder="Angka kedua"><br>
            <label>+</label>
            <input type="radio" value="+" name="op">
            <label>-</label>
            <input type="radio" value="-" name="op">
            <label>*</label>
            <input type="radio" value="*" name="op">
            <label>/</label>
            <input type="radio" value="/" name="op"><br>
            <input type="submit" value="Hitung">
        </form>
        <div class="result">
        <?php
            if(isset($_GET['angka1'])){
                $op = $_GET['op'];
                $angka1 = $_GET['angka1'];
                $angka2 = $_GET['angka2'];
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
                        if($angka2 != 0){
                            echo "Hasil: " . ($angka1 / $angka2);
                        } else {
                            echo "Tidak bisa dibagi dengan 0!";
                        }
                        break;
                }
            }
        ?>
        </div>
    </div>
</body>
</html>
