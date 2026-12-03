@extends('layouts.app')
@section('title', 'Yarrowmill')
@section('meta_description', 'Yarrowmill in Mumbai: For hospitality in Mumbai, Yarrowmill uses Restaurant Hotel Connector instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Hospitality</p>
<h1>Restaurant Hotel Connector</h1>
<p>Yarrowmill in Mumbai: For hospitality in Mumbai, Yarrowmill uses Restaurant Hotel Connector instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowmill keeps</h2>
<p class="lede">These six books are the operating record for Restaurant Hotel Connector. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant Hotel Connector</h3><p>Folio, Room, Checked in, Tax</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant Hotel Connector</h3><p>Guest, Folio, Nights, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowmill</h3><p>Money record, Net, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Person, Hired, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant Hotel Connector</h3><p>Supplier, Lead days, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowmill</h3><p>Entry, Closed, Severity, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-hotel-connector.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-hotel-connector.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
