<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Eval</title>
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
        width: 340px;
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
        <h2>Kalkulator Eval</h2>
        <form method="GET">
            <input type="text" required name="expr" placeholder="Masukkan ekspresi (contoh: 10+5*2)"><br>
            <input type="submit" value="Hitung">
        </form>
        <div class="result">
        <?php
            if(isset($_GET['expr'])){
                $expr = $_GET['expr'];
                // validasi: hanya angka, operator dasar, spasi, dan tanda kurung
                if (preg_match('~^[\d+\-*/().\s]+$~', $expr)) {
                    $result = eval('return (' . $expr . ');');
                    echo "Hasil: " . $result;
                }

                    try {
                        $hasil = eval("return $expr;");
                        echo "Hasil: " . $hasil;
                    } catch (Throwable $e) {
                        echo "Ekspresi tidak valid!";
                    }
                }
        ?>
        </div>
    </div>
</body>
</html>