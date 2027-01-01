@extends('public.layout')
@section('title', __('Currency Converter & Currency Museum').' | '.__('Visit Jordan'))
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/currencyConverter/currencyConverter.css">
@php
$currencyImageKeys = [
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiftyDinars2000.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiftyDinars2003.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiftyDinars2023.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiftyFils1964.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveDinars1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveDinars1952.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveDinars1965.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveDinars1974.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveDinars1992.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveDinars1995.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveDinars2002.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveDinars2023.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveFils1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveFils1968.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveHundredPalestineMils1939.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFivePalestinePounds1944.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveQirsh1993.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackFiveQirsh2009.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackHalfDinarCoin1980.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackHalfDinarCoin1997.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackHalfDinarCoin2009.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackHalfDinarNote1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackHalfDinarNote1952.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackHalfDinarNote1965.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackHalfDinarNote1974.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackHalfDinarNote1995.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackHalfQirsh1996.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar1952.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar1965.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar1974.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar1992.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar1995.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar2003.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar2022.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinarCoin1998.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneFils1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneFils1963.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneFils1968.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneHundredFils1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneHundredFils1968.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneHundredFils1989.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneHundredPalestinePounds1927.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOnePalestinePound1944.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneQirsh2011.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackQuarterDinar1969.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackQuarterDinar1977.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackQuarterDinar1985.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackQuarterDinar1996.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackQuarterDinar2004.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenDinars1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenDinars1952.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenDinars1974.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenDinars1992.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenDinars2002.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenDinars2023.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenFils1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenFils1968.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenPalestinePounds1939.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenQirsh1992.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTenQirsh2000.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTwentyDinars1978.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTwentyDinars1990.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTwentyDinars1992.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTwentyDinars2003.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTwentyDinars2023.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTwentyFils1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTwentyFiveFils1968.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTwentyFiveFils1991.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackTwoAndHalfQirsh1996.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/aqba.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/dead.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiftyDinars2000.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiftyDinars2003.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiftyDinars2023.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiftyFils1964.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveDinars1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveDinars1952.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveDinars1965.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveDinars1974.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveDinars1992.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveDinars1995.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveDinars2002.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveDinars2023.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveFils1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveFils1968.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveHundredPalestineMils1939.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFivePalestinePounds1944.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveQirsh1993.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiveQirsh2009.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceHalfDinarCoin1980.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceHalfDinarCoin1997.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceHalfDinarCoin2009.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceHalfDinarNote1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceHalfDinarNote1952.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceHalfDinarNote1965.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceHalfDinarNote1974.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceHalfDinarNote1995.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceHalfQirsh1996.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar1952.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar1965.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar1974.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar1992.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar1995.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar2003.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar2022.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinarCoin1998.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneFils1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneFils1963.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneFils1968.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneHundredFils1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneHundredFils1968.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneHundredFils1989.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneHundredPalestinePounds1927.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOnePalestinePound1944.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneQirsh2011.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceQuarterDinar1969.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceQuarterDinar1977.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceQuarterDinar1985.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceQuarterDinar1996.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceQuarterDinar2004.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenDinars1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenDinars1952.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenDinars1974.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenDinars1992.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenDinars2002.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenDinars2023.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenFils1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenFils1968.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenPalestinePounds1939.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenQirsh1992.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTenQirsh2000.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyDinars1978.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyDinars1990.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyDinars1992.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyDinars2003.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyDinars2023.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyFils1949.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyFiveFils1968.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyFiveFils1991.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwoAndHalfQirsh1996.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/navPhoto.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/petra.png',
    'visit-jordan/pages/currencyConverter/imageCurrencyConverter/royal.png',
 ];
