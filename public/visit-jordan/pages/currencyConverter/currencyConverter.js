"use strict";
const curLocale = document.documentElement.lang || 'en';
const curT = (key, params = {}) => Object.entries(params).reduce((text,[name,value]) => text.replace(':'+name,String(value)),window.vjCurrencyTranslations?.[key] || key);
const curCurrencyNames = typeof Intl.DisplayNames === 'function' ? new Intl.DisplayNames([curLocale], {type:'currency'}) : null;


const imageStems = [
  "FiveHundredPalestineMils1939",
  "OnePalestinePound1944",
  "FivePalestinePounds1944",
  "TenPalestinePounds1939",
  "OneHundredPalestinePounds1927",
  "OneFils1949",
  "FiveFils1949",
  "TenFils1949",
  "TwentyFils1949",
  "FiftyFils1964",
  "OneHundredFils1949",
  "OneFils1963",
  "OneFils1968",
  "FiveFils1968",
  "TenFils1968",
  "TwentyFiveFils1968",
  "OneHundredFils1968",
  "TwentyFiveFils1991",
  "OneQirsh2011",
  "FiveQirsh1993",
  "FiveQirsh2009",
  "TenQirsh1992",
  "TenQirsh2000",
  "QuarterDinar1969",
  "QuarterDinar1977",
  "QuarterDinar1985",
  "QuarterDinar1996",
  "QuarterDinar2004",
  "HalfDinarCoin1980",
  "HalfDinarCoin1997",
  "HalfDinarCoin2009",
  "OneDinarCoin1998",
  "OneHundredFils1989",
  "HalfQirsh1996",
  "TwoAndHalfQirsh1996",
  "HalfDinarNote1949",
  "OneDinar1949",
  "FiveDinars1949",
  "TenDinars1949",
  "HalfDinarNote1952",
  "OneDinar1952",
  "FiveDinars1952",
  "TenDinars1952",
  "HalfDinarNote1965",
  "OneDinar1965",
  "FiveDinars1965",
  "HalfDinarNote1974",
  "OneDinar1974",
  "FiveDinars1974",
  "TenDinars1974",
  "TwentyDinars1978",
  "TwentyDinars1990",
  "OneDinar1992",
  "FiveDinars1992",
  "TenDinars1992",
  "TwentyDinars1992",
  "HalfDinarNote1995",
  "OneDinar1995",
  "FiveDinars1995",
  "FiftyDinars2000",
  "FiveDinars2002",
  "TenDinars2002",
  "OneDinar2003",
  "TwentyDinars2003",
  "FiftyDinars2003",
  "OneDinar2022",
  "FiveDinars2023",
  "TenDinars2023",
  "TwentyDinars2023",
  "FiftyDinars2023"
];
const officialHistoryUrl = "https://www.cbj.gov.jo/EN/Pages/Introductions";
const officialFifthIssueUrl = "https://www.cbj.gov.jo/EN/List/The_Fifth_Issue";
const officialFaces = {
    OneDinar2022: ["Sharif Hussein bin Ali", "The one-dinar note introduced the fifth banknote issue on 26 December 2022. It features Sharif Hussein bin Ali on the front and improved security and accessibility features."],
    FiveDinars2023: ["King Abdullah I bin Al-Hussein", "This five-dinar note from the fifth issue entered circulation on 16 August 2023. Its front features King Abdullah I, the founder of the Hashemite Kingdom of Jordan."],
    TenDinars2023: ["King Talal bin Abdullah", "This ten-dinar note from the fifth issue entered circulation on 26 July 2023. It features King Talal bin Abdullah on the front."],
    TwentyDinars2023: ["King Hussein bin Talal", "This twenty-dinar note from the fifth issue entered circulation on 21 March 2023. It features King Hussein bin Talal on the front."],
    FiftyDinars2023: ["King Abdullah II bin Al-Hussein", "This fifty-dinar note from the fifth issue entered circulation on 5 February 2023. It features King Abdullah II bin Al-Hussein on the front."]
};
const valueTerms = [
    ["FiveHundredPalestineMils", "500 Palestinian mils"], ["OneHundredPalestinePounds", "100 Palestine pounds"],
    ["OnePalestinePound", "1 Palestine pound"], ["FivePalestinePounds", "5 Palestine pounds"], ["TenPalestinePounds", "10 Palestine pounds"],
    ["TwoAndHalfQirsh", "2½ qirsh"], ["HalfQirsh", "½ qirsh"], ["TwentyFiveFils", "25 fils"], ["OneHundredFils", "100 fils"],
    ["FiftyFils", "50 fils"], ["TwentyFils", "20 fils"], ["TenFils", "10 fils"], ["FiveFils", "5 fils"], ["OneFils", "1 fils"],
    ["OneQirsh", "1 qirsh"], ["FiveQirsh", "5 qirsh"], ["TenQirsh", "10 qirsh"],
    ["QuarterDinar", "¼ dinar"], ["HalfDinarCoin", "½ dinar"], ["HalfDinarNote", "½ dinar"],
    ["OneDinarCoin", "1 dinar"], ["FiftyDinars", "50 dinars"], ["TwentyDinars", "20 dinars"],
    ["TenDinars", "10 dinars"], ["FiveDinars", "5 dinars"], ["OneDinar", "1 dinar"]
];
const groupNames = {
    current: ["The fifth issue", "The modern series · 2022–2023"],
    notes: ["Historic banknotes", "Jordanian paper currency over the decades"],
    coins: ["Jordanian coins", "Metallic issues from the image archive"],
    palestine: ["Before the dinar", "Palestine pound · historic Transjordan context"]
};
const groupRank = {current:0, notes:1, coins:2, palestine:3};
function describePiece(stem) {
    const year = Number(stem.match(/\d{4}$/)?.[0] ?? 0);
    const isPalestine = stem.includes("Palestine");
    const isCoin = !isPalestine && /(Fils|Qirsh|QuarterDinar|Coin)/.test(stem);
    const group = isPalestine ? "palestine" : isCoin ? "coins" : year >= 2022 ? "current" : "notes";
    const denomination = curT(valueTerms.find(([prefix])=>stem.startsWith(prefix))?.[1] ?? stem.replace(/\d{4}$/,''));
    const type = isCoin ? "Coin" : "Banknote";

    const currentStory = officialFaces[stem];
    let storyTitle, story, source;
    if (currentStory) {
        storyTitle = curT(currentStory[0]); story = curT(currentStory[1]); source = officialFifthIssueUrl;
    } else if (isPalestine) {
        storyTitle = curT("Before Jordan introduced its own dinar");
        story = curT("This :denomination belongs to the Palestine pound period in the supplied image archive (dated :year). The Palestine pound was used in Transjordan before Jordan’s national currency was introduced on 1 July 1950; its use in the Kingdom ended on 30 September 1950. The year here follows the image filename and is not independently authenticated.", {denomination,year});
        source = officialHistoryUrl;
    } else if (isCoin) {
        storyTitle = curT("A piece of Jordan’s metallic currency heritage");
        story = curT("This :denomination coin is identified by the :year date in the supplied image archive. Its two photographed faces preserve the design of that particular issue. Coins show the evolution of everyday payments and changing official imagery in Jordan. The year shown here is based on the supplied filename; the precise mintage and legal-tender status have not been independently checked.", {denomination,year});
        source = officialHistoryUrl;
    } else if (year < 1965) {
        storyTitle = curT("The early years of Jordan’s national currency");
        story = curT("This :denomination banknote is catalogued in the supplied images under :year. Jordan’s currency law of 1949 established the Jordan Currency Board, and the dinar entered circulation on 1 July 1950. Early dinars were issued under the Currency Board, before Central Bank of Jordan notes appeared in 1965. The image filename year has not been independently authenticated.", {denomination,year});
        source = officialHistoryUrl;
    } else {
        storyTitle = curT("Jordan’s evolving banknote designs");
        story = curT("This :denomination banknote is catalogued in the supplied images under :year. Jordan’s banknote designs have changed across several issues, capturing royal portraits, monuments, national motifs and advances in currency protection. The archive date follows the supplied image filename; individual design details and exact issue dates have not been independently authenticated.", {denomination,year});
        source = officialHistoryUrl;
    }
    const label = denomination.replace(/^1 /, 'One ').replace(/^5 /,'Five ').replace(/^10 /,'Ten ').replace(/^20 /,'Twenty ').replace(/^50 /,'Fifty ');
    return {stem,year,denomination,label,type,group,storyTitle,story,source,
        front: currencyImage(`face${stem}.png`), back: currencyImage(`Back${stem}.png`)};
}
function currencyImage(file) {
    const key = `visit-jordan/pages/currencyConverter/imageCurrencyConverter/${file}`;
    return window.vjCurrencyImages?.[key] || `/${key}`;
}
const pieces = imageStems.map(describePiece);
function collectionPieces(group) {
    const items = pieces.filter(item => item.group === group);
    return ['coins', 'palestine'].includes(group) ? items.sort((a, b) => b.year - a.year) : items;
}
let activeGroup = "current", selectedPiece = pieces.find(item=>item.stem==="OneDinar2022") || pieces[0];
let rotationX = -8, rotationY = -13, dragStart = null, dragMoved = false;
const el = id => document.getElementById(id);
const currency3D = el("currency3D");
const threeDRoot = el("currency3DRoot");
const rim = el("currencyRim");
const stage = el("exhibitStage");

