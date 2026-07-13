<!DOCTYPE html>
<html>
<head>
    <title>Video Conference</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h4>Buat / Masuk Room</h4>

        <form onsubmit="joinRoom(); return false;">
            <input type="text" id="rooms" class="form-control mb-3" placeholder="Masukkan Nama Room" required>
            <button class="btn btn-primary w-100">Masuk</button>
            <a href="{{ $link }}" target="_blank" class="btn btn-success">
                Masuk Meeting
            </a>
        </form>
    </div>
</div>

<script>
    function joinRoom(){
        var room = document.getElementById('rooms').value;
        window.location.href = "/rooms/" + room;
    }
</script>

</body>
</html>
