@extends('layouts.app')
@section('title', 'Yarrowforge')
@section('meta_description', 'In Amsterdam, Yarrowforge runs Tax Tracker Construction as the daily book of the site, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Construction</p>
<h1>Tax Tracker Construction</h1>
<p>In Amsterdam, Yarrowforge runs Tax Tracker Construction as the daily book of the site, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowforge keeps</h2>
<p class="lede">These six books are the operating record for Tax Tracker Construction. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Tax Tracker Construction</h3><p>Job code, Site, Percent done, Window start</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Tax Tracker Construction</h3><p>Account, Contact, Open balance, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowforge</h3><p>Payer, Net, Money state, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Role title, Hired, Hours this week, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Tax Tracker Construction</h3><p>Item, Next delivery, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowforge</h3><p>Witness, Cost impact, Visible to the team, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@tax-tracker-construction.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@tax-tracker-construction.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
