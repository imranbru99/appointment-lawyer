@extends('layouts.app')
@section('title', 'Lumengate')
@section('meta_description', 'Appointment Lawyer at Lumengate is how a Austin office opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Austin · Professional services</p>
<h1>Appointment Lawyer</h1>
<p>Appointment Lawyer at Lumengate is how a Austin office opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lumengate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lumengate keeps</h2>
<p class="lede">These six books are the operating record for Appointment Lawyer. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Appointment Lawyer</h3><p>Visit, Booked for, Fee, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Appointment Lawyer</h3><p>Account, Contact, Reference, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumengate</h3><p>Money record, Net, Money state, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Austin</h3><p>Person, Hired, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Appointment Lawyer</h3><p>Supplier, Next delivery, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumengate</h3><p>Entry, What happened, Severity, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lumengate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@appointment-lawyer.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@appointment-lawyer.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
