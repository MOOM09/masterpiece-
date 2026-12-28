@php
    $locale = app()->getLocale();
    $statLabels = [];
    foreach (['hotel', 'restaurant', 'today', 'current_month', 'previous_month', 'current_year', 'accounts', 'websites', 'booking_count', 'by_status', 'by_type', 'by_source', 'revenue_by_currency', 'all_payments_by_currency', 'local_partner_finances_by_currency', 'gross_payments', 'refunds', 'payments_after_refunds', 'platform_commission', 'partner_net_revenue', 'total', 'travelers', 'owners', 'active', 'approved_owners', 'pending_owners', 'published', 'disabled', 'active_trials', 'active_paid_periods', 'expired', 'confirmed', 'pending', 'cancelled', 'paid', 'refunded', 'partially_refunded', 'local', 'external', 'flight', 'tour_guide', 'tourism_program', 'gross', 'commission', 'net', 'net_revenue'] as $key) {
        $statLabels[$key] = __($key);
    }
    $labels = match ($locale) {
        'ar' => ['new'=>'محادثة جديدة','history'=>'المحادثات السابقة','rename'=>'تعديل الاسم','delete'=>'حذف','cancel'=>'إلغاء','save'=>'حفظ','question'=>'اكتب رسالتك…','send'=>'إرسال','you'=>'أنت','assistant'=>'نشمي · المساعد الذكي','working'=>'جاري تجهيز الرد…','empty'=>'ابدأ محادثة جديدة','deleteConfirm'=>'هل تريد حذف هذه المحادثة نهائياً؟','error'=>'تعذّر إتمام الطلب. حاول مرة أخرى.','map'=>'افتح المسار على خرائط Google','total'=>'المجموع التقديري الجزئي','remaining'=>'المتبقي التقديري','historyToggle'=>'المحادثات','stats'=>'الإحصائيات','filters'=>'خيارات الرحلة','back'=>'رجوع','privacy'=>'لا تشارك كلمات المرور أو بيانات الدفع. قد يخطئ الذكاء الاصطناعي.'],
        'fr' => ['new'=>'Nouvelle conversation','history'=>'Conversations','rename'=>'Renommer','delete'=>'Supprimer','cancel'=>'Annuler','save'=>'Enregistrer','question'=>'Votre message…','send'=>'Envoyer','you'=>'Vous','assistant'=>'Nashmi · Assistant IA','working'=>'Préparation de la réponse…','empty'=>'Commencez une conversation','deleteConfirm'=>'Supprimer définitivement cette conversation ?','error'=>'La requête a échoué. Réessayez.','map'=>'Ouvrir le trajet Google Maps','total'=>'Total partiel estimé','remaining'=>'Solde estimé','historyToggle'=>'Conversations','stats'=>'Statistiques','filters'=>'Options du voyage','back'=>'Retour','privacy'=>'Ne partagez pas de mots de passe ou de données de paiement. L’IA peut se tromper.'],
        default => ['new'=>'New conversation','history'=>'Conversations','rename'=>'Rename','delete'=>'Delete','cancel'=>'Cancel','save'=>'Save','question'=>'Ask Nashmi anything…','send'=>'Send','you'=>'You','assistant'=>'Nashmi · AI assistant','working'=>'Preparing your answer…','empty'=>'Start a new conversation','deleteConfirm'=>'Permanently delete this conversation?','error'=>'The request failed. Please try again.','map'=>'Open Google Maps route','total'=>'Partial estimated total','remaining'=>'Estimated remaining','historyToggle'=>'Conversations','stats'=>'Statistics','filters'=>'Trip options','back'=>'Back','privacy'=>'Do not share passwords or payment details. AI can make mistakes.'],
    };
@endphp