$currencyImageUrls = array_map(fn ($key) => \App\Support\SiteImage::url($key), array_combine($currencyImageKeys, $currencyImageKeys));
@endphp
<script>
window.vjCurrencyImages = {{ \Illuminate\Support\Js::from($currencyImageUrls) }};
</script>
@php
    $vjCurrencyTranslations = collect(['Sharif Hussein bin Ali', 'The one-dinar note introduced the fifth banknote issue on 26 December 2022. It features Sharif Hussein bin Ali on the front and improved security and accessibility features.', 'King Abdullah I bin Al-Hussein', 'This five-dinar note from the fifth issue entered circulation on 16 August 2023. Its front features King Abdullah I, the founder of the Hashemite Kingdom of Jordan.', 'King Talal bin Abdullah', 'This ten-dinar note from the fifth issue entered circulation on 26 July 2023. It features King Talal bin Abdullah on the front.', 'King Hussein bin Talal', 'This twenty-dinar note from the fifth issue entered circulation on 21 March 2023. It features King Hussein bin Talal on the front.', 'King Abdullah II bin Al-Hussein', 'This fifty-dinar note from the fifth issue entered circulation on 5 February 2023. It features King Abdullah II bin Al-Hussein on the front.', '500 Palestinian mils', '100 Palestine pounds', '1 Palestine pound', '5 Palestine pounds', '10 Palestine pounds', '2½ qirsh', '½ qirsh', '25 fils', '100 fils', '50 fils', '20 fils', '10 fils', '5 fils', '1 fils', '1 qirsh', '5 qirsh', '10 qirsh', '¼ dinar', '½ dinar', '1 dinar', '50 dinars', '20 dinars', '10 dinars', '5 dinars', 'The fifth issue', 'The modern series · 2022–2023', 'Historic banknotes', 'Jordanian paper currency over the decades', 'Jordanian coins', 'Metallic issues from the image archive', 'Before the dinar', 'Palestine pound · historic Transjordan context', 'Before Jordan introduced its own dinar', 'A piece of Jordan’s metallic currency heritage', 'The early years of Jordan’s national currency', 'Jordan’s evolving banknote designs', 'This :denomination belongs to the Palestine pound period in the supplied image archive (dated :year). The Palestine pound was used in Transjordan before Jordan’s national currency was introduced on 1 July 1950; its use in the Kingdom ended on 30 September 1950. The year here follows the image filename and is not independently authenticated.', 'This :denomination coin is identified by the :year date in the supplied image archive. Its two photographed faces preserve the design of that particular issue. Coins show the evolution of everyday payments and changing official imagery in Jordan. The year shown here is based on the supplied filename; the precise mintage and legal-tender status have not been independently checked.', 'This :denomination banknote is catalogued in the supplied images under :year. Jordan’s currency law of 1949 established the Jordan Currency Board, and the dinar entered circulation on 1 July 1950. Early dinars were issued under the Currency Board, before Central Bank of Jordan notes appeared in 1965. The image filename year has not been independently authenticated.', 'This :denomination banknote is catalogued in the supplied images under :year. Jordan’s banknote designs have changed across several issues, capturing royal portraits, monuments, national motifs and advances in currency protection. The archive date follows the supplied image filename; individual design details and exact issue dates have not been independently authenticated.', 'Coin', 'Banknote', 'FIFTH ISSUE', 'BEFORE 1950', 'COIN ARCHIVE', 'HISTORIC SERIES', ':year · year on archive image', 'Front of :denomination', 'Back of :denomination', 'No matching pieces in this collection.', 'JORDAN\'S FIFTH ISSUE', 'HISTORY THROUGH CURRENCY', 'Update time unavailable', 'Enter a valid non-negative amount', 'Loading exchange rates...', 'No rate available for this pair', 'Last rate update: :last · Next expected: :next', 'No matching currencies found.', 'Updating exchange rates…', 'Rates connected', 'Connection needed', 'The Jordanian dinar remains on one side. Exchange rates are indicative and may differ from bank or card rates.', 'Exchange rates could not be loaded. Try again later.', 'The page never substitutes invented or outdated exchange rates.', 'Light Theme', 'Dark Theme', 'Search value or year…', 'Search currency collection', 'Search currency code or name…', 'Search currencies', 'Reset rotation', 'Rotate left', 'Rotate right', 'Close currency selector', 'Close history', 'Selected historic currency', 'Front of a one dinar banknote', 'Back of a one dinar banknote', 'Amman'])->mapWithKeys(fn ($key) => [$key => __($key)]);
@endphp
<script>window.vjCurrencyTranslations = {{ \Illuminate\Support\Js::from($vjCurrencyTranslations) }};</script>
<script src="/visit-jordan/pages/currencyConverter/currencyConverter.js?v=19n4" defer></script>
@endsection
@section('content')
<main>
  <section class="currencyHero vj-photo-cover" data-vj-cover aria-labelledby="heroTitle">
    <img class="vj-cover-image" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/currencyConverter/imageCurrencyConverter/navPhoto.png') }}" alt="" fetchpriority="high" decoding="async">
    <div class="heroDecoration decoOne"></div><div class="heroDecoration decoTwo"></div>
    <div class="currencyHeroInner">
      <div class="heroCopy">
        <span class="museumEyebrow heroEyebrow">
    <span class="tinyLine"></span>
    {{ __('JORDAN\'S CURRENCY & MONETARY HERITAGE') }}
