@extends('public.layout')
@section('title', 'Our Cuisine | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/about/aboutCss/kitchen.css">
@endsection
@section('content')
<main class="kitchenPage" id="top">
  <section class="kitchenHero" aria-labelledby="kitchenHeroTitle">
    <img class="kitchenHeroImage" src="/visit-jordan/pages/about/aboutImage/kitchenImage/mansaf.png" alt="Traditional Jordanian mansaf served on a platter" fetchpriority="high" decoding="async">
    <div class="kitchenHeroShade"></div>
    <div class="kitchenHeroInner kitchenContainer">
      <span class="kitchenEyebrow kitchenEyebrowLight">THE FLAVORS OF JORDAN</span>
      <h1 id="kitchenHeroTitle">A Taste of <em>Jordan.</em></h1>
      <p>From a generous plate of mansaf to the sweetness of warm kunafa, discover the dishes, family traditions and flavours that bring people together.</p>
      <a class="kitchenHeroButton" href="#discoverFood">Explore Our Cuisine <span aria-hidden="true">↘</span></a>
    </div>
    <div class="kitchenHeroBottom"><span>FOOD · PEOPLE · TRADITION</span><span>SCROLL TO DISCOVER ↓</span></div>
  </section>
  <nav class="kitchenBreadcrumb kitchenContainer" aria-label="Breadcrumb"><a href="/">Home</a><span>/</span><span>About</span><span>/</span><strong>Our Cuisine</strong></nav>
  <section class="kitchenWelcome kitchenContainer" aria-labelledby="kitchenWelcomeTitle" id="discoverFood">
    <span class="kitchenEyebrow">MORE THAN A MEAL</span>
    <h2 id="kitchenWelcomeTitle">Every dish tells <em>a story.</em></h2>
    <p>Jordanian food celebrates family, hospitality and recipes passed between generations. Choose a category to discover its flavours. Select any photo to find a cooking demonstration on YouTube.</p>
    <div class="kitchenMiniStats"><span><b>28</b> Savory favorites</span><i aria-hidden="true"></i><span><b>10</b> Sweet treats</span><i aria-hidden="true"></i><span><b>38</b> Food stories</span></div>
  </section>
  <section class="kitchenDirectory kitchenContainer" aria-label="Explore savory dishes and sweets">
    <input class="kitchenRadio" type="radio" name="kitchenCategory" id="showSavory" checked>
    <input class="kitchenRadio" type="radio" name="kitchenCategory" id="showSweet">
    <div class="kitchenTabs" role="group" aria-label="Cuisine category">
      <label for="showSavory"><span class="tabIcon" aria-hidden="true">♨</span><span>Savory Dishes</span><small>28 recipes</small></label>
      <label for="showSweet"><span class="tabIcon" aria-hidden="true">✿</span><span>Traditional Sweets</span><small>10 recipes</small></label>
    </div>
    <div class="kitchenPanels">
      <div class="kitchenPanel savoryPanel" id="savoryDishes">
        <div class="kitchenPanelHeading"><span class="kitchenEyebrow">FROM THE FAMILY TABLE</span><h2>Savory <em>Favorites.</em></h2><p>Hearty classics, breakfast staples, grills, fresh sides and countryside recipes.</p></div>
        <div class="foodCollection"><section class="foodStory" aria-labelledby="savory-mansaf">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/watch?v=KPVhd5S8AXA" target="_blank" rel="noopener noreferrer" aria-label="Watch the cooking video for Mansaf on YouTube" title="Watch the cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/mansaf.png" alt="Mansaf — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">01 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-mansaf">Mansaf</h3>
        <p class="foodIntro">Jordan’s signature celebration dish brings lamb, rice and a rich jameed yogurt sauce together over thin shrak bread. It is closely connected with hospitality and large family gatherings.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Lamb</span><span>jameed (dried yogurt)</span><span>rice</span><span>shrak bread</span><span>ghee</span><span>almonds</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Bedouin heritage</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/watch?v=KPVhd5S8AXA" target="_blank" rel="noopener noreferrer">Watch the cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-makmoura">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/watch?v=PTCEKrUPGLI" target="_blank" rel="noopener noreferrer" aria-label="Watch the cooking video for Makmoura on YouTube" title="Watch the cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/makmoura.png" alt="Makmoura — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">02 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-makmoura">Makmoura</h3>
        <p class="foodIntro">A slow-baked dish of layered whole-wheat dough, chicken, onions and olive oil. Families often prepare it for gatherings and special occasions.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Chicken</span><span>wheat flour</span><span>onions</span><span>olive oil</span><span>sumac and spices</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Northern Jordan · Especially Irbid</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/watch?v=PTCEKrUPGLI" target="_blank" rel="noopener noreferrer">Watch the cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-rashouf">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%B1%D8%B4%D9%88%D9%81+%D8%A7%D9%84%D8%A3%D8%B1%D8%AF%D9%86%D9%8A&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Rashouf on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/rashouf.png" alt="Rashouf — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">03 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-rashouf">Rashouf</h3>
        <p class="foodIntro">This comforting countryside soup combines lentils and cracked wheat with tangy fermented yogurt. It is especially welcome during colder months.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Lentils</span><span>cracked wheat</span><span>yogurt or jameed</span><span>onions</span><span>ghee</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Jordanian countryside and Badia</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%B1%D8%B4%D9%88%D9%81+%D8%A7%D9%84%D8%A3%D8%B1%D8%AF%D9%86%D9%8A&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-zarb">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%B2%D8%B1%D8%A8+%D8%A7%D9%84%D8%A8%D8%AF%D9%88%D9%8A+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Zarb on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/zarb.png" alt="Zarb — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">04 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-zarb">Zarb</h3>
        <p class="foodIntro">Meat and vegetables are slowly cooked in a traditional underground pit, taking on a distinctive smoky flavour. The meal is a highlight of desert hospitality.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Lamb or chicken</span><span>potatoes</span><span>carrots</span><span>onions and mixed spices</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Southern Badia · Wadi Rum</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%B2%D8%B1%D8%A8+%D8%A7%D9%84%D8%A8%D8%AF%D9%88%D9%8A+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-mujallala">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%85%D8%AC%D9%84%D9%84%D8%A9+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Mujallala on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/mujallala.png" alt="Mujallala — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">05 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-mujallala">Mujallala</h3>
        <p class="foodIntro">A rustic bread-and-yogurt dish with regional household variations. It reflects the way families transformed simple ingredients into a filling shared meal.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Flatbread</span><span>yogurt or jameed</span><span>onions</span><span>ghee</span><span>regional seasonings</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Jordanian rural cooking · Recipes vary</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%85%D8%AC%D9%84%D9%84%D8%A9+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-galayetBandora">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%82%D9%84%D8%A7%D9%8A%D8%A9+%D8%A8%D9%86%D8%AF%D9%88%D8%B1%D8%A9+%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Galayet Bandora on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/galayetBandora.png" alt="Galayet Bandora — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">06 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-galayetBandora">Galayet Bandora</h3>
        <p class="foodIntro">A beloved skillet of juicy tomatoes cooked with olive oil, garlic and peppers. Served warm with bread, it is a simple everyday favourite.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Tomatoes</span><span>olive oil</span><span>garlic</span><span>green peppers</span><span>salt</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Throughout Jordan</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%82%D9%84%D8%A7%D9%8A%D8%A9+%D8%A8%D9%86%D8%AF%D9%88%D8%B1%D8%A9+%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-foul">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%81%D9%88%D9%84+%D8%A7%D9%84%D9%85%D8%AF%D9%85%D8%B3+%D8%A7%D9%84%D8%A3%D8%B1%D8%AF%D9%86%D9%8A&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Foul Medames on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/foul.png" alt="Foul Medames — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">07 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-foul">Foul Medames</h3>
        <p class="foodIntro">Slow-cooked fava beans dressed with olive oil, lemon and cumin are a staple of Jordanian breakfasts and shared morning tables.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Fava beans</span><span>lemon juice</span><span>olive oil</span><span>garlic</span><span>cumin</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Breakfast culture</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%81%D9%88%D9%84+%D8%A7%D9%84%D9%85%D8%AF%D9%85%D8%B3+%D8%A7%D9%84%D8%A3%D8%B1%D8%AF%D9%86%D9%8A&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-falafel">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%81%D9%84%D8%A7%D9%81%D9%84+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Falafel on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/falafel.png" alt="Falafel — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">08 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-falafel">Falafel</h3>
        <p class="foodIntro">Crisp herb-scented fritters are a street-food classic, especially alongside hummus, fresh vegetables and warm pita.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Chickpeas</span><span>parsley</span><span>coriander</span><span>garlic</span><span>spices</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Popular in Amman</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%81%D9%84%D8%A7%D9%81%D9%84+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-arayes">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B9%D8%B1%D8%A7%D9%8A%D8%B3+%D8%A7%D9%84%D9%84%D8%AD%D9%85+%D8%A8%D8%A7%D9%84%D9%81%D8%B1%D9%86&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Arayes on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/arayes.png" alt="Arayes — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">09 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-arayes">Arayes</h3>
        <p class="foodIntro">Pita bread filled with seasoned minced meat is grilled or baked until crisp outside and tender inside.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Pita bread</span><span>minced meat</span><span>onion</span><span>parsley and spices</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Levantine favourite</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B9%D8%B1%D8%A7%D9%8A%D8%B3+%D8%A7%D9%84%D9%84%D8%AD%D9%85+%D8%A8%D8%A7%D9%84%D9%81%D8%B1%D9%86&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-koftaTomato">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%83%D9%81%D8%AA%D8%A9+%D8%A8%D8%A7%D9%84%D8%A8%D9%86%D8%AF%D9%88%D8%B1%D8%A9+%D8%A7%D9%84%D8%A3%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Kofta in Tomato Sauce on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/koftaTomato.png" alt="Kofta in Tomato Sauce — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">10 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-koftaTomato">Kofta in Tomato Sauce</h3>
        <p class="foodIntro">Seasoned minced-meat kofta is baked with tomato sauce and vegetables for a rich, comforting family meal.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Minced meat</span><span>tomatoes</span><span>onions</span><span>parsley</span><span>spices</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Home kitchens across Jordan</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%83%D9%81%D8%AA%D8%A9+%D8%A8%D8%A7%D9%84%D8%A8%D9%86%D8%AF%D9%88%D8%B1%D8%A9+%D8%A7%D9%84%D8%A3%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-koftaTahini">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%83%D9%81%D8%AA%D8%A9+%D8%A8%D8%A7%D9%84%D8%B7%D8%AD%D9%8A%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Kofta with Tahini on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/koftaTahini.png" alt="Kofta with Tahini — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">11 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-koftaTahini">Kofta with Tahini</h3>
        <p class="foodIntro">Tender kofta bakes in a lemony tahini sauce, often alongside potatoes. The result is creamy, savoury and satisfying.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Minced meat</span><span>tahini</span><span>lemon</span><span>potatoes</span><span>onions</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Levantine home cooking</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%83%D9%81%D8%AA%D8%A9+%D8%A8%D8%A7%D9%84%D8%B7%D8%AD%D9%8A%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-grilledChicken">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%AF%D8%AC%D8%A7%D8%AC+%D8%A7%D9%84%D9%85%D8%B4%D9%88%D9%8A+%D8%B9%D9%84%D9%89+%D8%A7%D9%84%D9%81%D8%AD%D9%85&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Grilled Chicken on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/grilledChicken.png" alt="Grilled Chicken — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">12 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-grilledChicken">Grilled Chicken</h3>
        <p class="foodIntro">Marinated chicken charred over hot coals is a staple of family gatherings, weekend outings and local grill restaurants.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Chicken</span><span>olive oil</span><span>lemon</span><span>garlic</span><span>spices</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Throughout Jordan</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%AF%D8%AC%D8%A7%D8%AC+%D8%A7%D9%84%D9%85%D8%B4%D9%88%D9%8A+%D8%B9%D9%84%D9%89+%D8%A7%D9%84%D9%81%D8%AD%D9%85&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-meatGrills">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%85%D8%B4%D8%A7%D9%88%D9%8A+%D8%A7%D9%84%D9%85%D8%B4%D9%83%D9%84%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Mixed Grills on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/meatGrills.png" alt="Mixed Grills — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">13 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-meatGrills">Mixed Grills</h3>
        <p class="foodIntro">A generous platter of kebabs, kofta and grilled meats, typically paired with flatbread, fresh vegetables and dips.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Lamb or beef</span><span>parsley</span><span>onions</span><span>sumac</span><span>spices</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Grill restaurants</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%85%D8%B4%D8%A7%D9%88%D9%8A+%D8%A7%D9%84%D9%85%D8%B4%D9%83%D9%84%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-shishTawook">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B4%D9%8A%D8%B4+%D8%B7%D8%A7%D9%88%D9%88%D9%82+%D8%B9%D9%84%D9%89+%D8%A7%D9%84%D9%81%D8%AD%D9%85&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Shish Tawook on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/shishTawook.png" alt="Shish Tawook — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">14 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-shishTawook">Shish Tawook</h3>
        <p class="foodIntro">Chicken skewers are marinated in yogurt, lemon and garlic, then grilled until golden and aromatic.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Chicken</span><span>yogurt</span><span>lemon</span><span>garlic</span><span>paprika</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Popular Levantine dish</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B4%D9%8A%D8%B4+%D8%B7%D8%A7%D9%88%D9%88%D9%82+%D8%B9%D9%84%D9%89+%D8%A7%D9%84%D9%81%D8%AD%D9%85&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-sayadieh">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B5%D9%8A%D8%A7%D8%AF%D9%8A%D8%A9+%D8%A7%D9%84%D8%B3%D9%85%D9%83+%D8%A8%D8%A7%D9%84%D8%B1%D8%B2&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Sayadieh on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/sayadieh.png" alt="Sayadieh — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">15 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-sayadieh">Sayadieh</h3>
        <p class="foodIntro">Fragrant fish and spiced rice meet caramelised onions in a coastal favourite, often served with tahini sauce.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Fish</span><span>rice</span><span>onions</span><span>cumin</span><span>coriander</span><span>nuts</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Aqaba · Red Sea coastline</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B5%D9%8A%D8%A7%D8%AF%D9%8A%D8%A9+%D8%A7%D9%84%D8%B3%D9%85%D9%83+%D8%A8%D8%A7%D9%84%D8%B1%D8%B2&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-mujaddara">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%85%D8%AC%D8%AF%D8%B1%D8%A9+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Mujaddara on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/mujaddara.png" alt="Mujaddara — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">16 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-mujaddara">Mujaddara</h3>
        <p class="foodIntro">A comforting combination of lentils and rice or bulgur, crowned with sweet caramelised onions. It is enjoyed across the Levant.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Brown lentils</span><span>rice or bulgur</span><span>onions</span><span>olive oil</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Throughout Jordan · Shared Levantine tradition</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%85%D8%AC%D8%AF%D8%B1%D8%A9+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-hummusFatteh">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%81%D8%AA%D8%A9+%D8%AD%D9%85%D8%B5&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Hummus Fatteh on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/hummusFatteh.png" alt="Hummus Fatteh — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">17 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-hummusFatteh">Hummus Fatteh</h3>
        <p class="foodIntro">Warm chickpeas and crisp bread are layered with a creamy yogurt and tahini dressing, then finished with nuts or ghee.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Chickpeas</span><span>toasted pita</span><span>yogurt</span><span>tahini</span><span>garlic</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Breakfast and mezze</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%81%D8%AA%D8%A9+%D8%AD%D9%85%D8%B5&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-hummus">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%AD%D9%85%D8%B5+%D8%A8%D8%A7%D9%84%D8%B7%D8%AD%D9%8A%D9%86%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Hummus on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/hummus.png" alt="Hummus — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">18 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-hummus">Hummus</h3>
        <p class="foodIntro">Silky chickpea and tahini dip is one of the most familiar foods on the Jordanian breakfast and mezze table.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Chickpeas</span><span>tahini</span><span>lemon</span><span>garlic</span><span>olive oil</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Shared Levantine favourite</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%AD%D9%85%D8%B5+%D8%A8%D8%A7%D9%84%D8%B7%D8%AD%D9%8A%D9%86%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-labneh">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%84%D8%A8%D9%86%D8%A9+%D8%A7%D9%84%D8%A8%D9%84%D8%AF%D9%8A%D8%A9+%D9%81%D9%8A+%D8%A7%D9%84%D8%A8%D9%8A%D8%AA&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Labneh on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/labneh.png" alt="Labneh — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">19 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-labneh">Labneh</h3>
        <p class="foodIntro">Thick strained yogurt is commonly served with olive oil, herbs and bread for a fresh, simple breakfast.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Strained yogurt</span><span>salt</span><span>olive oil</span><span>zaatar</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Breakfast staple</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%84%D8%A8%D9%86%D8%A9+%D8%A7%D9%84%D8%A8%D9%84%D8%AF%D9%8A%D8%A9+%D9%81%D9%8A+%D8%A7%D9%84%D8%A8%D9%8A%D8%AA&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-arabicSalad">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%B3%D9%84%D8%B7%D8%A9+%D8%A7%D9%84%D8%B9%D8%B1%D8%A8%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Arabic Salad on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/arabicSalad.png" alt="Arabic Salad — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">20 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-arabicSalad">Arabic Salad</h3>
        <p class="foodIntro">Chopped vegetables tossed with lemon and olive oil add freshness beside rice dishes, grills and hearty stews.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Tomatoes</span><span>cucumber</span><span>parsley</span><span>lemon</span><span>olive oil</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%B3%D9%84%D8%B7%D8%A9+%D8%A7%D9%84%D8%B9%D8%B1%D8%A8%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-tabbouleh">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%AA%D8%A8%D9%88%D9%84%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Tabbouleh on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/tabbouleh.png" alt="Tabbouleh — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">21 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-tabbouleh">Tabbouleh</h3>
        <p class="foodIntro">A parsley-forward salad with bulgur, tomato, mint and lemon that brings brightness to the table.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Parsley</span><span>bulgur</span><span>tomatoes</span><span>mint</span><span>lemon</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Shared Levantine dish</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%AA%D8%A8%D9%88%D9%84%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-parsleyTahiniSalad">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B3%D9%84%D8%B7%D8%A9+%D8%A7%D9%84%D8%B7%D8%AD%D9%8A%D9%86%D9%8A%D8%A9+%D8%A8%D8%A7%D9%84%D8%A8%D9%82%D8%AF%D9%88%D9%86%D8%B3&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Parsley &amp; Tahini Salad on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/parsleyTahiniSalad.png" alt="Parsley &amp; Tahini Salad — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">22 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-parsleyTahiniSalad">Parsley &amp; Tahini Salad</h3>
        <p class="foodIntro">A bright, creamy side dish with chopped parsley and citrusy tahini sauce, especially good with grilled fish and meat.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Parsley</span><span>tahini</span><span>lemon</span><span>garlic</span><span>water</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Common side dish</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B3%D9%84%D8%B7%D8%A9+%D8%A7%D9%84%D8%B7%D8%AD%D9%8A%D9%86%D9%8A%D8%A9+%D8%A8%D8%A7%D9%84%D8%A8%D9%82%D8%AF%D9%88%D9%86%D8%B3&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-manakeesh">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%85%D9%86%D8%A7%D9%82%D9%8A%D8%B4+%D8%A7%D9%84%D8%B2%D8%B9%D8%AA%D8%B1&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Manakeesh on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/manakeesh.png" alt="Manakeesh — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">23 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-manakeesh">Manakeesh</h3>
        <p class="foodIntro">Fresh flatbreads baked with zaatar, olive oil or cheese are beloved breakfast and bakery favourites.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Bread dough</span><span>zaatar</span><span>olive oil or cheese</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Jordanian bakeries · Shared Levantine tradition</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%85%D9%86%D8%A7%D9%82%D9%8A%D8%B4+%D8%A7%D9%84%D8%B2%D8%B9%D8%AA%D8%B1&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-tannourBread">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%AE%D8%A8%D8%B2+%D8%A7%D9%84%D8%AA%D9%86%D9%88%D8%B1+%D8%A7%D9%84%D8%A8%D9%84%D8%AF%D9%8A&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Tannour Bread on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/tannourBread.png" alt="Tannour Bread — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">24 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-tannourBread">Tannour Bread</h3>
        <p class="foodIntro">Soft rounds of dough baked against the hot wall of a traditional tannour oven accompany many rural meals.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Wheat flour</span><span>water</span><span>salt</span><span>yeast or starter</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Jordanian villages and Badia</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%AE%D8%A8%D8%B2+%D8%A7%D9%84%D8%AA%D9%86%D9%88%D8%B1+%D8%A7%D9%84%D8%A8%D9%84%D8%AF%D9%8A&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-mixedPickles">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%85%D8%AE%D9%84%D9%84+%D8%A7%D9%84%D9%85%D8%B4%D9%83%D9%84&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Mixed Pickles on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/mixedPickles.png" alt="Mixed Pickles — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">25 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-mixedPickles">Mixed Pickles</h3>
        <p class="foodIntro">Colourful pickled vegetables are a tangy companion to sandwiches, falafel and grilled dishes.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Cucumber</span><span>turnip</span><span>carrot</span><span>cauliflower</span><span>brine</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Table accompaniments</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%85%D8%AE%D9%84%D9%84+%D8%A7%D9%84%D9%85%D8%B4%D9%83%D9%84&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-pickledTurnips">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%85%D8%AE%D9%84%D9%84+%D8%A7%D9%84%D9%84%D9%81%D8%AA+%D8%A7%D9%84%D9%88%D8%B1%D8%AF%D9%8A&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Pickled Turnips on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/pickledTurnips.png" alt="Pickled Turnips — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">26 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-pickledTurnips">Pickled Turnips</h3>
        <p class="foodIntro">Bright pink pickled turnip adds crunch and acidity, often served with falafel and shawarma sandwiches.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Turnips</span><span>beetroot</span><span>vinegar</span><span>salt</span><span>water</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Popular sandwich side</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%85%D8%AE%D9%84%D9%84+%D8%A7%D9%84%D9%84%D9%81%D8%AA+%D8%A7%D9%84%D9%88%D8%B1%D8%AF%D9%8A&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-pickledCucumbers">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%85%D8%AE%D9%84%D9%84+%D8%A7%D9%84%D8%AE%D9%8A%D8%A7%D8%B1&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Pickled Cucumbers on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/pickledCucumbers.png" alt="Pickled Cucumbers — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">27 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-pickledCucumbers">Pickled Cucumbers</h3>
        <p class="foodIntro">Small cucumbers preserved in a seasoned brine make a crisp, salty addition to everyday meals.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Cucumbers</span><span>salt</span><span>water</span><span>vinegar</span><span>garlic</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Table accompaniments</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%85%D8%AE%D9%84%D9%84+%D8%A7%D9%84%D8%AE%D9%8A%D8%A7%D8%B1&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="savory-mortadella">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B3%D9%86%D8%AF%D9%88%D9%8A%D8%B4+%D9%85%D8%B1%D8%AA%D8%AF%D9%8A%D9%84%D8%A7&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Mortadella Sandwich on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/mortadella.png" alt="Mortadella Sandwich — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">28 / 28 <span aria-hidden="true">·</span> SAVORY</p>
        <h3 id="savory-mortadella">Mortadella Sandwich</h3>
        <p class="foodIntro">A simple modern sandwich made with cold cuts and fresh bread. Unlike heritage dishes, it is part of contemporary everyday food choices.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Mortadella</span><span>bread</span><span>cheese or vegetables</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Everyday modern café and home food</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B3%D9%86%D8%AF%D9%88%D9%8A%D8%B4+%D9%85%D8%B1%D8%AA%D8%AF%D9%8A%D9%84%D8%A7&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section></div>
      </div>
      <div class="kitchenPanel sweetPanel" id="traditionalSweets">
        <div class="kitchenPanelHeading"><span class="kitchenEyebrow">SOMETHING SWEET</span><h2>Sweet <em>Traditions.</em></h2><p>Festive desserts, golden pastries and beloved treats enjoyed across Jordan.</p></div>
        <div class="foodCollection"><section class="foodStory" aria-labelledby="sweet-kunafa">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/watch?v=v0pNY8Yq4Po" target="_blank" rel="noopener noreferrer" aria-label="Watch the cooking video for Kunafa on YouTube" title="Watch the cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/kunafa.png" alt="Kunafa — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">01 / 10 <span aria-hidden="true">·</span> SWEET</p>
        <h3 id="sweet-kunafa">Kunafa</h3>
        <p class="foodIntro">Warm melted cheese or cream is tucked beneath crisp golden pastry and finished with fragrant syrup. Its Nabulsi roots are widely celebrated, including in Jordanian sweet shops.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Kunafa pastry</span><span>Nabulsi cheese or cream</span><span>butter</span><span>sugar syrup</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Popular across Jordan · Origin associated with Nablus</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/watch?v=v0pNY8Yq4Po" target="_blank" rel="noopener noreferrer">Watch the cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="sweet-baklava">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%A8%D9%82%D9%84%D8%A7%D9%88%D8%A9+%D8%A8%D8%A7%D9%84%D9%81%D8%B3%D8%AA%D9%82&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Baklava on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/baklava.png" alt="Baklava — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">02 / 10 <span aria-hidden="true">·</span> SWEET</p>
        <h3 id="sweet-baklava">Baklava</h3>
        <p class="foodIntro">Flaky pastry layers hold spiced nuts and a touch of syrup, making each bite crisp and rich.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Phyllo pastry</span><span>pistachios or walnuts</span><span>butter</span><span>syrup</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Regional sweet shops</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%A8%D9%82%D9%84%D8%A7%D9%88%D8%A9+%D8%A8%D8%A7%D9%84%D9%81%D8%B3%D8%AA%D9%82&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="sweet-awameh">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%B9%D9%88%D8%A7%D9%85%D8%A9+%D8%A7%D9%84%D8%A3%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Awameh on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/awameh.png" alt="Awameh — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">03 / 10 <span aria-hidden="true">·</span> SWEET</p>
        <h3 id="sweet-awameh">Awameh</h3>
        <p class="foodIntro">Little golden dough balls are fried until crisp and coated in sugar syrup; a favourite for sharing, especially in festive seasons.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Flour</span><span>yeast</span><span>sugar</span><span>water</span><span>syrup</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Festive favourite</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D8%B9%D9%88%D8%A7%D9%85%D8%A9+%D8%A7%D9%84%D8%A3%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="sweet-aishElSaraya">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B9%D9%8A%D8%B4+%D8%A7%D9%84%D8%B3%D8%B1%D8%A7%D9%8A%D8%A7&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Aish El Saraya on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/aishElSaraya.png" alt="Aish El Saraya — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">04 / 10 <span aria-hidden="true">·</span> SWEET</p>
        <h3 id="sweet-aishElSaraya">Aish El Saraya</h3>
        <p class="foodIntro">A chilled layered dessert combining syrup-soaked bread or rusks with a delicate cream topping and nuts.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Bread or rusks</span><span>milk cream</span><span>sugar syrup</span><span>pistachios</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Shared Levantine dessert</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B9%D9%8A%D8%B4+%D8%A7%D9%84%D8%B3%D8%B1%D8%A7%D9%8A%D8%A7&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="sweet-maamoul">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%85%D8%B9%D9%85%D9%88%D9%84+%D8%A7%D9%84%D8%B9%D9%8A%D8%AF+%D8%A8%D8%A7%D9%84%D8%AA%D9%85%D8%B1&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Maamoul on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/maamoul.png" alt="Maamoul — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">05 / 10 <span aria-hidden="true">·</span> SWEET</p>
        <h3 id="sweet-maamoul">Maamoul</h3>
        <p class="foodIntro">Beautifully shaped shortbread pastries filled with dates, walnuts or pistachios are closely linked to Eid and holiday visits.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Semolina or flour</span><span>ghee</span><span>dates or nuts</span><span>rosewater</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Eid and family gatherings</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D9%85%D8%B9%D9%85%D9%88%D9%84+%D8%A7%D9%84%D8%B9%D9%8A%D8%AF+%D8%A8%D8%A7%D9%84%D8%AA%D9%85%D8%B1&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="sweet-hilbeh">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%AD%D9%84%D9%88%D9%89+%D8%A7%D9%84%D8%AD%D9%84%D8%A8%D8%A9+%D8%A7%D9%84%D9%81%D9%84%D8%B3%D8%B7%D9%8A%D9%86%D9%8A%D8%A9+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Hilbeh Cake on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/hilbeh.png" alt="Hilbeh Cake — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">06 / 10 <span aria-hidden="true">·</span> SWEET</p>
        <h3 id="sweet-hilbeh">Hilbeh Cake</h3>
        <p class="foodIntro">Fenugreek-scented semolina cake is baked until golden and soaked with syrup; its distinctive aroma makes it memorable.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Semolina</span><span>fenugreek seeds</span><span>olive oil</span><span>sugar syrup</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Shared Levantine home baking</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%AD%D9%84%D9%88%D9%89+%D8%A7%D9%84%D8%AD%D9%84%D8%A8%D8%A9+%D8%A7%D9%84%D9%81%D9%84%D8%B3%D8%B7%D9%8A%D9%86%D9%8A%D8%A9+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="sweet-harissa">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%87%D8%B1%D9%8A%D8%B3%D8%A9+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9+%D8%A7%D9%84%D8%AD%D9%84%D9%88%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Harissa Semolina Cake on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/harissa.png" alt="Harissa Semolina Cake — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">07 / 10 <span aria-hidden="true">·</span> SWEET</p>
        <h3 id="sweet-harissa">Harissa Semolina Cake</h3>
        <p class="foodIntro">Golden semolina cake soaked in syrup is a much-loved dessert in Jordanian bakeries, often decorated with almonds.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Semolina</span><span>yogurt</span><span>sugar</span><span>ghee</span><span>syrup</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Bakery favourite</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%87%D8%B1%D9%8A%D8%B3%D8%A9+%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%D9%8A%D8%A9+%D8%A7%D9%84%D8%AD%D9%84%D9%88%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="sweet-muhallabia">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%85%D9%87%D9%84%D8%A8%D9%8A%D8%A9+%D8%A8%D8%A7%D9%84%D9%86%D8%B4%D8%A7&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Muhallabia on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/muhallabia.png" alt="Muhallabia — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">08 / 10 <span aria-hidden="true">·</span> SWEET</p>
        <h3 id="sweet-muhallabia">Muhallabia</h3>
        <p class="foodIntro">Delicate milk pudding scented with rosewater or orange blossom is served cool and garnished with nuts.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Milk</span><span>cornstarch</span><span>sugar</span><span>rosewater</span><span>pistachios</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Home dessert</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%85%D9%87%D9%84%D8%A8%D9%8A%D8%A9+%D8%A8%D8%A7%D9%84%D9%86%D8%B4%D8%A7&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="sweet-qatayef">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%82%D8%B7%D8%A7%D9%8A%D9%81+%D8%A8%D8%A7%D9%84%D8%AC%D9%88%D8%B2+%D9%88%D8%A7%D9%84%D9%82%D8%B4%D8%B7%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Qatayef on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/qatayef.png" alt="Qatayef — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">09 / 10 <span aria-hidden="true">·</span> SWEET</p>
        <h3 id="sweet-qatayef">Qatayef</h3>
        <p class="foodIntro">Soft folded pancakes filled with nuts or sweet cream are an unmistakable part of Ramadan tables.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Qatayef pancakes</span><span>walnuts or cream</span><span>syrup</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Ramadan tradition</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%A7%D9%84%D9%82%D8%B7%D8%A7%D9%8A%D9%81+%D8%A8%D8%A7%D9%84%D8%AC%D9%88%D8%B2+%D9%88%D8%A7%D9%84%D9%82%D8%B4%D8%B7%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section>
<section class="foodStory" aria-labelledby="sweet-znoudElSit">
      <div class="foodVisual">
        <a class="foodImageLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B2%D9%86%D9%88%D8%AF+%D8%A7%D9%84%D8%B3%D8%AA+%D8%A8%D8%A7%D9%84%D9%82%D8%B4%D8%B7%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Find a cooking video for Znoud El Sit on YouTube" title="Find a cooking video on YouTube">
          <img src="/visit-jordan/pages/about/aboutImage/kitchenImage/znoudElSit.png" alt="Znoud El Sit — Jordanian cuisine" loading="lazy" decoding="async">
          <span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span>
        </a>
      </div>
      <div class="foodCopy">
        <p class="foodNumber">10 / 10 <span aria-hidden="true">·</span> SWEET</p>
        <h3 id="sweet-znoudElSit">Znoud El Sit</h3>
        <p class="foodIntro">Crisp pastry rolls filled with thick cream and dipped in syrup are a favourite in Levantine sweet shops.</p>
        <div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips"><span>Phyllo pastry</span><span>ashta cream</span><span>butter</span><span>syrup</span></div></div>
        <p class="foodPlace"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>Across Jordan · Shared Levantine dessert</span></p>
        <a class="foodVideoLink" href="https://www.youtube.com/results?search_query=%D8%B7%D8%B1%D9%8A%D9%82%D8%A9+%D8%B9%D9%85%D9%84+%D8%B2%D9%86%D9%88%D8%AF+%D8%A7%D9%84%D8%B3%D8%AA+%D8%A8%D8%A7%D9%84%D9%82%D8%B4%D8%B7%D8%A9&amp;sp=EgIQAQ%3D%3D" target="_blank" rel="noopener noreferrer">Find a cooking video<span aria-hidden="true">↗</span></a>
      </div>
    </section></div>
      </div>
    </div>
  </section>
  <section class="kitchenClosing" aria-labelledby="kitchenClosingTitle"><div class="kitchenClosingMedia"><img src="/visit-jordan/pages/about/aboutImage/kitchenImage/kunafa.png" alt="Golden kunafa pastry" loading="lazy" decoding="async"></div><div class="kitchenClosingText"><span class="kitchenEyebrow kitchenEyebrowLight">DISCOVER MORE</span><h2 id="kitchenClosingTitle">A tradition worth <em>sharing.</em></h2><p>Jordan’s kitchen is one chapter in a much larger story. Explore our hospitality, celebrations and traditions.</p><a href="/about/traditions">Explore Our Culture <span aria-hidden="true">↗</span></a></div></section>
</main>
<section class="travelInfoSection" id="travelInformation">
<h2 class="travelInfoTitle">
    Things to Know Before Traveling
   </h2>
<div class="travelInfoGrid">
<!-- Getting Here -->
<article class="travelInfoItem">
<div class="travelInfoIcon">
<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 64 64">
<path d="M32 5c-2 0-3 3-3 6v19L9 42v8l20-7v10l-7 5v4l10-4 10 4v-4l-7-5V43l20 7v-8L35 30V11c0-3-1-6-3-6Z">
</path>
</svg>
</div>
<h3>
      Getting Here
     </h3>
<p>
      Planning your trip to Jordan?



                Discover how to reach our beautiful country.
     </p>
<a class="travelInfoLink" href="/plan/getting-here">
      Read More →
     </a>
</article>
<!-- Travel Tips -->
<article class="travelInfoItem">
<div class="travelInfoIcon">
<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 64 64">
<path d="M7 16 24 9l16 7 17-7v39l-17 7-16-7-17 7V16Z">
</path>
<path d="M24 9v39M40 16v39">
</path>
<circle cx="40" cy="25" r="5">
</circle>
<path d="M40 30v9">
</path>
</svg>
</div>
<h3>
      Travel Tips
     </h3>
<p>
      Make the most of your visit with helpful



                travel advice and essential information.
     </p>
<span aria-label="Travel tips coming soon" class="travelInfoPending">
      Coming Soon
     </span>
</article>
<!-- Getting Around -->
<article class="travelInfoItem">
<div class="travelInfoIcon">
<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 64 64">
<path d="M9 55V21l15-7v41M24 55V7l17 6v42M41 55V27l14-6v34">
</path>
<path d="M15 29v3m0 7v3m15-25v3m6-3v3m-6 8v3m6-3v3m-6 8v3m6-3v3m11-10v3m0 7v3">
</path>
</svg>
</div>
<h3>
      Getting Around
     </h3>
<p>
      Explore Jordan with ease using



                transportation options across the country.
     </p>
<a class="travelInfoLink" href="/plan/getting-around">
      Read More →
     </a>
</article>
</div>
</section>
@endsection
