<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'IBM Plex Sans Thai', sans-serif; background: #111; min-height: 100vh; display: flex; justify-content: center; padding: 2.5rem 1rem; }
        .page { width: 100%; max-width: 420px; }
        h1 { color: skyblue; font-size: 18px; font-weight: 500; margin-bottom: 1rem; }
        a { font-size: 13px; color: #aaa; text-decoration: none; padding: 5px 12px; border: 0.5px solid #333; border-radius: 6px; background: #1a1a1a; }
        form { margin-top: 1.5rem; background: #1a1a1a; border: 0.5px solid #2a2a2a; border-radius: 10px; padding: 1.25rem; }
        label { font-size: 13px; color: #666; display: block; margin-bottom: .5rem; }
        input[type=number] { height: 36px; padding: 0 10px; border: 0.5px solid #333; border-radius: 6px; background: #111; color: #ddd; font-family: inherit; font-size: 14px; outline: none; margin-right: 8px; }
        input[type=submit] { height: 36px; padding: 0 16px; border: 0.5px solid #444; border-radius: 6px; background: #1a1a1a; color: #ccc; font-family: inherit; font-size: 13px; cursor: pointer; }
        h2 { font-size: 15px; font-weight: 500; color: #ccc; margin: 1.5rem 0 .75rem; }
        p, br { font-size: 14px; color: #888; line-height: 1.9; }
    </style>
</head>
<body>
<div class="page">
    <?php echo "<h1>Nattawat Thanawaro BIT2/3 No.14</h1>" ?>

    <a href="index.php">index</a>

    <form action="">
        <label>กรอกตัวเลขแม่สูตรคูณ</label>
        <input type="number" name="num">
        <input type="submit" value="คำนวณ">
    </form>

    <?php
        if (isset($_GET["num"])) {
            $num = $_GET["num"];
            echo "<h2>สูตรคูณแม่ " . $num . "</h2>";

            $i = 1;                          
            while ($i <= 13) {               
                echo "<span style='color:#888;font-size:14px;line-height:1.9'>"
                     . $num . "x" . $i . "=" . $num * $i
                     . "</span><br>";
                $i++;                      
            }
        }
    ?>
</div>
</body>
</html>