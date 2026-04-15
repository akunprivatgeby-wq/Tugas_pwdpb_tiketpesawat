<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tiket Online</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #ff9a9e, #fad0c4);
    margin: 0;
}

/* LOGIN */
.login-container {
    width: 300px;
    margin: 100px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
}

.login-container h2 {
    color: #ff4d6d;
}

input {
    width: 100%;
    padding: 8px;
    margin: 8px 0;
}

/* TIKET */
.container {
    display: none;
    max-width: 400px;
    margin: 50px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

h2 {
    text-align: center;
}

.form-group {
    margin-bottom: 15px;
}

.radio-group {
    display: flex;
    gap: 10px;
}

button {
    padding: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.btn-primary {
    background: #ff4d6d;
    color: white;
}

.btn-secondary {
    background: gray;
    color: white;
}
</style>

</head>
<body>

<!-- LOGIN -->
<div class="login-container" id="loginBox">
    <h2>LOGIN</h2>
    <input type="text" id="username" placeholder="Username">
    <input type="password" id="password" placeholder="Password">
    <button onclick="login()">LOGIN</button>
</div>

<!-- FORM TIKET -->
<div class="container" id="tiketBox">
    <h2>TIKET ONLINE JAKARTA - MALAYSIA</h2>

    <form>
        <div class="form-group">
            <label>Nama</label>
            <input type="text">
        </div>

        <div class="form-group">
            <label>Pilih Kode Pesawat</label>
            <select>
                <option>-- Pilih --</option>
                <option>GRD - Garuda</option>
                <option>MPT - Merpati</option>
                <option>BTV - Batavia</option>
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Kelas</label>
            <div class="radio-group">
                <label><input type="radio" name="kelas"> Eksekutif</label>
                <label><input type="radio" name="kelas"> Bisnis</label>
                <label><input type="radio" name="kelas"> Ekonomi</label>
            </div>
        </div>

        <div class="form-group">
            <label>Jumlah Tiket</label>
            <select>
                <option>1</option>
                <option>2</option>
                <option>3</option>
                <option>4</option>
            </select>
        </div>

        <button type="submit" class="btn-primary">SIMPAN</button>
        <button type="reset" class="btn-secondary">BATAL</button>
    </form>
</div>

<script>
function login() {
    var user = document.getElementById("username").value;
    var pass = document.getElementById("password").value;

    if(user !== "" && pass !== "") {
        document.getElementById("loginBox").style.display = "none";
        document.getElementById("tiketBox").style.display = "block";
    } else {
        alert("Username dan Password wajib diisi!");
    }
}
</script>

</body>
</html>