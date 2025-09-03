<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Array</title>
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
        <h2>Kalkulator Array</h2>
        <form method="GET">
            <input type="text" required name="expr" placeholder="Contoh: 10+5-3*2"><br>
            <input type="submit" value="Hitung">
        </form>
        <div class="result">
        <?php
            if(isset($_GET['expr'])){
                $expr = $_GET['expr'];

                // Validasi input: hanya angka, operator dasar, spasi
                if (preg_match('~^[\d+\-*/\s]+$~', $expr)) {
                    // Pisahkan angka & operator
                    $tokens = preg_split('~([\+\-\*/])~', $expr, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

                    // Hilangkan spasi berlebih
                    $tokens = array_map('trim', $tokens);

                    // Mulai hitung dari kiri ke kanan (tanpa prioritas operasi)
                    $result = (float)$tokens[0];
                    for ($i = 1; $i < count($tokens); $i += 2) {
                        $op = $tokens[$i];
                        $num = (float)$tokens[$i+1];
                        if ($op == "+") $result += $num;
                        if ($op == "-") $result -= $num;
                        if ($op == "*") $result *= $num;
                        if ($op == "/") {
                            if ($num == 0) {
                                echo "Error: pembagian dengan nol!";
                                exit;
                            }
                            $result /= $num;
                        }
                    }
                    echo "Hasil: " . $result;
                } else {
                    echo "Ekspresi tidak valid!";
                }
            }
        ?>
        </div>
    </div>
</body>
</html>
