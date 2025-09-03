<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Sederhana</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #0f172a; /* dongker pekat */
        color: #e2e8f0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .kalkulator {
        background: #1e293b;
        padding: 35px;
        border-radius: 20px;
        border: 1px solid #334155;
        box-shadow: 0 0 15px rgba(56, 189, 248, 0.15); /* glow biru lembut */
        text-align: center;
        width: 320px;
    }
    h2 {
        margin-bottom: 20px;
        color: #60a5fa; /* biru lembut */
        letter-spacing: 1px;
    }
    input[type="text"] {
        width: 85%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #475569;
        border-radius: 8px;
        background: #0f172a;
        color: #f1f5f9;
        font-size: 16px;
        text-align: center;
        transition: 0.3s;
    }
    input[type="text"]:focus {
        border-color: #38bdf8;
        outline: none;
        box-shadow: 0 0 8px rgba(56, 189, 248, 0.4);
    }
    label {
        margin: 0 6px;
        font-size: 18px;
        color: #cbd5e1;
        cursor: pointer;
    }
    input[type="radio"] {
        margin: 0 5px;
        transform: scale(1.15);
        accent-color: #3b82f6; /* radio button biru */
    }
    input[type="submit"] {
        margin-top: 20px;
        padding: 12px 40px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border: none;
        border-radius: 50px; /* pill button */
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        color: white;
        transition: 0.3s;
    }
    input[type="submit"]:hover {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
        transform: translateY(-2px);
    }
    .hasil {
        margin-top: 25px;
        font-size: 22px;
        font-weight: bold;
        color: #facc15; /* emas */
    }
</style>
</head>
<body>
    <div class="kalkulator">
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
        <div class="hasil">
        <?php
            if(isset($_GET['angka1'])){
                $op = $_GET['op'];
                $a = $_GET['angka1'];
                $b = $_GET['angka2'];
                if ($op == "+"){
                    echo "Hasil: " . ($a + $b);   
                } 
                if ($op == "-"){
                    echo "Hasil: " . ($a - $b);   
                } 
                if ($op == "*"){
                    echo "Hasil: " . ($a * $b);   
                } 
                if ($op == "/"){
                    if ($b != 0){
                        echo "Hasil: " . ($a / $b);   
                    } else {
                        echo "Tidak bisa dibagi 0!";
                    }
                }
            }
        ?>
        </div>
    </div>
</body>
</html>
