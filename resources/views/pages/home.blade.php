@extends('layouts.app')
@section('title', 'Lanternpoint')
@section('meta_description', 'In Lisbon, Lanternpoint runs Business Calendar as the daily book of the desk, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lisbon · Local business</p>
<h1>Business Calendar</h1>
<p>In Lisbon, Lanternpoint runs Business Calendar as the daily book of the desk, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lanternpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lanternpoint keeps</h2>
<p class="lede">These six books are the operating record for Business Calendar. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Calendar</h3><p>Job title, Booked for, Charge, Balance</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Calendar</h3><p>Account, Phone, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lanternpoint</h3><p>Money record, Payer, Issued, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Person, Role title, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Calendar</h3><p>Supplier, Item, Pack quantity, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lanternpoint</h3><p>Entry, Happened, Location, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lanternpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-calendar.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-calendar.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
