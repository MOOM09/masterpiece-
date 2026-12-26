<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin AI Assistant</title>
</head>
<body>
    <h1>Visit Jordan AI Administration Assistant</h1>
    <p>Platform analytics and business intelligence</p>

    <main id="business-ai"
        data-send="{{ route('admin.ai.send') }}"
        data-clear="{{ route('admin.ai.clear') }}"
        data-statistics="{{ route('admin.ai.statistics') }}">

        <h2>Platform statistics</h2>

        <button type="button" id="refresh-statistics">
            Refresh statistics
        </button>

        <div id="statistics-output" aria-live="polite"></div>

        <hr>

        <h2>Ask your AI assistant</h2>

        <div id="suggested-questions">
            <button type="button" data-question="اعطيني ملخص شامل عن أداء الموقع">
                Platform overview
            </button>

            <button type="button" data-question="كم عدد المستخدمين والمالكين المعتمدين؟">
                Account statistics
            </button>

            <button type="button" data-question="كم عمولات الموقع هذا الشهر؟">
                Platform commissions
            </button>

            <button type="button" data-question="قارن أداء الموقع هذا الشهر بالشهر الماضي">
                Monthly comparison
            </button>

            <button type="button" data-question="كم موقع AI منشور وكم اشتراك فعال؟">
                Website subscriptions
            </button>

            <button type="button" data-question="كيف ممكن أحسن أداء موقع Visit Jordan؟">
                Improvement suggestions
            </button>
        </div>

        <div id="chat-output" aria-live="polite"></div>

        <form id="chat-form">
            <p>
                <textarea id="chat-message"
                    maxlength="2000"
                    rows="4"
                    cols="60"
                    dir="auto"
                    required
                    placeholder="Ask about platform performance..."></textarea>
            </p>

            <button id="send-message" type="submit">Send</button>
            <button id="clear-chat" type="button">Clear chat</button>
        </form>

        <p id="chat-status" role="status"></p>
    </main>

    <script src="{{ asset('js/business-ai.js') }}" defer></script>
</body>
</html>