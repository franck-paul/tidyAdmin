/*global dotclear */
'use strict';

dotclear.ready(() => {
  if (document.querySelector('body').classList.contains('popup')) {
    return;
  }
  const data = dotclear.getData('tidyadmin_switch_fetch');

  const svgOn =
    '<svg clip-rule="evenodd" fill-rule="evenodd" stroke-linecap="round" stroke-miterlimit="10" viewBox="0 0 58 29" xmlns="http://www.w3.org/2000/svg"><path d="m45 26h-32c-7.15 0-13-5.85-13-13s5.85-13 13-13h32c7.15 0 13 5.85 13 13s-5.85 13-13 13z" fill="#e7eced" fill-rule="nonzero" transform="translate(0 1.5)"/><circle cx="45" cy="14.5" fill="#88c057" r="9" stroke="#659c35" stroke-width="2"/><path d="m9.84 17.08c-.265 0-.52-.106-.707-.293l-3.84-3.84c-.195-.188-.305-.448-.305-.719 0-.549.451-1 1-1 .271 0 .531.11.719.305l3.133 3.133 7.453-7.453c.186-.18.436-.281.695-.281.548 0 1 .452 1 1 0 .259-.101.509-.281.695l-8.16 8.16c-.187.187-.442.293-.707.293" fill-rule="nonzero" transform="matrix(1.335714 0 0 1.335714 1.971458 -1.028586)"/></svg>';
  const svgOff =
    '<svg clip-rule="evenodd" fill-rule="evenodd" stroke-linecap="round" stroke-miterlimit="10" viewBox="0 0 58 29" xmlns="http://www.w3.org/2000/svg"><path d="m13 58h32c7.15 0 13-5.85 13-13s-5.85-13-13-13h-32c-7.15 0-13 5.85-13 13s5.85 13 13 13z" fill="#e7eced" fill-rule="nonzero" transform="translate(0 -30.5)"/><circle cx="13" cy="14.5" fill="#ed7161" r="9" stroke="#d75a4a" stroke-width="2"/><path d="m13.41 12 6.3-6.29c.188-.188.294-.444.294-.71 0-.551-.453-1.004-1.004-1.004-.266 0-.522.106-.71.294l-6.29 6.3-6.29-6.3c-.188-.188-.444-.294-.71-.294-.551 0-1.004.453-1.004 1.004 0 .266.106.522.294.71l6.3 6.29-6.3 6.29c-.189.188-.296.443-.296.71s.107.522.296.71c.188.189.443.296.71.296s.522-.107.71-.296l6.29-6.3 6.29 6.3c.188.189.443.296.71.296s.522-.107.71-.296c.189-.188.296-.443.296-.71s-.107-.522-.296-.71z" style="fill-rule:nonzero;stroke:#000;stroke-width:.55;stroke-linecap:butt;stroke-linejoin:round;stroke-miterlimit:2" transform="matrix(.999276 0 0 .999382 28.008691 2.007698)"/></svg>';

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
