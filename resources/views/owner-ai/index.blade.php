<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Owner AI Assistant</title>
</head>
<body>
    <a href="{{ route('owner.dashboard') }}">Owner Dashboard</a>

    <h1>AI Business Assistant</h1>
    <p>{{ $owner->business_name }}</p>

    <main id="business-ai"
        data-send="{{ route('owner.ai.send') }}"
        data-clear="{{ route('owner.ai.clear') }}"
        data-statistics="{{ route('owner.ai.statistics') }}">

        <h2>Business statistics</h2>

        <button type="button" id="refresh-statistics">
            Refresh statistics
        </button>

        <div id="statistics-output" aria-live="polite"></div>

        <hr>

        <h2>Ask your AI assistant</h2>

        <div id="suggested-questions">
            <button type="button" data-question="كم عدد حجوزاتي اليوم؟">
                Today's bookings
            </button>

            <button type="button" data-question="كم صافي إيراداتي هذا الشهر؟">
                Monthly revenue
            </button>

            <button type="button" data-question="قارن أداء هذا الشهر بالشهر الماضي">
                Monthly comparison
            </button>

            <button type="button" data-question="كم عمولة الموقع والمبالغ المستردة؟">
                Commission and refunds
            </button>

            <button type="button" data-question="كيف أحسن أداء مشروعي؟">
                Business suggestions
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
                    placeholder="Ask about your business..."></textarea>
            </p>

            <button id="send-message" type="submit">Send</button>
            <button id="clear-chat" type="button">Clear chat</button>
        </form>

        <p id="chat-status" role="status"></p>
    </main>

    <script src="{{ asset('js/business-ai.js') }}" defer></script>
</body>
</html>