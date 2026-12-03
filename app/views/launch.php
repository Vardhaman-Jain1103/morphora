<?php /** @var string $launchAt */ ?>
<section class="launch-page" data-launch-page data-launch-at="<?= e($launchAt) ?>">
  <div class="launch-inner">
    <p class="mono launch-kicker">Morphora Spaces · Website launch</p>
    <h1 class="disp">A better way to <em>work starts here.</em></h1>
    <p class="launch-intro" data-launch-intro>Our new website goes live in</p>

    <div class="launch-clock" data-launch-clock role="timer" aria-label="Countdown until launch">
      <div class="launch-unit"><span data-launch-days>--</span><small>Days</small></div>
      <div class="launch-unit"><span data-launch-hours>--</span><small>Hours</small></div>
      <div class="launch-unit"><span data-launch-minutes>--</span><small>Minutes</small></div>
      <div class="launch-unit"><span data-launch-seconds>--</span><small>Seconds</small></div>
    </div>
    <p class="launch-date" data-launch-date>4 December 2026 · 5:30 AM IST</p>

    <div class="launch-live" data-launch-live aria-live="polite" hidden>
      <h2 class="disp">We’re <em>live.</em></h2>
      <p>Explore the new Morphora Spaces website.</p>
      <a class="launch-button" href="/">Explore the website <span aria-hidden="true">↗</span></a>
    </div>
  </div>
</section>
