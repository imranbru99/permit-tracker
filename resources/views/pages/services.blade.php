@extends('layouts.app')
@section('title', 'Permit Tracker')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Primeyard keeps Permit Tracker on one screen so a construction team in Shanghai can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Permit Tracker</h3><p>Job code, Site, Cost to date, Report date</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Permit Tracker</h3><p>Account, Contact, Open balance, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primeyard</h3><p>Payer, Paid, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Role title, Active, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Permit Tracker</h3><p>Supplier SKU, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primeyard</h3><p>Owner, Follow up, Closed, What happened</p></div></a></div>
</div></section>
@endsection