</span>

<h1 id="heroTitle">
    {{ __('Discover the Story') }}<br>
    {{ __('Behind the') }} <em>{{ __('Jordanian Dinar.') }}</em>
</h1>

<p>
    {{ __('Convert global currencies into Jordanian dinars and explore the banknotes and coins that tell the story of Jordan\'s monetary history.') }}
</p>

<div class="heroPills">
    <span>{{ __('Live Exchange Rates') }}</span>
    <span>{{ __('Historic Banknotes & Coins') }}</span>
    <span>{{ __('Interactive Currency Museum') }}</span>
</div>
      </div>
      <div class="heroNotes" aria-hidden="true">
        <div class="heroBanknote heroBanknoteBack"><img src="{{ \App\Support\SiteImage::url('visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyDinars2023.png') }}" alt=""></div>
        <div class="heroBanknote heroBanknoteFront"><img src="{{ \App\Support\SiteImage::url('visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiftyDinars2023.png') }}" alt=""></div>
        
    </div>
  </section>

  <section class="converterSection" id="currencyConverter" aria-labelledby="converterTitle">
    <div class="converterCard">
      <div class="converterTop">
        <div>
          <span class="museumEyebrow">{{ __('THE CONVERTER') }}</span>
          <h2 id="converterTitle">{{ __('Currency') }} <span>{{ __('Converter') }}</span></h2>
          <p>{{ __('See what your money is worth in Jordanian dinars.') }}</p>
        </div>
        <div class="rateStatus" id="rateStatus"><span class="statusDot"></span><span id="rateStatusText">{{ __('Connecting to exchange rates…') }}</span></div>
      </div>
      <div class="converterBody">
        <div class="convertField">
          <label for="fromAmount">{{ __('You send') }}</label>
          <div class="inputCombo">
            <input id="fromAmount" type="number" min="0" step="any" value="100" inputmode="decimal" aria-label="Amount to convert">
            <button class="currencySelectTrigger" type="button" id="fromSelect" aria-haspopup="dialog" aria-label="Choose sending currency"><span class="currencySymbol" id="fromSymbol">$</span><span id="fromCode">USD</span><span class="chevron">⌄</span></button>
          </div>
          <p class="fieldHelp" id="fromName">{{ __('US Dollar') }}</p>
        </div>
        <button class="swapButton" id="swapButton" type="button" aria-label="Swap currencies" title="Swap currencies"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h14m-4-4 4 4-4 4M17 17H3m4-4-4 4 4 4"/></svg></button>
        <div class="convertField">
          <label for="toAmount">{{ __('You receive') }}</label>
          <div class="inputCombo receiveCombo">
            <input id="toAmount" type="text" value="—" aria-label="Converted amount" readonly>
            <button class="currencySelectTrigger" type="button" id="toSelect" aria-haspopup="dialog" aria-label="Choose receiving currency"><span class="currencySymbol" id="toSymbol">د.أ</span><span id="toCode">JOD</span><span class="chevron">⌄</span></button>
          </div>
          <p class="fieldHelp" id="toName">{{ __('Jordanian Dinar') }}</p>
        </div>
      </div>
      <div class="converterBottom">
        <div class="exchangeInfo"><div class="exchangeRate" id="exchangeRate">{{ __('Waiting for exchange rates…') }}</div><div class="exchangeMeta" id="exchangeMeta">{{ __('Rates update daily on the free API plan.') }}</div></div>
        <div class="converterActions"><button id="refreshRates" type="button" class="refreshButton" title="Refresh rates">{{ __('↻ Refresh') }}</button>
        </div>
      </div>
      <div class="noticeLine" id="converterNotice" role="status" aria-live="polite">{{ __('We keep the Jordanian dinar on one side of every conversion.') }}</div>
      </div>
  </section>

  <section class="introSection" aria-labelledby="storyTitle">
    <div class="introText">
      <span class="museumEyebrow">{{ __('MORE THAN JUST MONEY') }}</span>
      <h2 id="storyTitle">{{ __('The story of a nation,') }}<br><span>{{ __('one note at a time.') }}</span></h2>
      <p>{{ __('From the Palestine pound once used in Transjordan, to the first Jordanian dinars and today’s fifth banknote issue, each design reflects a chapter of the Kingdom’s history.') }}</p>
      <a href="https://www.cbj.gov.jo/EN/Pages/Introductions" target="_blank" rel="noopener noreferrer" class="textLink">{{ __('Explore the Central Bank of Jordan’s history') }} <span aria-hidden="true">↗</span></a>
    </div>
    <div class="factGrid">
      <div class="factItem"><strong>1927</strong><span>{{ __('Palestine pound era') }}</span></div>
      <div class="factItem"><strong>1950</strong><span>{{ __('Jordanian dinar introduced') }}</span></div>
      <div class="factItem"><strong>1965</strong><span>{{ __('Central Bank banknotes') }}</span></div>
      <div class="factItem"><strong>2022–23</strong><span>{{ __('Fifth banknote issue') }}</span></div>
    </div>
  </section>

  <section class="museumSection" id="currencyMuseum" aria-labelledby="museumTitle">
    <div class="museumHeading">
      <span class="museumEyebrow">{{ __('THE CURRENCY ARCHIVE') }}</span>
      <h2 id="museumTitle">{{ __('Jordan’s Money') }} <span>{{ __('Museum') }}</span></h2>
      <p>{{ __('Explore 70 photographed currency issues. Pick a piece, rotate it freely, and uncover its place in history.') }}</p>
    </div>
    <div class="museumTabs" role="tablist" aria-label="Currency collections">
      <button class="museumTab activeMuseumTab" type="button" role="tab" aria-selected="true" data-group="current">{{ __('Fifth issue') }} <span>2022–2023</span></button>
      <button class="museumTab" type="button" role="tab" aria-selected="false" data-group="notes">{{ __('Historic banknotes') }}</button>
      <button class="museumTab" type="button" role="tab" aria-selected="false" data-group="coins">{{ __('Jordanian coins') }}</button>
      <button class="museumTab" type="button" role="tab" aria-selected="false" data-group="palestine">{{ __('Before the dinar') }}</button>
    </div>
    <div class="museumWorkspace">
      <aside class="collectionPane" aria-label="Available currency pieces">
        <div class="collectionPaneTop"><div><h3 id="collectionTitle">{{ __('The fifth issue') }}</h3><p id="collectionSubtitle">{{ __('Modern Jordanian banknotes') }}</p></div><span class="collectionCount" id="collectionCount">05</span></div>
        <div class="collectionSearch"><svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 5 5"/></svg><input type="search" id="collectionSearchInput" placeholder="{{ __('Search value or year…') }}" aria-label="{{ __('Search currency collection') }}"></div>
        <div class="currencyGrid" id="currencyGrid" aria-live="polite"></div>
      </aside>
      <div class="exhibitPane">
        <div class="exhibitTop"><div><span class="exhibitCategory" id="exhibitCategory">{{ __('FIFTH ISSUE · BANKNOTE') }}</span><h3 id="exhibitTitle">{{ __('One Jordanian Dinar') }}</h3><p id="exhibitYear">{{ __('2022 issue') }}</p></div><span class="threeDBadge"><span></span> {{ __('INTERACTIVE 3D') }}</span></div>
        <div class="exhibitStage" id="exhibitStage" tabindex="0" aria-label="3D currency view. Drag to rotate, use arrows or buttons to turn." role="group">
          <div class="stageHalo"></div><div class="stageGrid"></div>
          <div class="currency3DRoot" id="currency3DRoot"><div class="currency3D" id="currency3D"><div class="faceSide frontSide"><img id="currencyFront" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar2022.png') }}" alt="{{ __('Front of a one dinar banknote') }}"></div><div class="faceSide backSide"><img id="currencyBack" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar2022.png') }}" alt="{{ __('Back of a one dinar banknote') }}"></div><div class="currencyRim" id="currencyRim"></div></div></div>
          <div class="dragHint" id="dragHint">{{ __('✥ CLICK & DRAG TO ROTATE 360°') }}</div>
        </div>
        <div class="exhibitControls"><div class="turnControls"><button type="button" id="showFront" class="activeTurn">{{ __('Front') }}</button><button type="button" id="showBack">{{ __('Back') }}</button><button type="button" id="resetRotation" title="{{ __('Reset rotation') }}" aria-label="{{ __('Reset rotation') }}">⟲</button></div><div class="secondaryControls"><button type="button" id="turnLeft" aria-label="{{ __('Rotate left') }}">←</button><button type="button" id="turnRight" aria-label="{{ __('Rotate right') }}">→</button><button type="button" class="storyButton" id="openStory">{{ __('Discover its history ↗') }}</button></div></div>
        <div class="exhibitStory"><div><span class="storyMiniLabel">{{ __('THE STORY BEHIND THE CURRENCY') }}</span><h4 id="exhibitStoryTitle">{{ __('A new chapter for Jordan’s dinar') }}</h4></div><p id="exhibitStoryText">{{ __('Issued as part of Jordan’s fifth series of banknotes.') }}</p></div>
      </div>
    </div>
    <p class="archiveFootnote">{{ __('Archive labels follow the years printed in the supplied image filenames. Historical issue dates, imagery, and current legal-tender status should be verified before treating individual pieces as authoritative catalog records.') }} <a href="https://www.cbj.gov.jo/EN/List/The_Fifth_Issue" target="_blank" rel="noopener noreferrer">{{ __('Central Bank of Jordan ↗') }}</a></p>
  </section>

  <section class="timelineSection" aria-labelledby="timelineTitle">
    <div class="timelineIntro"><span class="museumEyebrow">{{ __('MILESTONES THAT MATTER') }}</span><h2 id="timelineTitle">{{ __('A brief history') }}<br><span>{{ __('of Jordanian money.') }}</span></h2><p>{{ __('Discover the key transitions in the Kingdom’s currency story.') }}</p></div>
    <div class="timelineItems">
      <article class="timelineItem"><span class="timelineYear">1927–1950</span><div><h3>{{ __('The Palestine pound') }}</h3><p>{{ __('Issued by the Palestine Currency Board, it was used in Palestine and Transjordan before Jordan established its own currency.') }}</p></div></article>
      <article class="timelineItem"><span class="timelineYear">1949–1950</span><div><h3>{{ __('A national currency is born') }}</h3><p>{{ __('The Jordanian Currency Law of 1949 established the Jordan Currency Board. The dinar entered circulation on 1 July 1950.') }}</p></div></article>
      <article class="timelineItem"><span class="timelineYear">1965</span><div><h3>{{ __('A new central bank era') }}</h3><p>{{ __('The Central Bank of Jordan’s first banknotes entered circulation, marking a new phase in national currency issuance.') }}</p></div></article>
      <article class="timelineItem"><span class="timelineYear">2022–2023</span><div><h3>{{ __('The fifth issue') }}</h3><p>{{ __('The newest banknote series introduced updated security features and improved tactile identification for people with visual impairments.') }}</p></div></article>
    </div>
    <a href="https://www.cbj.gov.jo/EN/Pages/Introductions" class="timelineSource" target="_blank" rel="noopener noreferrer">{{ __('Source: Central Bank of Jordan ↗') }}</a>
  </section>
