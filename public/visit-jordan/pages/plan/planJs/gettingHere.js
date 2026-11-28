'use strict';
function getSelected(name){return document.querySelector(`input[name="${name}"]:checked`)?.value||'all';}
// Direction switches the country-fixed position; booking is intentionally not live yet.
function updateDirection(){
  const direction=document.querySelector('input[name="direction"]:checked')?.value;
  const cityLabel=document.getElementById('originLabel');
  const airportLabel=document.getElementById('airportLabel');
  cityLabel.textContent=direction==='to'?'DEPARTURE CITY / AIRPORT':'DESTINATION CITY / AIRPORT';
  airportLabel.textContent=direction==='to'?'ARRIVAL IN JORDAN':'DEPARTURE FROM JORDAN';
}
document.querySelectorAll('input[name="direction"]').forEach(el=>el.addEventListener('change',updateDirection));
const departureDate=document.getElementById('departureDate');
const localToday=new Date();localToday.setMinutes(localToday.getMinutes()-localToday.getTimezoneOffset());
departureDate.min=localToday.toISOString().split('T')[0];
document.getElementById('flightSearchForm').addEventListener('submit',event=>{
  event.preventDefault();
  const feedback=document.getElementById('formFeedback');
  const city=document.getElementById('originInput').value.trim();
  const date=departureDate.value;
  feedback.hidden=false;
  if(!city||!date){feedback.textContent='Choose a city / airport and departure date to prepare your search.';return;}
  const airport=document.getElementById('airportSelect').value;
  feedback.textContent=`Your ${getSelected('direction')==='to'?'arrival in':'departure from'} Jordan via ${airport} on ${date} is prepared. Live prices and booking will be available once Laravel and Duffel are integrated.`;
});


