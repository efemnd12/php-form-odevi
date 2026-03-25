<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>POST Formu</title>
</head>
<body>
    <h2>POST Metodu ile Bilgi Formu</h2>
    <form action="sonuc.php" method="POST">
        İsim Soyisim: <input type="text" name="isim"><br><br>
        İl: <input type="text" name="il"><br><br>
        İlçe: <input type="text" name="ilce"><br><br>
        Adres: <textarea name="adres"></textarea><br><br>
        Telefon: <input type="text" name="telefon"><br><br>
        CV (Özet): <textarea name="cv"></textarea><br><br>
        <button type="submit">Gönder (POST)</button>
    </form>
</body>
</html>