@extends('layout')
@section('content')
<div id="video-card" class="card shadow-sm border-0" style="
    width: 300px;
    height: 220px;
    position: fixed;
    top:20px;
    /* bottom: 20px;   */
    right: 20px;
    cursor: move;
    z-index: 9999;
">
    <div class="card-body p-2 text-center">
        <video id="preview" autoplay playsinline class="rounded w-100 h-100"></video>
        <div id="status" class="fw-bold text-primary mt-1" style="font-size:12px;">Menunggu kamera...</div>
        <div class="progress rounded-pill mt-1" style="height:6px;">
            <div id="progressBar" class="progress-bar bg-success" role="progressbar" style="width:0%"></div>
        </div>
    </div>
</div>

<div class="container mt-4">
    <h3>Chat AI Gemini</h3>
    <div class="chat-wrapper" id="chat-box"></div>
    <div class="form-area">
        <form action="{{ route('ai_proses') }}" method="POST" enctype="multipart/form-data" id="form-send">
            <div class="form-group">
            <label>Kirim Pertanyaan</label>
            <textarea name="prompt" id="input-text" rows="3" class="form-control" required placeholder="Tulis pertanyaan..."></textarea>
            <div class="invalid-feedback">Pertanyaan wajib diisi.</div>
            </div>
            <button type="button" class="btn btn-primary btn-block" id="btn-send">Kirim</button>
            <a href="{{ route('room') }}" class="btn btn-danger btn-block">Room</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {

        $("#btn-send").click(function () {
            let text = $("#input-text").val().trim();
            if (text === "") return errorEmpty();

            appendBubble(text, "user");

            let loadingId = "loading-" + Date.now();
            appendLoading(loadingId);

            $.ajax({
                url: "{{ route('ai_proses') }}",
                method: "POST",
                data: { prompt: text, _token: "{{ csrf_token() }}" },
                success: function (res) {
                    $("#" + loadingId).remove();
                    typeSentenceEffect(formatMarkdown(res.answer), "ai");
                    $("#input-text").val("");
                },
                error: function () {
                    $("#" + loadingId).remove();
                    Swal.fire("Error", "Gagal mengirim pesan.", "error");
                }
            });
        });

        function errorEmpty() {
            $("#input-text").addClass("is-invalid");
            Swal.fire("Peringatan", "Pertanyaan tidak boleh kosong!", "warning");
        }

        function appendBubble(message, type) {
            $("#chat-box").append(`
                <div class="chat-bubble chat-${type}">
                    ${message}
                </div>
            `);
            scrollChat();
        }

        function appendLoading(id) {
            $("#chat-box").append(`
                <div class="chat-bubble chat-ai" id="${id}">
                    <div class="typing-indicator">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            `);
            scrollChat();
        }

        function formatMarkdown(text) {
            text = text.replace(/<br\s*\/?>/gi, "\n");

            return text
                .replace(/\*\*(.*?)\*\*/g, "<b>$1</b>")      
                .replace(/\*(.*?)\*/g, "<i>$1</i>")         
                .replace(/`(.*?)`/g, "<code>$1</code>")     
                .replace(/\n\n/g, "<br><br>")               
                .replace(/\n/g, "<br>")                     
                .replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank">$1</a>');
        }

        function typeSentenceEffect(htmlText, type) {
            let container = $(`<div class="chat-bubble chat-${type} typing"></div>`);
            $("#chat-box").append(container);
            scrollChat();

            let sentences = htmlText.split(/(?<=\.)\s+/);
            let i = 0;

            function typeNextSentence() {
                if (i >= sentences.length) {
                    container.removeClass("typing");
                    return;
                }

                let sentence = sentences[i] + " ";
                container.append(sentence);
                scrollChat();

                i++;
                setTimeout(typeNextSentence, 500);
            }

            container.on("click", function () {
                container.html(htmlText);
                container.removeClass("typing");
            });

            typeNextSentence();
        }

        function scrollChat() {
            let box = document.getElementById("chat-box");
            box.scrollTop = box.scrollHeight;
        }

    });
