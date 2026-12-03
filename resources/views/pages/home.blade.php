@extends('layouts.app')
@section('title', 'Primeyard')
@section('meta_description', 'Primeyard keeps Permit Tracker on one screen so a construction team in Shanghai can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Construction</p>
<h1>Permit Tracker</h1>
<p>Primeyard keeps Permit Tracker on one screen so a construction team in Shanghai can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Primeyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Primeyard keeps</h2>
<p class="lede">These six books are the operating record for Permit Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Permit Tracker</h3><p>Job code, Site, Cost to date, Report date</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Permit Tracker</h3><p>Account, Contact, Open balance, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primeyard</h3><p>Payer, Paid, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Role title, Active, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Permit Tracker</h3><p>Supplier SKU, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primeyard</h3><p>Owner, Follow up, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Primeyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@permit-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@permit-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
