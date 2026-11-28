@extends('public.layout')
@section('title', 'Tour Guide Profile | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/plan/planCss/guides.css">
<script defer src="/visit-jordan/pages/plan/planJs/guides.js"></script>
@endsection
@section('content')
<div class="vj-demo-notice" role="note">Preview data · Listings are not verified or bookable yet.</div>
<a class="tgSkip" href="#tgMain">Skip to main content</a>

<main id="tgMain" data-guide-details>
 <section class="tgDetailBanner" aria-labelledby="tgDetailTitle"><div class="tgWrap tgDetailBannerInner"><p class="tgHeroOverline"><span class="tgHeroLine"></span> MEET YOUR LOCAL GUIDE</p><h1 id="tgDetailTitle">Meet the <em>person.</em><br>Discover the place.</h1><p>A closer look at the people and passions behind the journey.</p></div></section>
 <div class="tgBreadcrumb"><div class="tgWrap"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/plan/tour-guides">Tour Guides</a><span aria-hidden="true">/</span><strong id="tgBreadcrumbName">Guide profile</strong></div></div>
 <section class="tgDetailBody tgWrap" id="tgDetailContent" aria-live="polite"></section>
</main>
@endsection
