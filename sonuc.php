<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sonuç Sayfası</title>
</head>
<body>
    <h2>Formdan Gelen Bilgiler</h2>
    <?php
    // Gelen verileri değişkene atıyoruz
    $isim = $_REQUEST['isim'];
    $il = $_REQUEST['il'];
    $ilce = $_REQUEST['ilce'];
    $adres = $_REQUEST['adres'];
    $telefon = $_REQUEST['telefon'];
    $cv = $_REQUEST['cv'];

    // Ekrana alt alta yazdırıyoruz
    echo "İsim Soyisim: " . $isim . "<br>";
    echo "İl: " . $il . "<br>";
    echo "İlçe: " . $ilce . "<br>";
    echo "Adres: " . $adres . "<br>";
    echo "Telefon: " . $telefon . "<br>";
    echo "CV: " . $cv . "<br>";
    ?>
</body>
</html>