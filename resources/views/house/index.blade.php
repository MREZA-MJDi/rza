@extends('layouts.house')
@section('content')

<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="b" viewBox="0 0 84 120"><rect x="32" y="2" width="20" height="14" rx="3" fill="#6a4a2a"/><path d="M34 16h16v16c20 8 28 30 28 56 0 22-14 30-36 30S6 110 6 88c0-26 8-48 28-56z" fill="#fff1" stroke="#e6cf9f" stroke-width="2"/><path d="M12 84c0-22 6-40 30-46 24 6 30 24 30 46 0 20-12 26-30 26S12 104 12 84z" fill="var(--c)" opacity=".92"/><path d="M20 70c2 24 6 34 14 38" stroke="#fff" stroke-width="3" fill="none" opacity=".35"/></symbol></svg>

<header class="hd">
 <a class="lg" href="#hall"><b>RZA</b> House</a>
 <nav id="nv" aria-label="Rooms"></nav>
 <button class="cart" id="cb" type="button" aria-label="Open order ledger">{{ __('Ledger') }} <i id="cn">0</i></button>
</header>

<main class="wrap">
<!-- HALL -->
@include('house.rooms.hall')

<!-- WORKSHOP -->
@include('house.rooms.workshop')

<!-- APOTHECARY -->
@include('house.rooms.apothecary')

<!-- OBSERVATORY -->
@include('house.rooms.observatory')

<!-- STUDY -->
@include('house.rooms.study')

<!-- POST OFFICE -->
@include('house.rooms.post')
</main>


@endsection