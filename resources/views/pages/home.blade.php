@extends('layouts.app')
@section('title', 'Quarrywest')
@section('meta_description', 'Business Max is the operating desk Quarrywest uses in Doha for local business work: customers, stock, money, and the people on the desk.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Doha · Local business</p>
<h1>Business Max</h1>
<p>Business Max is the operating desk Quarrywest uses in Doha for local business work: customers, stock, money, and the people on the desk.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarrywest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarrywest keeps</h2>
<p class="lede">These six books are the operating record for Business Max. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Max</h3><p>Job title, Booked for, Due, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Max</h3><p>Account, Phone, Open balance, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarrywest</h3><p>Money record, Issued, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Doha</h3><p>Person, Shift, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Max</h3><p>Supplier, Supplier SKU, Last cost, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarrywest</h3><p>Entry, Time, Follow up, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarrywest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-max.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-max.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