</script>

<script>
    const card = document.getElementById("video-card");

    let isDragging = false;
    let offsetX = 0;
    let offsetY = 0;

    card.addEventListener("mousedown", (e) => {
        isDragging = true;
        offsetX = e.clientX - card.getBoundingClientRect().left;
        offsetY = e.clientY - card.getBoundingClientRect().top;
    });

    document.addEventListener("mousemove", (e) => {
        if (!isDragging) return;
        card.style.left = e.clientX - offsetX + "px";
        card.style.top = e.clientY - offsetY + "px";
        card.style.bottom = "auto";
        card.style.right = "auto";
    });

    document.addEventListener("mouseup", () => {
        isDragging = false;
    });
</script>
<script>
    let mediaRecorder;
    let chunks = [];
    let stream;

    const statusEl = document.getElementById('status');
    const progressBar = document.getElementById('progressBar');

    async function startCamera() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: "user" },
                audio: true
            });

            document.getElementById("preview").srcObject = stream;
            statusEl.innerText = "Kamera aktif ✔";
            Swal.fire({
                icon: 'success',
                title: 'Kamera aktif!',
                toast: true,
                position: 'top-end',
                timer: 2000,
                showConfirmButton: false
            });

            startRecording();
        } catch (err) {
            console.error(err);
            statusEl.innerText = "Gagal membuka kamera ❌";
            Swal.fire({
                icon: 'error',
                title: 'Gagal membuka kamera!',
                text: err.message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    }

    function startRecording() {
        chunks = [];
        mediaRecorder = new MediaRecorder(stream, { mimeType: "video/webm" });

        let startTime = Date.now();

        mediaRecorder.ondataavailable = e => {
            chunks.push(e.data);
        };

        mediaRecorder.onstop = () => {
            const blob = new Blob(chunks, { type: "video/webm" });
            uploadVideo(blob);
            setTimeout(() => startRecording(), 1500); 
        };

        mediaRecorder.start();
        statusEl.innerText = "Sedang merekam 1 menit... 🎥";
        Swal.fire({
            icon: 'info',
            title: 'Rekaman dimulai',
            toast: true,
            position: 'top-end',
            timer: 1500,
            showConfirmButton: false
        });

        const interval = setInterval(() => {
            let elapsed = Date.now() - startTime;
            let percent = Math.min((elapsed / 60000) * 100, 100);
            progressBar.style.width = percent + '%';
            if (percent >= 100) clearInterval(interval);
        }, 500);

        setTimeout(() => {
            if (mediaRecorder.state === "recording") {
                mediaRecorder.stop();
                progressBar.style.width = '0%'; 
            }
        }, 60000);
    }

    function uploadVideo(blob) {
        let formData = new FormData();
        formData.append("video", blob, `record_${Date.now()}.webm`);
        formData.append("_token", "{{ csrf_token() }}");

        statusEl.innerText = "Mengupload video... ⬆️";
        Swal.fire({
            icon: 'info',
            title: 'Uploading...',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timerProgressBar: true
        });

        fetch("{{ route('video_upload') }}", {
            method: "POST",
            body: formData
        })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                statusEl.innerText = "Video tersimpan ✔ — rekam lagi...";
                Swal.fire({
                    icon: 'success',
                    title: 'Video berhasil diupload!',
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                statusEl.innerText = "Upload gagal ❌";
                Swal.fire({
                    icon: 'error',
                    title: 'Upload gagal!',
                    toast: true,
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        })
        .catch(err => {
            console.error(err);
            statusEl.innerText = "Upload error ❌";
            Swal.fire({
                icon: 'error',
                title: 'Upload error!',
                text: err.message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        });
    }

    startCamera();
</script>
@endpush