<!DOCTYPE html>
<html>
<head>
    <title>Room {{ $room }}</title>
    <script src="https://meet.jit.si/external_api.js"></script>
</head>
<body style="margin:0">

<div id="meet" style="height:100vh;"></div>

<script>
    const domain = "meet.jit.si";

    const options = {
        roomName: "{{ $room }}",
        width: "100%",
        height: "100%",
        parentNode: document.querySelector('#meet'),

        userInfo: {
            displayName: "Mahasiswa"
        },

        configOverwrite: {
            prejoinPageEnabled: false, // ❌ hilangkan halaman join
            startWithAudioMuted: false,
            startWithVideoMuted: false,
        },

        interfaceConfigOverwrite: {
            SHOW_JITSI_WATERMARK: false,
            SHOW_POWERED_BY: false,
        }
    };

    const api = new JitsiMeetExternalAPI(domain, options);
    api.addEventListener('videoConferenceJoined', () => {
        console.log("Berhasil masuk room");
    });

    api.addEventListener('readyToClose', () => {
        console.log("Meeting selesai");
    });
</script>

</body>
</html>
