/*global dotclear */
'use strict';

dotclear.ready(() => {
  if (document.querySelector('body').classList.contains('popup')) {
    return;
  }
  const data = dotclear.getData('tidyadmin_switch_fetch');

  const svgOn =
    '<svg aria-hidden="true" clip-rule="evenodd" fill-rule="evenodd" stroke-linecap="round" stroke-miterlimit="10" viewBox="0 0 58 29" xmlns="http://www.w3.org/2000/svg"><path d="m45 26h-32c-7.15 0-13-5.85-13-13s5.85-13 13-13h32c7.15 0 13 5.85 13 13s-5.85 13-13 13z" fill="#e7eced" fill-rule="nonzero" transform="translate(0 1.5)"/><circle cx="45" cy="14.5" fill="#88c057" r="9" stroke="#659c35" stroke-width="2"/></svg>';
  const svgOff =
    '<svg aria-hidden="true" clip-rule="evenodd" fill-rule="evenodd" stroke-linecap="round" stroke-miterlimit="10" viewBox="0 0 58 29" xmlns="http://www.w3.org/2000/svg"><path d="m13 58h32c7.15 0 13-5.85 13-13s-5.85-13-13-13h-32c-7.15 0-13 5.85-13 13s5.85 13 13 13z" fill="#e7eced" fill-rule="nonzero" transform="translate(0 -30.5)"/><circle cx="13" cy="14.5" fill="#ed7161" r="9" stroke="#d75a4a" stroke-width="2"/></svg>';

  // Create the buttons
  const btnOn = dotclear.htmlToNode(`<button type="button" id="tidy-switch-fetch_on" aria-pressed="false" aria-label="${data.off}" title="${data.off}" class="tidy-fetch-on">${svgOn}</button>`);
  const btnOff = dotclear.htmlToNode(`<button type="button" id="tidy-switch-fetch_off" aria-pressed="false" aria-label="${data.on}" title="${data.on}" class="tidy-fetch-off">${svgOff}</button>`);

  // Set current mode
  const switchMode = (stop = false) => {
    if (stop) {
      dotclear.servicesOff = true;
      btnOff.style.display = '';
      btnOff.setAttribute('aria-pressed', 'true');
      btnOn.style.display = 'none';
      btnOn.setAttribute('aria-pressed', 'false');
      return;
    }
    dotclear.servicesOff = false;
    btnOff.style.display = 'none';
    btnOff.setAttribute('aria-pressed', 'false');
    btnOn.style.display = '';
    btnOn.setAttribute('aria-pressed', 'false');
  };

  // Cope with click on buttons
  btnOn.addEventListener('click', (event) => {
    event.preventDefault();
    if (!dotclear.servicesOff) {
      switchMode(true);
      btnOff.focus();
    }
  });
  btnOff.addEventListener('click', (event) => {
    event.preventDefault();
    if (dotclear.servicesOff) {
      switchMode(false);
      btnOn.focus();
    }
  });

  // Add buttons in header
  switchMode(dotclear.servicesOff);

  // Add buttons in header
  let position = document.querySelector('#debug-btn');
  if (!position) position = document.querySelector('h1');
  if (position) {
    position.after(btnOn);
    position.after(btnOff);
  }
});
