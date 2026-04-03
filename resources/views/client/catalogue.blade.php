{{-- ============================================================
     E-Pharma — Catalogue des médicaments
     Styling only — logic untouched
     ============================================================ --}}

<style>
  /* ── Google Fonts ── */
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap');

  /* ── Design tokens (matched to screenshot) ── */
  :root {
    --bg-page      : #ddeef8;          /* light blue page background   */
    --bg-card      : #ffffff;
    --bg-input     : #ffffff;
    --bg-dropdown  : #ffffff;
    --primary      : #1a7fcf;          /* E-Pharma blue                */
    --primary-dark : #155fa0;
    --primary-light: #e8f4fd;
    --accent       : #38bdf8;          /* headline cyan accent         */
    --text-dark    : #0f2744;
    --text-body    : #4a6080;
    --text-muted   : #8aa0b8;
    --border       : #cfe2f3;
    --radius-card  : 18px;
    --radius-btn   : 10px;
    --shadow-card  : 0 4px 24px rgba(26,127,207,.10);
    --shadow-hover : 0 8px 32px rgba(26,127,207,.18);
    --font-main    : 'DM Sans', sans-serif;
    --transition   : .22s cubic-bezier(.4,0,.2,1);
  }

  /* ── Reset ── */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family : var(--font-main);
    background  : var(--bg-page);
    color       : var(--text-dark);
    min-height  : 100vh;
  }

  /* ════════════════════════════════════════════
     CATALOGUE SECTION WRAPPER
  ════════════════════════════════════════════ */
  .catalogue-section {
    max-width : 1160px;
    margin    : 0 auto;
    padding   : 56px 24px 80px;
  }

  /* ── Section heading ── */
  .catalogue-section h2 {
    font-family  : var(--font-main);
    font-size    : clamp(1.6rem, 3vw, 2.2rem);
    font-weight  : 700;
    color        : var(--text-dark);
    margin-bottom: 32px;
    letter-spacing: -.02em;
    position     : relative;
    display      : inline-block;
  }
  .catalogue-section h2::after {
    content   : '';
    display   : block;
    width     : 52px;
    height    : 4px;
    border-radius: 2px;
    background: var(--primary);
    margin-top: 8px;
  }

  /* ════════════════════════════════════════════
     SEARCH BAR
  ════════════════════════════════════════════ */
  .search-wrapper {
    position     : relative;
    max-width    : 540px;
    margin-bottom: 12px;
  }
  .search-wrapper::before {
    content    : '';
    position   : absolute;
    left       : 16px;
    top        : 50%;
    transform  : translateY(-50%);
    width      : 18px;
    height     : 18px;
    background : url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' stroke='%231a7fcf' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' viewBox='0 0 24 24'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E") center/contain no-repeat;
    pointer-events: none;
  }

  #search {
    width          : 100%;
    padding        : 13px 18px 13px 44px;
    border         : 1.5px solid var(--border);
    border-radius  : var(--radius-btn);
    background     : var(--bg-input);
    font-family    : var(--font-main);
    font-size      : .97rem;
    color          : var(--text-dark);
    box-shadow     : 0 2px 8px rgba(26,127,207,.07);
    transition     : border-color var(--transition), box-shadow var(--transition);
    outline        : none;
  }
  #search::placeholder { color: var(--text-muted); }
  #search:focus {
    border-color : var(--primary);
    box-shadow   : 0 0 0 3px rgba(26,127,207,.15);
  }

  /* ── Autocomplete dropdown ── */
  #results {
    position     : absolute;
    top          : calc(100% + 6px);
    left         : 0;
    right        : 0;
    background   : var(--bg-dropdown);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-btn);
    box-shadow   : var(--shadow-card);
    overflow     : hidden;
    z-index      : 100;
  }
  #results div {
    padding    : 11px 18px;
    font-size  : .93rem;
    color      : var(--text-dark);
    cursor     : pointer;
    transition : background var(--transition);
    border-bottom: 1px solid var(--border);
  }
  #results div:last-child { border-bottom: none; }
  #results div:hover { background: var(--primary-light); color: var(--primary); }

  /* ════════════════════════════════════════════
     SUCCESS MESSAGE
  ════════════════════════════════════════════ */
  #msg {
    display      : flex;
    align-items  : center;
    gap          : 10px;
    background   : #e6f7ee;
    color        : #1a7a3f;
    border       : 1px solid #a3d9b8;
    border-radius: var(--radius-btn);
    padding      : 12px 18px;
    font-size    : .93rem;
    font-weight  : 500;
    margin-bottom: 24px;
    max-width    : 540px;
    animation    : fadeIn .3s ease;
  }
  #msg::before {
    content    : '✓';
    display    : inline-flex;
    align-items: center;
    justify-content: center;
    width      : 22px;
    height     : 22px;
    background : #1a7a3f;
    color      : #fff;
    border-radius: 50%;
    font-size  : .75rem;
    flex-shrink: 0;
  }

  /* ════════════════════════════════════════════
     MEDICATIONS GRID
  ════════════════════════════════════════════ */
  .med-grid {
    display              : grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap                  : 24px;
    margin-top           : 32px;
  }

  /* ── Medication card ── */
  .med-card {
    background   : var(--bg-card);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-card);
    padding      : 28px 26px 22px;
    box-shadow   : var(--shadow-card);
    display      : flex;
    flex-direction: column;
    gap          : 10px;
    transition   : transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    position     : relative;
    overflow     : hidden;
  }
  .med-card::before {
    content   : '';
    position  : absolute;
    top       : 0; left: 0; right: 0;
    height    : 4px;
    background: linear-gradient(90deg, var(--primary), var(--accent));
    opacity   : 0;
    transition: opacity var(--transition);
  }
  .med-card:hover {
    transform   : translateY(-4px);
    box-shadow  : var(--shadow-hover);
    border-color: var(--primary);
  }
  .med-card:hover::before { opacity: 1; }

  /* Card icon badge */
  .med-icon {
    width      : 44px;
    height     : 44px;
    border-radius: 12px;
    background : var(--primary-light);
    display    : flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 4px;
    flex-shrink: 0;
  }
  .med-icon svg { width: 22px; height: 22px; stroke: var(--primary); }

  .med-card h3 {
    font-size  : 1.08rem;
    font-weight: 700;
    color      : var(--text-dark);
    line-height: 1.3;
    margin     : 0;
  }

  .med-desc {
    font-size  : .89rem;
    color      : var(--text-body);
    line-height: 1.55;
    flex-grow  : 1;
  }

  /* Meta row (price + pharmacy) */
  .med-meta {
    display       : flex;
    align-items   : center;
    justify-content: space-between;
    gap           : 8px;
    flex-wrap     : wrap;
    padding-top   : 10px;
    border-top    : 1px solid var(--border);
    margin-top    : 4px;
  }

  .med-price {
    font-size  : 1.1rem;
    font-weight: 700;
    color      : var(--primary);
    white-space: nowrap;
  }

  .med-pharmacy {
    font-size  : .82rem;
    color      : var(--text-muted);
    display    : flex;
    align-items: center;
    gap        : 4px;
  }
  .med-pharmacy svg { width: 14px; height: 14px; stroke: var(--text-muted); }

  /* Commander button */
  .btn-commander {
    display        : inline-flex;
    align-items    : center;
    justify-content: center;
    gap            : 7px;
    width          : 100%;
    padding        : 12px 20px;
    margin-top     : 14px;
    background     : var(--primary);
    color          : #fff;
    border         : none;
    border-radius  : var(--radius-btn);
    font-family    : var(--font-main);
    font-size      : .94rem;
    font-weight    : 600;
    cursor         : pointer;
    transition     : background var(--transition), transform var(--transition), box-shadow var(--transition);
    box-shadow     : 0 2px 10px rgba(26,127,207,.25);
    letter-spacing : .01em;
  }
  .btn-commander:hover {
    background : var(--primary-dark);
    box-shadow : 0 4px 16px rgba(26,127,207,.35);
    transform  : translateY(-1px);
  }
  .btn-commander:active { transform: translateY(0); }
  .btn-commander svg { width: 16px; height: 16px; stroke: #fff; }

  /* ════════════════════════════════════════════
     KEYFRAMES
  ════════════════════════════════════════════ */
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .med-card {
    animation: fadeIn .35s ease both;
  }

  /* ── Responsive ── */
  @media (max-width: 600px) {
    .catalogue-section { padding: 36px 16px 60px; }
    .med-grid { grid-template-columns: 1fr; }
  }
</style>

{{-- ============================================================
     CATALOGUE SECTION — HTML (logic unchanged)
     ============================================================ --}}
<section class="catalogue-section">

  <h2>Catalogue des médicaments</h2>

  {{-- ── Search ── --}}
  <div class="search-wrapper">
    <input type="text" id="search" placeholder="Rechercher un médicament…">
    <div id="results" style="background:white;"></div>
  </div>

  {{-- ── Success message ── --}}
  @if(session('success'))
    <div id="msg" style="color:green; background:#d4edda; padding:10px; border-radius:5px;">
      {{ session('success') }}
    </div>
    <script>
      setTimeout(() => {
        document.getElementById('msg').style.display = 'none';
      }, 3000);
    </script>
  @endif

  {{-- ── Medications grid ── --}}
  <div class="med-grid">
    @foreach($medications as $med)
      <div class="med-card">

        {{-- Icon badge --}}
        <div class="med-icon">
          <svg fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18"/>
          </svg>
        </div>

        <h3>{{ $med->name }}</h3>
        <p class="med-desc">{{ $med->description }}</p>

        <div class="med-meta">
          <span class="med-price">{{ $med->price }} DH</span>
          <span class="med-pharmacy">
            <svg fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            {{ $med->pharmacy->name }}
          </span>
        </div>

        <form action="{{ route('orders.store') }}" method="POST">
          @csrf
          <input type="hidden" name="medication_id" value="{{ $med->id }}">
          <button type="submit" class="btn-commander">
            <svg fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
              <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
            Commander
          </button>
        </form>

      </div>
    @endforeach
  </div>

</section>

{{-- ── Autocomplete JS (unchanged) ── --}}
<script>
document.getElementById('search').addEventListener('keyup', function () {
  let query = this.value;
  if (query.length === 0) {
    document.getElementById('results').innerHTML = '';
    return;
  }
  fetch(`/search-medications?search=${query}`)
    .then(res => res.json())
    .then(data => {
      let html = '';
      data.forEach(med => {
        html += `
          <div style="padding:5px; cursor:pointer;"
               onclick="selectMed('${med.name}', ${med.id})">
               ${med.name}
          </div>`;
      });
      document.getElementById('results').innerHTML = html;
    });
});

function selectMed(name, id) {
  document.getElementById('search').value = name;
  window.location.href = "{{ route('client.catalogue') }}?selected=" + id;
}
</script>