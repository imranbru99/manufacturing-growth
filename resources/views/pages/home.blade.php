@extends('layouts.app')
@section('title', 'Sablehouse')
@section('meta_description', 'Sablehouse keeps Manufacturing Growth on one screen so a manufacturing team in Buenos Aires can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Manufacturing</p>
<h1>Manufacturing Growth</h1>
<p>Sablehouse keeps Manufacturing Growth on one screen so a manufacturing team in Buenos Aires can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Sablehouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Sablehouse keeps</h2>
<p class="lede">These six books are the operating record for Manufacturing Growth. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manufacturing Growth</h3><p>Work order, Batch, Good quantity, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manufacturing Growth</h3><p>Account, Contact, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sablehouse</h3><p>Payer, Issued, Paid, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Role title, Shift, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manufacturing Growth</h3><p>Item, Pack quantity, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sablehouse</h3><p>Owner, Follow up, Severity, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Sablehouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@manufacturing-growth.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@manufacturing-growth.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
