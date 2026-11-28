@extends('public.layout')
@section('title', 'Currency Converter & Currency Museum | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/currencyConverter/currencyConverter.css">
<script src="/visit-jordan/pages/currencyConverter/currencyConverter.js" defer></script>
@endsection
@section('content')
<main>
  <section class="currencyHero" aria-labelledby="heroTitle">
    <div class="heroDecoration decoOne"></div><div class="heroDecoration decoTwo"></div>
    <div class="currencyHeroInner">
      <div class="heroCopy">
        <span class="museumEyebrow heroEyebrow">
    <span class="tinyLine"></span>
    JORDAN'S CURRENCY & MONETARY HERITAGE
</span>

<h1 id="heroTitle">
    Discover the Story<br>
    Behind the <em>Jordanian Dinar.</em>
</h1>

<p>
    Convert global currencies into Jordanian dinars
    and explore the banknotes and coins that tell
    the story of Jordan's monetary history.
</p>

<div class="heroPills">
    <span>Live Exchange Rates</span>
    <span>Historic Banknotes & Coins</span>
    <span>Interactive Currency Museum</span>
</div>
      </div>
      <div class="heroNotes" aria-hidden="true">
        <div class="heroBanknote heroBanknoteBack"><img src="/visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceTwentyDinars2023.png" alt=""></div>
        <div class="heroBanknote heroBanknoteFront"><img src="/visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceFiftyDinars2023.png" alt=""></div>
        
    </div>
  </section>

  <section class="converterSection" id="currencyConverter" aria-labelledby="converterTitle">
    <div class="converterCard">
      <div class="converterTop">
        <div>
          <span class="museumEyebrow">THE CONVERTER</span>
          <h2 id="converterTitle">Currency <span>Converter</span></h2>
          <p>See what your money is worth in Jordanian dinars.</p>
        </div>
        <div class="rateStatus" id="rateStatus"><span class="statusDot"></span><span id="rateStatusText">Connecting to exchange rates…</span></div>
      </div>
      <div class="converterBody">
        <div class="convertField">
          <label for="fromAmount">You send</label>
          <div class="inputCombo">
            <input id="fromAmount" type="number" min="0" step="any" value="100" inputmode="decimal" aria-label="Amount to convert">
            <button class="currencySelectTrigger" type="button" id="fromSelect" aria-haspopup="dialog" aria-label="Choose sending currency"><span class="currencySymbol" id="fromSymbol">$</span><span id="fromCode">USD</span><span class="chevron">⌄</span></button>
          </div>
          <p class="fieldHelp" id="fromName">US Dollar</p>
        </div>
        <button class="swapButton" id="swapButton" type="button" aria-label="Swap currencies" title="Swap currencies"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h14m-4-4 4 4-4 4M17 17H3m4-4-4 4 4 4"/></svg></button>
        <div class="convertField">
          <label for="toAmount">You receive</label>
          <div class="inputCombo receiveCombo">
            <input id="toAmount" type="text" value="—" aria-label="Converted amount" readonly>
            <button class="currencySelectTrigger" type="button" id="toSelect" aria-haspopup="dialog" aria-label="Choose receiving currency"><span class="currencySymbol" id="toSymbol">د.أ</span><span id="toCode">JOD</span><span class="chevron">⌄</span></button>
          </div>
          <p class="fieldHelp" id="toName">Jordanian Dinar</p>
        </div>
      </div>
      <div class="converterBottom">
        <div class="exchangeInfo"><div class="exchangeRate" id="exchangeRate">Waiting for exchange rates…</div><div class="exchangeMeta" id="exchangeMeta">Rates update daily on the free API plan.</div></div>
        <div class="converterActions"><button id="refreshRates" type="button" class="refreshButton" title="Refresh rates">↻ &nbsp;Refresh</button>
        </div>
      </div>
      <div class="noticeLine" id="converterNotice" role="status" aria-live="polite">We keep the Jordanian dinar on one side of every conversion.</div>
      <div class="apiSetup" id="apiSetup" hidden>
        <div><strong>Local testing connection</strong><p>Paste your ExchangeRate-API key for a temporary browser-only test, or configure the included PHP proxy for deployment. Your key isn't stored in the page.</p></div>
        <div class="apiSetupControls"><input id="testApiKey" type="password" autocomplete="off" placeholder="ExchangeRate-API key" aria-label="Temporary API key"><button type="button" id="saveApiKey">Connect</button><button type="button" id="closeApiSetup" aria-label="Close">✕</button></div>
      </div>
    </div>
  </section>

  <section class="introSection" aria-labelledby="storyTitle">
    <div class="introText">
      <span class="museumEyebrow">MORE THAN JUST MONEY</span>
      <h2 id="storyTitle">The story of a nation,<br><span>one note at a time.</span></h2>
      <p>From the Palestine pound once used in Transjordan, to the first Jordanian dinars and today’s fifth banknote issue, each design reflects a chapter of the Kingdom’s history.</p>
      <a href="https://www.cbj.gov.jo/EN/Pages/Introductions" target="_blank" rel="noopener noreferrer" class="textLink">Explore the Central Bank of Jordan’s history <span aria-hidden="true">↗</span></a>
    </div>
    <div class="factGrid">
      <div class="factItem"><strong>1927</strong><span>Palestine pound era</span></div>
      <div class="factItem"><strong>1950</strong><span>Jordanian dinar introduced</span></div>
      <div class="factItem"><strong>1965</strong><span>Central Bank banknotes</span></div>
      <div class="factItem"><strong>2022–23</strong><span>Fifth banknote issue</span></div>
    </div>
  </section>

  <section class="museumSection" id="currencyMuseum" aria-labelledby="museumTitle">
    <div class="museumHeading">
      <span class="museumEyebrow">THE CURRENCY ARCHIVE</span>
      <h2 id="museumTitle">Jordan’s Money <span>Museum</span></h2>
      <p>Explore 70 photographed currency issues. Pick a piece, rotate it freely, and uncover its place in history.</p>
    </div>
    <div class="museumTabs" role="tablist" aria-label="Currency collections">
      <button class="museumTab activeMuseumTab" type="button" role="tab" aria-selected="true" data-group="current">Fifth issue <span>2022–2023</span></button>
      <button class="museumTab" type="button" role="tab" aria-selected="false" data-group="notes">Historic banknotes</button>
      <button class="museumTab" type="button" role="tab" aria-selected="false" data-group="coins">Jordanian coins</button>
      <button class="museumTab" type="button" role="tab" aria-selected="false" data-group="palestine">Before the dinar</button>
    </div>
    <div class="museumWorkspace">
      <aside class="collectionPane" aria-label="Available currency pieces">
        <div class="collectionPaneTop"><div><h3 id="collectionTitle">The fifth issue</h3><p id="collectionSubtitle">Modern Jordanian banknotes</p></div><span class="collectionCount" id="collectionCount">05</span></div>
        <div class="collectionSearch"><svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 5 5"/></svg><input type="search" id="collectionSearchInput" placeholder="Search value or year…" aria-label="Search currency collection"></div>
        <div class="currencyGrid" id="currencyGrid" aria-live="polite"></div>
      </aside>
      <div class="exhibitPane">
        <div class="exhibitTop"><div><span class="exhibitCategory" id="exhibitCategory">FIFTH ISSUE · BANKNOTE</span><h3 id="exhibitTitle">One Jordanian Dinar</h3><p id="exhibitYear">2022 issue</p></div><span class="threeDBadge"><span></span> INTERACTIVE 3D</span></div>
        <div class="exhibitStage" id="exhibitStage" tabindex="0" aria-label="3D currency view. Drag to rotate, use arrows or buttons to turn." role="group">
          <div class="stageHalo"></div><div class="stageGrid"></div>
          <div class="currency3DRoot" id="currency3DRoot"><div class="currency3D" id="currency3D"><div class="faceSide frontSide"><img id="currencyFront" src="/visit-jordan/pages/currencyConverter/imageCurrencyConverter/faceOneDinar2022.png" alt="Front of a one dinar banknote"></div><div class="faceSide backSide"><img id="currencyBack" src="/visit-jordan/pages/currencyConverter/imageCurrencyConverter/BackOneDinar2022.png" alt="Back of a one dinar banknote"></div><div class="currencyRim" id="currencyRim"></div></div></div>
          <div class="dragHint" id="dragHint">✥ &nbsp; CLICK &amp; DRAG TO ROTATE 360°</div>
        </div>
        <div class="exhibitControls"><div class="turnControls"><button type="button" id="showFront" class="activeTurn">Front</button><button type="button" id="showBack">Back</button><button type="button" id="resetRotation" title="Reset rotation" aria-label="Reset rotation">⟲</button></div><div class="secondaryControls"><button type="button" id="turnLeft" aria-label="Rotate left">←</button><button type="button" id="turnRight" aria-label="Rotate right">→</button><button type="button" class="storyButton" id="openStory">Discover its history ↗</button></div></div>
        <div class="exhibitStory"><div><span class="storyMiniLabel">THE STORY BEHIND THE CURRENCY</span><h4 id="exhibitStoryTitle">A new chapter for Jordan’s dinar</h4></div><p id="exhibitStoryText">Issued as part of Jordan’s fifth series of banknotes.</p></div>
      </div>
    </div>
    <p class="archiveFootnote">Archive labels follow the years printed in the supplied image filenames. Historical issue dates, imagery, and current legal-tender status should be verified before treating individual pieces as authoritative catalog records. <a href="https://www.cbj.gov.jo/EN/List/The_Fifth_Issue" target="_blank" rel="noopener noreferrer">Central Bank of Jordan ↗</a></p>
  </section>

  <section class="timelineSection" aria-labelledby="timelineTitle">
    <div class="timelineIntro"><span class="museumEyebrow">MILESTONES THAT MATTER</span><h2 id="timelineTitle">A brief history<br><span>of Jordanian money.</span></h2><p>Discover the key transitions in the Kingdom’s currency story.</p></div>
    <div class="timelineItems">
      <article class="timelineItem"><span class="timelineYear">1927–1950</span><div><h3>The Palestine pound</h3><p>Issued by the Palestine Currency Board, it was used in Palestine and Transjordan before Jordan established its own currency.</p></div></article>
      <article class="timelineItem"><span class="timelineYear">1949–1950</span><div><h3>A national currency is born</h3><p>The Jordanian Currency Law of 1949 established the Jordan Currency Board. The dinar entered circulation on 1 July 1950.</p></div></article>
      <article class="timelineItem"><span class="timelineYear">1965</span><div><h3>A new central bank era</h3><p>The Central Bank of Jordan’s first banknotes entered circulation, marking a new phase in national currency issuance.</p></div></article>
      <article class="timelineItem"><span class="timelineYear">2022–2023</span><div><h3>The fifth issue</h3><p>The newest banknote series introduced updated security features and improved tactile identification for people with visual impairments.</p></div></article>
    </div>
    <a href="https://www.cbj.gov.jo/EN/Pages/Introductions" class="timelineSource" target="_blank" rel="noopener noreferrer">Source: Central Bank of Jordan ↗</a>
  </section>
</main>

<dialog class="currencyPicker" id="currencyPicker" aria-labelledby="pickerTitle"><div class="pickerHeader"><div><span class="museumEyebrow">SELECT CURRENCY</span><h2 id="pickerTitle">Choose a currency</h2></div><button type="button" id="closePicker" aria-label="Close currency selector">✕</button></div><div class="pickerSearch"><input type="search" id="pickerSearch" placeholder="Search currency code or name…" autocomplete="off" aria-label="Search currencies"></div><div class="pickerList" id="pickerList"></div><p class="pickerFoot">Currencies are supplied by ExchangeRate-API. Jordanian dinar stays on one side.</p></dialog>
<dialog class="storyDialog" id="storyDialog" aria-labelledby="dialogTitle"><button type="button" class="closeStory" id="closeStory" aria-label="Close history">✕</button><div class="dialogVisual"><img id="dialogImage" src="" alt="Selected historic currency" loading="lazy"></div><div class="dialogText"><span class="museumEyebrow" id="dialogKicker">THE STORY OF OUR MONEY</span><h2 id="dialogTitle">Currency history</h2><div class="dialogFacts"><div><span>Currency</span><strong id="dialogCurrency">Jordanian Dinar</strong></div><div><span>Year on catalog image</span><strong id="dialogYear">2022</strong></div><div><span>Category</span><strong id="dialogType">Banknote</strong></div></div><p id="dialogStory"></p><a href="https://www.cbj.gov.jo/EN/Pages/Introductions" target="_blank" rel="noopener noreferrer" class="textLink" id="dialogSource">Read official currency history ↗</a></div></dialog>
@endsection
