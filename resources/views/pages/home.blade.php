@extends('layouts.app')
@section('title', 'Lumenloft')
@section('meta_description', 'Lumenloft in Dublin: For salon and wellness in Dublin, Lumenloft uses File Sharing Salon instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Salon and wellness</p>
<h1>File Sharing Salon</h1>
<p>Lumenloft in Dublin: For salon and wellness in Dublin, Lumenloft uses File Sharing Salon instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lumenloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lumenloft keeps</h2>
<p class="lede">These six books are the operating record for File Sharing Salon. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>File Sharing Salon</h3><p>Service, Stylist, Retail added, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · File Sharing Salon</h3><p>Account, Contact, Opened, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumenloft</h3><p>Payer, Due, Chase on, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Role title, Phone, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · File Sharing Salon</h3><p>Item, Last cost, Preferred, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumenloft</h3><p>Witness, Minutes, Visible to the team, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lumenloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@file-sharing-salon.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@file-sharing-salon.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
