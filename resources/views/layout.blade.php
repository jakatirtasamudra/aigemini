<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Inter', sans-serif;
        }

        h1 {
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
        }

        .chat-wrapper {
            background: #fff;
            border-radius: 20px;
            padding: 20px;
            height: 55vh;
            overflow-y: auto;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }

        .chat-bubble {
            padding: 12px 18px;
            border-radius: 18px;
            margin-bottom: 12px;
            max-width: 75%;
            animation: fadeIn 0.3s ease;
        }

        .chat-user {
            background: #007bff;
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 4px;
        }

        .chat-ai {
            background: #e9ecef;
            color: #333;
            margin-right: auto;
            border-bottom-left-radius: 4px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-area {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        textarea {
            border-radius: 12px !important;
            resize: none;
        }

        #btn-send {
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: bold;
        }

        .typing-dots span {
            animation: blink 1.4s infinite;
            font-size: 18px;
            margin-right: 3px;
            opacity: 0.4;
        }

        .typing-dots span:nth-child(2) {
            animation-delay: 0.2s;
        }
        .typing-dots span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes blink {
            0% { opacity: 0.2; }
            20% { opacity: 1; }
            100% { opacity: 0.2; }
        }

        .chat-bubble {
            padding: 12px 18px;
            border-radius: 16px;
            margin-bottom: 10px;
            max-width: 80%;
            line-height: 1.5;
        }

        .chat-user {
            background: #007bff;
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 4px;
        }

        .chat-ai {
            background: #e9ecef;
            color: #333;
            margin-right: auto;
            border-bottom-left-radius: 4px;
        }

        .typing::after {
            content: "|";
            margin-left: 4px;
            animation: blinkCursor 0.8s infinite;
            font-weight: bold;
        }

        @keyframes blinkCursor {
            0% { opacity: 1; }
            50% { opacity: 0; }
            100% { opacity: 1; }
        }

        .typing-indicator {
            display: flex;
        }

        .typing-indicator span {
            width: 8px;
            height: 8px;
            background: #555;
            margin: 0 2px;
            border-radius: 50%;
            animation: bounce 1.4s infinite;
        }

        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); opacity: .3; }
            50% { transform: translateY(-6px); opacity: 1; }
        }

    </style>
    <title>AI Chat</title>
</head>
<body>
    @yield('content')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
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
</body>
</html>
