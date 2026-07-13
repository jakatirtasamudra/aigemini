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

@stack('scripts')

</body>
</html>