function escapeText(value) {
    return String(value).replace(/[&<>"']/g,char=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[char]));
}
function renderPieceList() {
    const query = el("collectionSearchInput").value.trim().toLowerCase();
    const inGroup = collectionPieces(activeGroup);
    const matches = inGroup.filter(item=>(item.denomination+" "+item.year+" "+item.type).toLowerCase().includes(query));
    const groupInfo = groupNames[activeGroup];
    el("collectionTitle").textContent = curT(groupInfo[0]);
    el("collectionSubtitle").textContent = curT(groupInfo[1]);
    el("collectionCount").textContent = String(inGroup.length).padStart(2,"0");
    el("currencyGrid").innerHTML = matches.length ? matches.map(item=>
        `<button type="button" class="currencyThumb ${selectedPiece.stem===item.stem ? 'isSelected':''}" data-piece="${escapeText(item.stem)}" aria-pressed="${selectedPiece.stem===item.stem}"><span class="thumbImage"><img src="${escapeText(item.front)}" loading="lazy" alt="${escapeText(curT('Front of :denomination',{denomination:item.denomination}))}"></span><strong>${escapeText(item.denomination)}</strong><small>${item.year} · ${escapeText(curT(item.type))}</small></button>`
    ).join("") : `<p class="emptySearch">${escapeText(curT("No matching pieces in this collection."))}</p>`;
    for (const button of el("currencyGrid").querySelectorAll("[data-piece]")) {
        button.addEventListener("click",()=>selectPiece(pieces.find(item=>item.stem===button.dataset.piece)));
    }
}
function buildRim(isCoin) {
    rim.innerHTML="";
    if (isCoin) {
        for(let i=0;i<80;i++) {
            const strip=document.createElement("span");
            strip.className="coinRimSlice";
            strip.style.transform=`rotateZ(${i*4.5}deg) translateY(-125px) rotateX(90deg)`;
            rim.appendChild(strip);
        }
    } else {
        for(const side of ["top","bottom","left","right"]) {
            const edge=document.createElement("span");edge.className=`noteEdge ${side}`;rim.appendChild(edge);
        }
    }
}
function setRotation(x, y, animate = true) {
    rotationX = x;
    rotationY = y;

    currency3D.style.transition = animate
        ? "transform .65s cubic-bezier(.2,.75,.2,1)"
        : "none";

    currency3D.style.transform =
        `rotateX(${rotationX}deg) rotateY(${rotationY}deg)`;

    const angle = ((rotationY % 360) + 360) % 360;
    const backVisible = angle > 90 && angle < 270;

    el("showFront").classList.toggle("activeTurn", !backVisible);
    el("showBack").classList.toggle("activeTurn", backVisible);
}
function selectPiece(item) {
    if(!item)return;
    selectedPiece=item;
    const coin=item.type==="Coin";
    threeDRoot.classList.toggle("isCoin",coin);
    const front=el("currencyFront"),back=el("currencyBack");
    front.src=item.front;front.alt=curT("Front of :denomination",{denomination:item.denomination}) + ", " + item.year;
    back.src=item.back;back.alt=curT("Back of :denomination",{denomination:item.denomination}) + ", " + item.year;
    buildRim(coin);
    el("exhibitTitle").textContent=item.denomination.replace(/(^\w)/,m=>m.toUpperCase());
    el("exhibitCategory").textContent=`${curT(item.group==="current"?"FIFTH ISSUE":item.group==="palestine"?"BEFORE 1950":item.group==="coins"?"COIN ARCHIVE":"HISTORIC SERIES")} · ${curT(item.type)}`;
    el("exhibitYear").textContent=curT(":year · year on archive image",{year:item.year});
    el("exhibitStoryTitle").textContent=item.storyTitle;
    el("exhibitStoryText").textContent=item.story;
   setRotation(0, 0);
    renderPieceList();
}
for(const tab of document.querySelectorAll(".museumTab")) {
    tab.addEventListener("click",()=>{
        activeGroup=tab.dataset.group;
        for(const other of document.querySelectorAll(".museumTab")) {
            const active=other===tab;other.classList.toggle("activeMuseumTab",active);other.setAttribute("aria-selected",String(active));
        }
        el("collectionSearchInput").value="";
        selectPiece(collectionPieces(activeGroup).sort((a,b)=>b.year-a.year)[0]);
    });
}
el("collectionSearchInput").addEventListener("input",renderPieceList);
let lastClickMove=0;
stage.addEventListener("pointerdown",event=>{
    if (event.button!==0)return;
    dragStart={x:event.clientX,y:event.clientY,rx:rotationX,ry:rotationY};dragMoved=false;
    stage.setPointerCapture(event.pointerId);
});
stage.addEventListener("pointermove",event=>{
    if(!dragStart)return;
    const dx=event.clientX-dragStart.x,dy=event.clientY-dragStart.y;
    if(Math.abs(dx)+Math.abs(dy)>6)dragMoved=true;
    setRotation(dragStart.rx-dy*.65,dragStart.ry+dx*.65,false);
});
stage.addEventListener("pointerup",event=>{
    if(!dragStart)return;
    dragStart=null;
    if(!dragMoved && event.target.closest(".exhibitStage"))openStoryDialog();
    lastClickMove=Date.now();
});
stage.addEventListener("pointercancel",()=>dragStart=null);
stage.addEventListener("keydown",event=>{
    const turns={ArrowLeft:[0,-18],ArrowRight:[0,18],ArrowUp:[-18,0],ArrowDown:[18,0]};
    if(turns[event.key]) {event.preventDefault();setRotation(rotationX+turns[event.key][0],rotationY+turns[event.key][1]);}
    if(event.key==="Enter")openStoryDialog();
});
el("showFront").addEventListener("click",()=>setRotation(0,360*Math.round(rotationY/360)));
el("showBack").addEventListener("click",()=>setRotation(0,180+360*Math.round(rotationY/360)));
el("resetRotation").addEventListener("click",()=>setRotation(0,0));
el("turnLeft").addEventListener("click",()=>setRotation(rotationX,rotationY-45));
el("turnRight").addEventListener("click",()=>setRotation(rotationX,rotationY+45));
function openStoryDialog() {
    const item=selectedPiece;
    el("dialogKicker").textContent=curT(item.group==="current"?"JORDAN'S FIFTH ISSUE":"HISTORY THROUGH CURRENCY");
    el("dialogTitle").textContent=item.storyTitle;
    el("dialogCurrency").textContent=item.denomination;
    el("dialogYear").textContent=item.year;
    el("dialogType").textContent=curT(item.type);
    el("dialogStory").textContent=item.story;
    el("dialogImage").src=item.front;el("dialogImage").alt=`${item.denomination}, ${item.year}`;
    el("dialogSource").href=item.source;
    el("storyDialog").showModal();
}
el("openStory").addEventListener("click",openStoryDialog);
el("closeStory").addEventListener("click",()=>el("storyDialog").close());
el("storyDialog").addEventListener("click",event=>{if(event.target===el("storyDialog"))el("storyDialog").close();});
selectPiece(selectedPiece);

/* ExchangeRate-API · JOD is always one side of the pair. */
let rates=null, codes=[], currencyNames=new Map([["JOD","Jordanian Dinar"]]);

let activePickerSide="from", fromCurrency="USD",toCurrency="JOD";
let lastUpdate=null,nextUpdate=null;
const symbolByCode={JOD:"د.أ",USD:"$",EUR:"€",GBP:"£",SAR:"﷼",AED:"د.إ",KWD:"د.ك",CAD:"$",AUD:"$",JPY:"¥",CNY:"¥"};
const fallbackCodes=[["JOD","Jordanian Dinar"],["USD","US Dollar"],["EUR","Euro"],["GBP","Pound Sterling"],["SAR","Saudi Riyal"],["AED","UAE Dirham"],["KWD","Kuwaiti Dinar"],["QAR","Qatari Riyal"],["EGP","Egyptian Pound"],["TRY","Turkish Lira"]];
function getName(code){return curCurrencyNames?.of(code) || code;}
function setRateStatus(text,type="loading"){
    el("rateStatusText").textContent=text;
    el("rateStatus").classList.toggle("isReady",type==="ready");
    el("rateStatus").classList.toggle("isError",type==="error");
}
function formatNumber(amount,currency){
    return new Intl.NumberFormat(curLocale,{maximumFractionDigits:currency==="JOD"?3:4}).format(amount);
}
function formatRate(amount){return new Intl.NumberFormat(curLocale,{maximumSignificantDigits:7}).format(amount);}
function formatStamp(value){
    if(!value)return curT("Update time unavailable");
    const date=new Date(value);
    return Number.isNaN(date.getTime())?value:new Intl.DateTimeFormat(curLocale,{dateStyle:"medium",timeStyle:"short"}).format(date);
}
function renderConversion(){
    el("fromCode").textContent=fromCurrency;el("toCode").textContent=toCurrency;
    el("fromName").textContent=getName(fromCurrency);el("toName").textContent=getName(toCurrency);
    el("fromSelect").disabled = fromCurrency === "JOD";
el("toSelect").disabled = toCurrency === "JOD";
    el("fromSymbol").textContent=symbolByCode[fromCurrency]||"¤";
    el("toSymbol").textContent=symbolByCode[toCurrency]||"¤";
    const amount=el("fromAmount").value.trim();
    if(!amount || !Number.isFinite(Number(amount)) || Number(amount)<0){el("toAmount").value="—";el("exchangeRate").textContent=curT("Enter a valid non-negative amount");return;}
    if(!rates){el("toAmount").value="—";el("exchangeRate").textContent = curT("Loading exchange rates...");return;}
    const fromRate=rates[fromCurrency],toRate=rates[toCurrency];
    if(!fromRate||!toRate){el("toAmount").value="—";el("exchangeRate").textContent=curT("No rate available for this pair");return;}
    const multiplier=toRate/fromRate;
    el("toAmount").value=formatNumber(Number(amount)*multiplier,toCurrency);
    el("exchangeRate").textContent=`1 ${fromCurrency} = ${formatRate(multiplier)} ${toCurrency}`;
    el("exchangeMeta").textContent=curT("Last rate update: :last · Next expected: :next",{last:formatStamp(lastUpdate),next:formatStamp(nextUpdate)});
}
function selectCurrency(code){
    if(code==="JOD") {
        if(activePickerSide==="from" && fromCurrency!=="JOD") [fromCurrency,toCurrency]=[toCurrency,fromCurrency];
        else if(activePickerSide==="to" && toCurrency!=="JOD") [fromCurrency,toCurrency]=[toCurrency,fromCurrency];
    } else if(activePickerSide==="from") {
        if(fromCurrency==="JOD") {toCurrency=code;fromCurrency="JOD";}
        else {fromCurrency=code;}
    } else {
        if(toCurrency==="JOD") {fromCurrency="JOD";toCurrency=code;}
        else {toCurrency=code;}
    }
    if(fromCurrency!=="JOD" && toCurrency!=="JOD")toCurrency="JOD";
    if(fromCurrency==="JOD"&&toCurrency==="JOD")toCurrency="USD";
    el("currencyPicker").close();renderConversion();
}
function renderPicker(query=""){
    const target=query.trim().toLowerCase();
    const matches=codes.filter(([code,name])=>(code+" "+getName(code)).toLowerCase().includes(target));
    el("pickerList").innerHTML=matches.length?matches.map(([code,name])=>`<button class="pickerOption ${(activePickerSide==="from"?fromCurrency:toCurrency)===code?'isActive':''}" type="button" data-code="${escapeText(code)}"><span class="currencyFull"><strong>${escapeText(getName(code))}</strong><small>${escapeText(code)}</small></span><span class="pickerCode">${escapeText(code)} →</span></button>`).join(""):`<p class="pickerEmpty">${escapeText(curT("No matching currencies found."))}</p>`;
    for(const option of el("pickerList").querySelectorAll("[data-code]"))option.addEventListener("click",()=>selectCurrency(option.dataset.code));
}
function openPicker(side) {
    if (side === "from" && fromCurrency === "JOD") return;
    if (side === "to" && toCurrency === "JOD") return;

    activePickerSide = side;
    el("pickerSearch").value = "";
    renderPicker();
    el("currencyPicker").showModal();
    el("pickerSearch").focus();
}
el("fromSelect").addEventListener("click",()=>openPicker("from"));
el("toSelect").addEventListener("click",()=>openPicker("to"));
el("closePicker").addEventListener("click",()=>el("currencyPicker").close());
el("pickerSearch").addEventListener("input",event=>renderPicker(event.target.value));
el("currencyPicker").addEventListener("click",event=>{if(event.target===el("currencyPicker"))el("currencyPicker").close();});
el("swapButton").addEventListener("click",()=>{[fromCurrency,toCurrency]=[toCurrency,fromCurrency];renderConversion();});
el("fromAmount").addEventListener("input",renderConversion);

async function jsonRequest(url){
    const controller=new AbortController();
    const timeout=setTimeout(()=>controller.abort(),9500);
    try {
        const response=await fetch(url,{signal:controller.signal,cache:"no-store"});
        if(!response.ok)throw new Error(`Request returned HTTP ${response.status}`);
        const data=await response.json();
        if(data.result!=="success")throw new Error(data["error-type"]||data.message||"API returned an error");
        return data;
    } finally {clearTimeout(timeout);}
}
async function fetchExchange(resource) {
    const endpoint = resource === "codes" ? "codes" : "latest/JOD";

    return jsonRequest(
        `/currency-rates/${resource === "codes" ? "codes" : "rates"}`
    );
}
let fetching=false;
async function loadRates(refresh=false){
    if(fetching)return;
    fetching=true;setRateStatus(curT("Updating exchange rates…"));el("refreshRates").disabled=true;
    try {
        const requests=await Promise.allSettled([fetchExchange("rates"),fetchExchange("codes")]);
        if(requests[0].status!=="fulfilled")throw requests[0].reason;
        const data=requests[0].value;
        rates=data.conversion_rates;
        if(!rates || !rates.JOD)throw new Error("Missing JOD rates in the API response");
        lastUpdate=data.time_last_update_utc;nextUpdate=data.time_next_update_utc;
        if(requests[1].status==="fulfilled" && Array.isArray(requests[1].value.supported_codes)){
            codes=requests[1].value.supported_codes;
        } else {
            codes=Object.keys(rates).map(code=>[code,currencyNames.get(code)||code]);
        }
        currencyNames=new Map([...fallbackCodes,...codes]);
        codes=codes.filter(pair=>rates[pair[0]]!==undefined).sort((a,b)=>getName(a[0]).localeCompare(getName(b[0]),curLocale));
        setRateStatus(curT("Rates connected"),"ready");
        el("converterNotice").textContent=curT("The Jordanian dinar remains on one side. Exchange rates are indicative and may differ from bank or card rates.");
        
        renderConversion();
    } catch(error) {
        setRateStatus(curT("Connection needed"),"error");
        codes=fallbackCodes;
        currencyNames=new Map(codes);
        rates=null;
        el("converterNotice").textContent=curT("Exchange rates could not be loaded. Try again later.");
        el("exchangeMeta").textContent=curT("The page never substitutes invented or outdated exchange rates.");
        renderConversion();
    } finally {fetching=false;el("refreshRates").disabled=false;}
}
el("refreshRates").addEventListener("click",()=>loadRates(true));
codes=fallbackCodes;renderConversion();loadRates();

/* Shared landing-page navbar behavior for this stand-alone page. */
const siteHeader=document.querySelector(".siteHeader");
const mainNavbar=document.querySelector(".mainNavbar");
const setScrolled=()=>mainNavbar?.classList.toggle("isScrolled",window.scrollY>75);
window.addEventListener("scroll",setScrolled,{passive:true});setScrolled();
const profileButton=document.querySelector(".profileBtn");
const profileMenu=document.querySelector(".profileMenu");
profileButton?.addEventListener("click",()=>{
    profileMenu.hidden=!profileMenu.hidden;
    profileButton.setAttribute("aria-expanded",String(!profileMenu.hidden));
});
const languageButton=document.querySelector(".languageBtn");
const languageMenu=document.querySelector(".languageMenu");
languageButton?.addEventListener("click",()=>{
    const open=languageMenu.style.display==="block";
    languageMenu.style.display=open?"none":"block";
    languageButton.setAttribute("aria-expanded",String(!open));
});
const mobileButton=document.querySelector(".menuToggleBtn");
mobileButton?.addEventListener("click",()=>{
    const nav=document.querySelector(".navLinks");nav.classList.toggle("isOpen");
    mobileButton.setAttribute("aria-expanded",String(nav.classList.contains("isOpen")));
});
document.addEventListener("click",event=>{
    if(!event.target.closest(".profileDropdown") && profileMenu){profileMenu.hidden=true;profileButton?.setAttribute("aria-expanded","false");}
    if(!event.target.closest(".languageSelector") && languageMenu)languageMenu.style.display="none";
});
const themeButton=document.querySelector(".themeToggleBtn");
try {document.body.classList.toggle("darkTheme",localStorage.getItem("visitJordanTheme")==="dark");}catch(_e){}
function updateThemeLabel(){if(themeButton)themeButton.textContent=document.body.classList.contains("darkTheme")?curT("Light Theme"):curT("Dark Theme");}
updateThemeLabel();
themeButton?.addEventListener("click",()=>{
    const dark=document.body.classList.toggle("darkTheme");updateThemeLabel();
    try{localStorage.setItem("visitJordanTheme",dark?"dark":"light");}catch(_e){}
});
for(const details of document.querySelectorAll(".aboutDetails")){
    details.addEventListener("toggle",()=>siteHeader?.classList.toggle("menuIsOpen",!!document.querySelector(".aboutDetails[open]")));
}