</main>

<dialog class="currencyPicker" id="currencyPicker" aria-labelledby="pickerTitle"><div class="pickerHeader"><div><span class="museumEyebrow">{{ __('SELECT CURRENCY') }}</span><h2 id="pickerTitle">{{ __('Choose a currency') }}</h2></div><button type="button" id="closePicker" aria-label="{{ __('Close currency selector') }}">✕</button></div><div class="pickerSearch"><input type="search" id="pickerSearch" placeholder="{{ __('Search currency code or name…') }}" autocomplete="off" aria-label="{{ __('Search currencies') }}"></div><div class="pickerList" id="pickerList"></div><p class="pickerFoot">{{ __('Currencies are supplied by ExchangeRate-API. Jordanian dinar stays on one side.') }}</p></dialog>
<dialog class="storyDialog" id="storyDialog" aria-labelledby="dialogTitle"><button type="button" class="closeStory" id="closeStory" aria-label="{{ __('Close history') }}"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;flex-shrink:0;pointer-events:none"><path d="M6 6l12 12M18 6L6 18"/></svg></button><div class="dialogVisual"><img decoding="async" id="dialogImage" src="" alt="{{ __('Selected historic currency') }}" loading="lazy"></div><div class="dialogText"><span class="museumEyebrow" id="dialogKicker">{{ __('THE STORY OF OUR MONEY') }}</span><h2 id="dialogTitle">{{ __('Currency history') }}</h2><div class="dialogFacts"><div><span>{{ __('Currency') }}</span><strong id="dialogCurrency">{{ __('Jordanian Dinar') }}</strong></div><div><span>{{ __('Year on catalog image') }}</span><strong id="dialogYear">2022</strong></div><div><span>{{ __('Category') }}</span><strong id="dialogType">{{ __('Banknote') }}</strong></div></div><p id="dialogStory"></p><a href="https://www.cbj.gov.jo/EN/Pages/Introductions" target="_blank" rel="noopener noreferrer" class="textLink" id="dialogSource">{{ __('Read official currency history ↗') }}</a></div></dialog>
@endsection
