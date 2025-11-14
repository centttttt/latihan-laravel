<!DOCTYPE html>
<html>
<head>
    <title>Buat ToDo Baru</title>
</head>
<body>

<h1>Buat ToDo Baru</h1>

<form method="POST" action="/todos">
    @csrf

    <label>Judul:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Keterangan:</label><br>
    <textarea name="description"></textarea><br><br>

    <label>
        <input type="checkbox" name="is_done"> Selesai
    </label><br><br>

    <button type="submit">💾 Simpan</button>
</form>

</body>
</html>
