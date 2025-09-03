<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Sederhana</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #e5e7eb; /* abu-abu muda */
        color: #1e293b;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .kalkulator {
        background: #f1f5f9; /* abu-abu sangat terang */
        padding: 35px;
        border-radius: 20px;
        border: 1px solid #cbd5e1;
        box-shadow: 0 0 20px rgba(30, 41, 59, 0.2);
        text-align: center;
        width: 330px;
    }
    h2 {
        margin-bottom: 20px;
        color: #1e3a8a; /* biru dongker */
        letter-spacing: 1px;
        font-weight: bold;
    }
    input[type="text"] {
        width: 85%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #94a3b8;
        border-radius: 8px;
        background: #e2e8f0; /* abu-abu lembut */
        color: #1e293b;
        font-size: 16px;
        text-align: center;
        transition: 0.3s;
    }
    input[type="text"]:focus {
        border-color: #1e3a8a;
        outline: none;
        box-shadow: 0 0 8px rgba(30, 58, 138, 0.5);
    }
    label {
        margin: 0 6px;
        font-size: 18px;
        color: #334155;
        cursor: pointer;
    }
    input[type="radio"] {
        margin: 0 5px;
        transform: scale(1.2);
        accent-color: #1e3a8a; /* radio biru dongker */
    }
    input[type="submit"] {
        margin-top: 20px;
        padding: 12px 40px;
        background: linear-gradient(135deg, #1e3a8a, #1e40af);
        border: none;
        border-radius: 50px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        color: white;
        transition: 0.3s;
    }
    input[type="submit"]:hover {
        background: linear-gradient(135deg, #2563eb, #1e3a8a);
        box-shadow: 0 5px 15px rgba(30, 58, 138, 0.5);
        transform: translateY(-2px);
    }
    .hasil {
        margin-top: 25px;
        font-size: 22px;
        font-weight: bold;
        color: #0f172a; /* biru dongker tua */
        background: #e2e8f0;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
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
            if (isset($_GET['angka1']) && isset($_GET['angka2']) && isset($_GET['op'])) {
                $a = $_GET['angka1'];
                $b = $_GET['angka2'];
                $op = $_GET['op'];
                echo "Hasil: " . kalkulator($a, $b, $op);
            }
        ?>
        </div>
    </div>
</body>
</html>