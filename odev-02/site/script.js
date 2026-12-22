"use strict";

// Shows whether the page was loaded over HTTPS (lab step: verify HTTPS).
function showConnectionStatus() {
  const box = document.getElementById("https-check");
  if (!box) return;
  const text = box.querySelector(".status__text");
  const secure = window.location.protocol === "https:" && window.isSecureContext;

  box.classList.remove("status--pending");
  if (secure) {
    box.classList.add("status--ok");
    text.textContent = "Güvenli bağlantı: bu sayfa HTTPS üzerinden yüklendi (" + window.location.host + ")";
  } else {
    box.classList.add("status--warn");
    text.textContent = "Dikkat: bu sayfa HTTPS üzerinden yüklenmedi (" + window.location.protocol + ")";
  }
}

// Turns the DNS step list into a one-step-at-a-time walkthrough.
// Without JavaScript the full list stays visible.
function setUpDnsStepper() {
  const list = document.getElementById("dns-steps");
  const controls = document.querySelector(".stepper");
  const prev = document.getElementById("dns-prev");
  const next = document.getElementById("dns-next");
  const counter = document.getElementById("dns-counter");
  if (!list || !controls || !prev || !next || !counter) return;

  const steps = Array.from(list.children);
  let current = 0;

  function render() {
    steps.forEach((step, i) => step.classList.toggle("is-active", i === current));
    counter.textContent = "Adım " + (current + 1) + " / " + steps.length;
    prev.disabled = current === 0;
    next.disabled = current === steps.length - 1;
  }

  prev.addEventListener("click", () => { if (current > 0) { current -= 1; render(); } });
  next.addEventListener("click", () => { if (current < steps.length - 1) { current += 1; render(); } });

  list.classList.add("is-interactive");
  controls.hidden = false;
  render();
}

showConnectionStatus();
setUpDnsStepper();
