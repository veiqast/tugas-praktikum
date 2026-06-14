<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>

    <h2>Form Mahasiswa</h2>

    <form action="/mahasiswa" method="POST">
        @csrf

        <div>
            <label>NIM</label>
            <input type="text" name="nim">
        </div>

        <br>

        <div>
            <label>Nama</label>
            <input type="text" name="nama">
        </div>

        <br>

        <div>
            <label>prodi</label>
            <input type="text" name="prodi">
        </div>

        <br>

        <button type="submit">
            submit
        </button>
    </form>

</body>
</html>