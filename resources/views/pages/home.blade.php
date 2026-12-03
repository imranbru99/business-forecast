@extends('layouts.app')
@section('title', 'Willowpoint')
@section('meta_description', 'Open Willowpoint when the desk in Casablanca needs Business Forecast handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Local business</p>
<h1>Business Forecast</h1>
<p>Open Willowpoint when the desk in Casablanca needs Business Forecast handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Willowpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Willowpoint keeps</h2>
<p class="lede">These six books are the operating record for Business Forecast. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Forecast</h3><p>Job title, Booked for, Due, Finished</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Forecast</h3><p>Account, Phone, City, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowpoint</h3><p>Money record, Payer, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Person, Role title, Hourly rate, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Forecast</h3><p>Supplier, Item, Last cost, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowpoint</h3><p>Entry, Happened, Follow up, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Willowpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-forecast.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-forecast.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
