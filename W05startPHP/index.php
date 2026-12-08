<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>สวัสดีชาวโลก</h1>
    <p>นี่คือหน้าเว็บตัวอย่างที่ใช้ภาษา PHP</p>
    <?php
    echo "<p>วันนี้วันที่: " . date("d/m/Y") . "</p>";

    $productsName = "กาแฟเย็น";
    $productsPrice = 50;
    echo "<p>ชื่อสินค้า: $productsName</p>";
    echo "<p>ราคาสินค้า: $productsPrice บาท</p>";

    $name = 'Mouse';
    echo '$name';
    echo '<br>';
    echo "ABVCC";
    echo '<br>';
    echo 'Product: ' . $name;
    echo '<br>';

    $name = "สมชาย";
    echo "<p>สวัสดีคุณ $name</p>";
    echo '<p>สวัสดีคุณ ' . $name . '</p>';
    echo "<p>สวัสดีคุณ {$name}</p>";
    echo "<p>สวัสดีคุณ" . $name . "</p>";

    $value = 100;
    var_dump($value);
    echo '<br>';
    $value = 99.50;
    var_dump($value);
    echo '<br>';
    $value = 'PHP';
    var_dump($value);
    echo '<br>';

    var_dump(5 == '5');
    echo '<br>';
    var_dump(5 === '5');

    $products = ['Keyboard', 'Mouse'];

    $products[] = 'Monitor';
    $products[1] = 'Wireless Mouse';

    echo '<pre>';
    print_r($products);
    echo '</pre>';

    showTitle("ยินดีต้อนรับสู่เว็บไซต์ของเรา");
    showTitle("โปรโมชั่นพิเศษวันนี้");
    showTitle("สินค้าขายดีประจำเดือน");

    function showTitle($title)
    {
        echo "<h1>$title</h1>";
    }

    echo "<hr>";
    echo "<p>อุณหภูมิในหน่วยเซลเซียส: 25°C</p>";
    echo "<p>อุณหภูมิในหน่วยฟาเรนไฮต์: " . celciusToFahrenheit(25) . "°F</p>";
    echo "<hr>";
    echo "<p>อุณหภูมิในหน่วยฟาเรนไฮต์: 77°F</p>";
    echo "<p>อุณหภูมิในหน่วยเซลเซียส: " . fahrenheitToCelcius(77) . "°C</p>";

    function celciusToFahrenheit(float $celsius): float
    {
        return ($celsius * 9 / 5) + 32;
    }

    function fahrenheitToCelcius(float $fahrenheit): float
    {
        return ($fahrenheit - 32) * 5 / 9;
    }
    ?>
</body>

</html>