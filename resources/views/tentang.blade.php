<!DOCTYPE html>
<html>
<head>
    <title>Deskripsi Proyek</title>
</head>
<body>
    <h2>Input</h2>
    <form action="/proses" method="post"
    @csrf
    <label>Lokasi Sensor:</label>
    <input type="text" name="lokasi sensor"><br><br>

    <label>Ketinggian Air:</label>
    <input type="number" name="ketinggian air"><br><br>

    <label>Curah Hujan:</label>
    <input type="number" name="curah hujan"><br><br>

    <label>Kelembaban Tanah:</label>
    <input type="number" name="kelembaban tanah"><br><br>

    <button type="submit">Kirim</button>
</form>
</body>
</html>