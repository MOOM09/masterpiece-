<section class="partner-card"><h2>{{ __('Reviews') }}</h2>
@forelse($activityReviews ?? [] as $review)
<article class="program-day"><strong aria-label="{{ $review->rating }}/5">{{ str_repeat('★', max(0,min(5,(int) $review->rating))) }} {{ $review->rating }}/5</strong><p>{{ $review->comment }}</p><small>{{ $review->created_at?->format('Y-m-d') }}</small></article>
@empty<p>{{ __('No reviews yet.') }}</p>@endforelse
@if($activityReviews)<x-public.service-pagination :paginator="$activityReviews" />@endif
</section>
