<strong>{{ $review->rating }}/5</strong>
<p dir="auto">{{ \App\Support\TranslationFields::localized($review, 'comment') }}</p>
@if($review->comment && \App\Support\TranslationFields::localized($review, 'comment') !== $review->comment)
    <details>
        <summary>{{ __('Original text') }}</summary>
        <p dir="auto">{{ $review->comment }}</p>
    </details>
@endif
@if($review->owner_reply !== null)
    <div class="vj-review-reply">
        <p><strong>{{ __('Partner reply:') }}</strong> {{ \App\Support\TranslationFields::localized($review, 'owner_reply') }}</p>
        @if(\App\Support\TranslationFields::localized($review, 'owner_reply') !== $review->owner_reply)
            <details>
                <summary>{{ __('Original text') }}</summary>
                <p dir="auto">{{ $review->owner_reply }}</p>
            </details>
        @endif
    </div>
@endif
