(() => {
  const page = document.querySelector('[data-launch-page]');
  if (!page) return;

  const target = Date.parse(page.dataset.launchAt || '');
  const clock = page.querySelector('[data-launch-clock]');
  const live = page.querySelector('[data-launch-live]');
  const intro = page.querySelector('[data-launch-intro]');
  const date = page.querySelector('[data-launch-date]');

  if (!Number.isFinite(target)) {
    clock.hidden = true;
    intro.textContent = 'Launch time is unavailable. Please check back soon.';
    date.hidden = true;
    return;
  }

  const fields = {
    days: page.querySelector('[data-launch-days]'),
    hours: page.querySelector('[data-launch-hours]'),
    minutes: page.querySelector('[data-launch-minutes]'),
    seconds: page.querySelector('[data-launch-seconds]')
  };
  const pad = value => String(value).padStart(2, '0');
  let timer;

  function updateCountdown() {
    const remaining = Math.max(0, target - Date.now());
    if (remaining === 0) {
      clock.hidden = true;
      intro.hidden = true;
      date.hidden = true;
      live.hidden = false;
      window.clearInterval(timer);
      return;
    }

    const seconds = Math.floor(remaining / 1000);
    fields.days.textContent = pad(Math.floor(seconds / 86400));
    fields.hours.textContent = pad(Math.floor(seconds % 86400 / 3600));
    fields.minutes.textContent = pad(Math.floor(seconds % 3600 / 60));
    fields.seconds.textContent = pad(seconds % 60);
  }

  updateCountdown();
  timer = window.setInterval(updateCountdown, 1000);
})();