<div class="vj-chat-shell {{ in_array($scope, ['owner', 'admin'], true) ? 'vj-business-chat' : '' }}" id="vj-chat"
    data-history="{{ route('chat-history.'.$scope.'.index') }}"
    data-send="{{ $sendUrl }}" data-statistics="{{ $statisticsUrl ?? '' }}"
    data-stat-labels="{{ json_encode($statLabels, JSON_UNESCAPED_UNICODE) }}"
    data-labels="{{ json_encode($labels, JSON_UNESCAPED_UNICODE) }}">
    <aside class="vj-chat-sidebar" id="vj-history" aria-label="{{ $labels['history'] }}">
        <div class="vj-chat-side-head"><button type="button" class="vj-chat-new" id="vj-chat-new">＋ {{ $labels['new'] }}</button></div>
        <h2>{{ $labels['history'] }}</h2>
        <div id="vj-history-list" class="vj-history-list"></div>
        <a href="{{ $backUrl }}" class="vj-chat-back">← {{ $labels['back'] }} · {{ $backLabel }}</a>
    </aside>
    <main class="vj-chat-main">
        <header class="vj-chat-header">
            <button type="button" id="vj-history-toggle" aria-expanded="false" aria-controls="vj-history">☰ {{ $labels['historyToggle'] }}</button>
            <div><h1>{{ $heading }}</h1><p>{{ $subtitle }}</p></div>
        </header>
        @if(!empty($statisticsUrl))
            <details class="vj-chat-options" id="vj-chat-statistics"><summary>{{ $labels['stats'] }}</summary><button type="button" id="vj-refresh-statistics">{{ __('Refresh statistics') }}</button><div id="vj-statistics-output" aria-live="polite"></div></details>
        @endif
        <div class="vj-chat-scroll" id="vj-chat-scroll">
            <div class="vj-chat-welcome" id="vj-chat-welcome">
                <h2>{{ $welcome }}</h2>
                <div class="vj-chat-suggestions">
                    @foreach($suggestions as $suggestion)
                        <button type="button" data-question="{{ $suggestion }}">{{ $suggestion }}</button>
                    @endforeach
                </div>
            </div>
            <div id="vj-chat-log" class="vj-chat-log" role="log" aria-live="polite" aria-label="{{ $labels['history'] }}"></div>
        </div>
        <div class="vj-chat-bottom">
            <form id="vj-chat-form" method="POST" action="{{ $sendUrl }}">
                @csrf
                @if($scope === 'tourist')
                    <details class="vj-chat-options vj-chat-trip"><summary>{{ $labels['filters'] }}</summary>
                        <div class="vj-chat-fields">
                            <label>{{ __('Budget (JOD)') }}<input name="budget" type="number" min="0" max="1000000" step="0.001"></label>
                            <label>{{ __('Region') }}<select name="governorate_id"><option value="">{{ __('All Jordan') }}</option>@foreach($governorates as $region)<option value="{{ $region->id }}">{{ \App\Support\PublicContent::text($region->name) }}</option>@endforeach</select></label>
                            <label>{{ __('Hotel city') }}<select name="city"><option value="">{{ __('No hotel search') }}</option><option value="amman">{{ __('Amman') }}</option><option value="aqaba">{{ __('Aqaba') }}</option><option value="maan">{{ __('Petra') }} / {{ __("Ma'an") }}</option></select></label>
                            <label>{{ __('Check-in') }}<input name="check_in" type="date"></label>
                            <label>{{ __('Check-out') }}<input name="check_out" type="date"></label>
                            <label>{{ __('Adults') }}<input name="adults" type="number" min="1" max="4" value="1"></label>
                        </div>
                        <p>{{ __('Hotel offers are test data.') }}</p>
                    </details>
                @endif
                <div class="vj-compose"><label for="vj-chat-message" class="vj-sr-only">{{ $labels['question'] }}</label><textarea id="vj-chat-message" name="message" required maxlength="2000" rows="2" dir="auto" placeholder="{{ $labels['question'] }}"></textarea><button type="submit" id="vj-chat-send">{{ $labels['send'] }} ↑</button></div>
            </form>
            <p id="vj-chat-status" role="status"></p>
            <p class="vj-chat-privacy">{{ $labels['privacy'] }}</p>
        </div>
    </main>
</div>
<dialog id="vj-chat-dialog" aria-labelledby="vj-dialog-title"><form id="vj-dialog-form" method="dialog"><h2 id="vj-dialog-title"></h2><p id="vj-dialog-copy"></p><label id="vj-dialog-label" for="vj-dialog-input">{{ $labels['rename'] }}</label><input id="vj-dialog-input" maxlength="120" dir="auto"><div class="vj-dialog-actions"><button type="button" id="vj-dialog-cancel">{{ $labels['cancel'] }}</button><button type="submit" id="vj-dialog-submit">{{ $labels['save'] }}</button></div></form></dialog>
<noscript>{{ __('JavaScript is required to use the assistant.') }}</noscript>
