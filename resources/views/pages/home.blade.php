@extends('layouts.app')
@section('title', 'Pebblebarn')
@section('meta_description', 'For wholesale in Medellin, Pebblebarn uses Wholesale Compliance instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Wholesale</p>
<h1>Wholesale Compliance</h1>
<p>For wholesale in Medellin, Pebblebarn uses Wholesale Compliance instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pebblebarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pebblebarn keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Compliance. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Compliance</h3><p>Control, Rule reference, Findings, Window end</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Compliance</h3><p>Account, Contact, Priority, External reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pebblebarn</h3><p>Currency, Late fee, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Station, Overtime ok, Shift, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Compliance</h3><p>Supplier SKU, Lead days, Preferred, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pebblebarn</h3><p>Next step, Extra note, Time, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pebblebarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-compliance.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-compliance.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
