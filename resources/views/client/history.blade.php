@extends('layouts.app')
@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

  :root {
    --bg-page      : #ddeef8;
    --bg-card      : #ffffff;
    --primary      : #1a7fcf;
    --primary-dark : #155fa0;
    --primary-light: #e8f4fd;
    --text-dark    : #0f2744;
    --text-body    : #4a6080;
    --text-muted   : #8aa0b8;
    --border       : #cfe2f3;
    --radius-card  : 18px;
    --radius-btn   : 10px;
    --shadow-card  : 0 4px 24px rgba(26,127,207,.10);
    --shadow-hover : 0 8px 32px rgba(26,127,207,.18);
    --font         : 'DM Sans', sans-serif;
    --transition   : .22s cubic-bezier(.4,0,.2,1);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: var(--font);
    background : var(--bg-page);
    color      : var(--text-dark);
    min-height : 100vh;
    padding    : 48px 20px 80px;
  }

  /* ── Wrapper ── */
  .orders-wrapper {
    max-width     : 720px;
    margin        : 0 auto;
    display       : flex;
    flex-direction: column;
    gap           : 20px;
  }

  /* ── Page title ── */
  .orders-wrapper h1 {
    font-size    : clamp(1.6rem, 3vw, 2.1rem);
    font-weight  : 700;
    color        : var(--text-dark);
    text-align   : center;
    letter-spacing: -.02em;
  }
  .orders-wrapper h1 span { color: var(--primary); }

  /* ── Order card ── */
  .order-card {
    background   : var(--bg-card);
    border       : 1.5px solid var(--border);
    border-radius: var(--radius-card);
    padding      : 24px 28px;
    box-shadow   : var(--shadow-card);
    display      : flex;
    align-items  : center;
    gap          : 20px;
    transition   : transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    animation    : fadeIn .35s ease both;
    position     : relative;
    overflow     : hidden;
  }
  .order-card::before {
    content   : '';
    position  : absolute;
    top: 0; left: 0; right: 0;
    height    : 4px;
    background: linear-gradient(90deg, var(--primary), #38bdf8);
    opacity   : 0;
    transition: opacity var(--transition);
  }
  .order-card:hover {
    transform   : translateY(-4px);
    box-shadow  : var(--shadow-hover);
    border-color: var(--primary);
  }
  .order-card:hover::before { opacity: 1; }

  /* ── Icon badge ── */
  .order-icon {
    width         : 48px; height: 48px;
    border-radius : 13px;
    background    : var(--primary-light);
    display       : flex;
    align-items   : center;
    justify-content: center;
    flex-shrink   : 0;
    font-size     : 1.35rem;
  }

  /* ── Card body ── */
  .order-body { flex-grow: 1; }

  .order-name {
    font-size  : 1.05rem;
    font-weight: 700;
    color      : var(--text-dark);
    margin-bottom: 8px;
  }

  .order-meta {
    display  : flex;
    flex-wrap: wrap;
    gap      : 10px;
  }

  .meta-pill {
    display      : inline-flex;
    align-items  : center;
    gap          : 5px;
    background   : var(--primary-light);
    color        : var(--text-body);
    border-radius: 20px;
    padding      : 4px 12px;
    font-size    : .82rem;
    font-weight  : 500;
    border       : 1px solid var(--border);
  }
  .meta-pill svg {
    width: 13px; height: 13px;
    stroke: var(--primary);
    flex-shrink: 0;
  }

  /* ── Status badge ── */
  .status-badge {
    display      : inline-flex;
    align-items  : center;
    gap          : 5px;
    border-radius: 20px;
    padding      : 4px 13px;
    font-size    : .82rem;
    font-weight  : 600;
    white-space  : nowrap;
    flex-shrink  : 0;
  }
  .status-badge::before {
    content      : '';
    display      : block;
    width        : 7px; height: 7px;
    border-radius: 50%;
  }

  /* status colours */
  .status-pending   { background: #fff8e1; color: #b45309; border: 1px solid #fde68a; }
  .status-pending::before   { background: #f59e0b; }
  .status-confirmed { background: #e6f7ee; color: #1a7a3f; border: 1px solid #a3d9b8; }
  .status-confirmed::before { background: #22c55e; }
  .status-delivered { background: #e8f4fd; color: var(--primary); border: 1px solid var(--border); }
  .status-delivered::before { background: var(--primary); }
  .status-cancelled { background: #fff0f0; color: #c0392b; border: 1px solid #f5b7b1; }
  .status-cancelled::before { background: #ef4444; }
  .status-default   { background: var(--primary-light); color: var(--text-body); border: 1px solid var(--border); }
  .status-default::before   { background: var(--text-muted); }

  /* ── Empty state ── */
  .empty-state {
    display       : flex;
    flex-direction: column;
    align-items   : center;
    gap           : 12px;
    padding       : 60px 24px;
    background    : var(--bg-card);
    border        : 1.5px solid var(--border);
    border-radius : var(--radius-card);
    box-shadow    : var(--shadow-card);
    color         : var(--text-muted);
    font-size     : 1rem;
    font-weight   : 500;
    text-align    : center;
  }
  .empty-state .empty-icon {
    font-size: 2.5rem;
    opacity  : .55;
  }

  /* ── Animation ── */
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 540px) {
    .order-card   { flex-direction: column; align-items: flex-start; gap: 14px; }
    .status-badge { align-self: flex-start; }
    body          { padding: 32px 14px 60px; }
  }
</style>

<div class="orders-wrapper">

 <h1>Historique des <span>commandes</span></h1>

@php
$grouped = $paid->groupBy(function($order) {
    return $order->updated_at->format('d/m/Y H:i');
});
@endphp

@forelse($grouped as $date => $ordersGroup)

  <div style="border:2px solid #000; margin:15px; padding:10px; border-radius:10px; background:#f9f9f9;">

    <h3 style="margin-bottom:10px;">
      🧾 Commande du {{ $date }}
    </h3>

    @foreach($ordersGroup as $order)

      @php
        $statusClass = match(strtolower($order->status ?? '')) {
          'en attente', 'pending'   => 'status-pending',
          'confirmé',   'confirmed' => 'status-confirmed',
          'livré',      'delivered' => 'status-delivered',
          'annulé',     'cancelled' => 'status-cancelled',
          default                   => 'status-default',
        };
      @endphp

      <div class="order-card" style="border:1px solid #ccc; margin:8px; padding:10px;">

        <div class="order-body">
          <div class="order-name">{{ $order->medication->name }}</div>

          <div class="order-meta">
            <span class="meta-pill">Qté : {{ $order->quantity }}</span>
            <span class="meta-pill">{{ $order->total_price }} DH</span>
          </div>
        </div>

        <span class="status-badge {{ $statusClass }}">
          {{ $order->status }}
        </span>

      </div>

    @endforeach

    {{-- TOTAL ديال commande --}}
    @php
      $total = $ordersGroup->sum('total_price');
    @endphp

    <div style="margin-top:10px; font-weight:bold;">
      Total commande: {{ $total }} DH
    </div>

  </div>

@empty

  <div class="empty-state">
    <p>Aucune commande passée</p>
  </div>

@endforelse