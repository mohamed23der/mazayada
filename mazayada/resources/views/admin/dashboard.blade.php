@extends('layouts.admin')

@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم')

@section('content')

{{-- Stat Tiles --}}
<div class="tiles-4">
    <div class="tile ic-mint">
        <div class="tile-body">
            <span class="num" style="font-size:2rem;font-weight:700">{{ number_format($stats['total_users']) }}</span>
            <span class="tile-label">إجمالي المستخدمين</span>
        </div>
        <div class="tile-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
    </div>

    <div class="tile ic-gold">
        <div class="tile-body">
            <span class="num" style="font-size:2rem;font-weight:700">{{ number_format($stats['pending_kyc']) }}</span>
            <span class="tile-label">طلبات التحقق المعلّقة</span>
        </div>
        <div class="tile-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
    </div>

    <div class="tile ic-blue">
        <div class="tile-body">
            <span class="num" style="font-size:2rem;font-weight:700">{{ number_format($stats['active_auctions']) }}</span>
            <span class="tile-label">المزايدات النشطة</span>
        </div>
        <div class="tile-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        </div>
    </div>

    <div class="tile ic-rose">
        <div class="tile-body">
            <span class="num" style="font-size:2rem;font-weight:700">{{ number_format($stats['total_bids']) }}</span>
            <span class="tile-label">إجمالي العروض</span>
        </div>
        <div class="tile-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
        </div>
    </div>
</div>

@endsection
