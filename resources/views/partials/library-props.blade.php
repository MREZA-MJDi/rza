{{-- Decorative props for the Library desk (SVG symbols). Purely visual, aria-hidden where used. --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>
    <radialGradient id="g-glow" cx="50%" cy="55%" r="55%"><stop offset="0" stop-color="#fff0b8"/><stop offset=".55" stop-color="#e8a23a"/><stop offset="1" stop-color="#8a4a12" stop-opacity=".55"/></radialGradient>
    <linearGradient id="g-brass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f0cf86"/><stop offset=".5" stop-color="#b98a3a"/><stop offset="1" stop-color="#6a4a1a"/></linearGradient>
    <linearGradient id="g-liquid" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f1a53d"/><stop offset="1" stop-color="#8a3a10"/></linearGradient>

    <symbol id="p-lantern" viewBox="0 0 60 120">
      <path d="M30 2v12M22 14h16l-2 8H24z" fill="#2a1a10" stroke="#8a6a3c" stroke-width="1.5"/>
      <rect x="14" y="24" width="32" height="58" rx="4" fill="url(#g-glow)" stroke="url(#g-brass)" stroke-width="2.5"/>
      <path d="M14 24l-5-7h42l-5 7M30 24v58M14 53h32" stroke="url(#g-brass)" stroke-width="1.6" fill="none"/>
      <path d="M12 82h36l-4 9H16z" fill="#2a1a10" stroke="#8a6a3c" stroke-width="1.5"/>
      <ellipse cx="30" cy="54" rx="6" ry="14" fill="#fff6d0" opacity=".9"/>
    </symbol>

    <symbol id="p-elixir" viewBox="0 0 120 170">
      <rect x="44" y="4" width="32" height="24" rx="4" fill="#6a4a2a" stroke="#3a2410"/>
      <path d="M40 28h40l6 22c24 12 30 52 30 84 0 22-16 32-56 32S4 156 4 134c0-32 6-72 30-84z" fill="#ffffff12" stroke="#e6cf9f" stroke-width="2.5"/>
      <path d="M12 118c0-30 8-54 48-60 40 6 48 30 48 60 0 24-18 30-48 30s-48-6-48-30z" fill="url(#g-liquid)"/>
      <rect x="30" y="92" width="60" height="38" rx="3" fill="#1b110a" stroke="#d4a24e" stroke-width="1.5"/>
      <text x="60" y="118" text-anchor="middle" font-family="Cinzel,serif" font-style="italic" font-weight="700" font-size="22" fill="#e8c46a">RZA</text>
      <path d="M22 100c2 20 6 34 16 40" stroke="#fff" stroke-width="3" fill="none" opacity=".35"/>
    </symbol>

    <symbol id="p-quill" viewBox="0 0 120 200">
      <path d="M104 4C70 26 50 84 30 170c20-34 40-52 66-78-16 6-28 14-38 26 22-26 38-64 46-114z" fill="#2a2420" stroke="#8a7a68" stroke-width="2"/>
      <path d="M30 170L16 196" stroke="#8a7a68" stroke-width="2"/>
    </symbol>
    <symbol id="p-ink" viewBox="0 0 60 80">
      <path d="M14 74h32l4-34-8-8V16H18v16l-8 8z" fill="#0b0b0e" stroke="#6a5a4a" stroke-width="2"/>
      <rect x="22" y="6" width="16" height="12" fill="#6a4a2a"/>
    </symbol>

    <symbol id="p-books" viewBox="0 0 170 90">
      <rect x="10" y="52" width="150" height="34" rx="3" fill="#3a2214"/>
      <rect x="22" y="24" width="132" height="28" rx="3" fill="#5a2a1c"/>
      <rect x="40" y="4" width="100" height="20" rx="3" fill="#2a1a12"/>
      <path d="M20 64h130M30 38h112M50 14h80" stroke="url(#g-brass)" stroke-width="2"/>
    </symbol>

    <symbol id="p-globe" viewBox="0 0 100 100">
      <g fill="none" stroke="#d9a24e" stroke-width="2">
        <circle cx="50" cy="50" r="12" fill="#6a3a14"/>
        <ellipse cx="50" cy="50" rx="44" ry="16" transform="rotate(-25 50 50)"/>
        <ellipse cx="50" cy="50" rx="44" ry="16" transform="rotate(35 50 50)"/>
        <circle cx="50" cy="50" r="38" stroke-width="1"/>
      </g>
    </symbol>

    <symbol id="p-candle" viewBox="0 0 40 90">
      <path d="M20 4c6 8 7 14 0 20-7-6-6-12 0-20z" fill="#ffd27a"/>
      <path d="M20 12c3 4 3 7 0 10-3-3-3-6 0-10z" fill="#fff6d0"/>
      <rect x="8" y="26" width="24" height="56" rx="3" fill="#efe3cc"/>
      <path d="M8 26h24" stroke="#cdbd9f" stroke-width="3"/>
    </symbol>

    <symbol id="p-camera" viewBox="0 0 120 90">
      <rect x="6" y="22" width="108" height="62" rx="8" fill="#17110e" stroke="#8a6a3c" stroke-width="2"/>
      <rect x="38" y="10" width="40" height="14" rx="3" fill="#17110e" stroke="#8a6a3c" stroke-width="2"/>
      <circle cx="60" cy="54" r="22" fill="#0b0807" stroke="url(#g-brass)" stroke-width="4"/>
      <circle cx="60" cy="54" r="12" fill="#1c2a3a" stroke="#6a8aa8" stroke-width="2"/>
      <circle cx="52" cy="48" r="3" fill="#fff" opacity=".5"/>
      <rect x="14" y="30" width="14" height="8" rx="2" fill="#3a2a1a"/>
    </symbol>

    <symbol id="p-castle" viewBox="0 0 160 220">
      <g fill="none" stroke="#4a3a28" stroke-width="1.2">
        <path d="M20 210V120l10-8v-30l8-20 8 20v30l10 8v-60l10-26 10 26v60l12-12V70l10-30 10 30v36l14 8v96M80 210V90M98 210v-50M60 210v-70M130 210v-80M10 210h140"/>
        <path d="M38 62v-30M80 56V8M80 8l-3 10h6zM120 40V12M96 16l12 26M60 16l-10 26" stroke-width="1"/>
        <path d="M20 190q60-26 120 0" stroke-dasharray="3 3"/>
      </g>
    </symbol>
  </defs>
</svg>
