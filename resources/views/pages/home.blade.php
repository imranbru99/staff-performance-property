@extends('layouts.app')
@section('title', 'Beacontable')
@section('meta_description', 'Staff Performance Property at Beacontable is how a Dublin portfolio opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Real estate</p>
<h1>Staff Performance Property</h1>
<p>Staff Performance Property at Beacontable is how a Dublin portfolio opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Beacontable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Beacontable keeps</h2>
<p class="lede">These six books are the operating record for Staff Performance Property. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Staff Performance Property</h3><p>Property code, Address, Available, Keys ready</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Staff Performance Property</h3><p>Account, Contact, Customer since, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Beacontable</h3><p>Currency, Late fee, Money note, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Skill, Overtime ok, Emergency contact, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Staff Performance Property</h3><p>Ships from, Supply note, Tax number, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Beacontable</h3><p>Witness, Minutes, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Beacontable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@staff-performance-property.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@staff-performance-property.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
