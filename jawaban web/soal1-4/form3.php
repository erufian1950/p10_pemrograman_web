<form action="proses3.php" method="POST">
    Jam kerja seminggu:
    <input type="number" name="jam" required><br><br>

    Pilih Golongan:
    <select name="gol" required>
        <option value="A">A - 4000</option>
        <option value="B">B - 5000</option>
        <option value="C">C - 6000</option>
        <option value="D">D - 7500</option>
    </select>

    <br><br>
    <button type="submit">Hitung</button>
</form>
