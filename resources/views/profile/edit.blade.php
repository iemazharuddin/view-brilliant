@extends('layouts.app')

@section('title', 'My Profile')
@section('page_title', 'My Profile')
@section('page_subtitle', 'Manage your account settings')

@push('styles')
{{-- Alpine: delete-account modal ke liye zaroori hai (agar layout mein pehle se nahi hai) --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
<style>
    .hero { position:relative; overflow:hidden; border-radius:24px; padding:32px; color:#fff; background:
        radial-gradient(60% 90% at 100% 0%, rgba(61,90,254,.55), transparent 60%),
        radial-gradient(40% 70% at 0% 100%, rgba(25,211,162,.18), transparent 60%), #0b1020; }
    .hero::before { content:""; position:absolute; inset:0; opacity:.45; background-image:linear-gradient(rgba(255,255,255,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.05) 1px,transparent 1px); background-size:40px 40px; -webkit-mask-image:radial-gradient(70% 90% at 70% 40%,#000,transparent); mask-image:radial-gradient(70% 90% at 70% 40%,#000,transparent); }
    .hero > * { position:relative; }
    .hero-badge { display:inline-flex; align-items:center; gap:8px; padding:6px 12px; border-radius:999px; font-size:10px; font-weight:800; letter-spacing:1.5px; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2); color:#e0e7ff; }
    @media (max-width:639px) { .hero { padding:24px; } }

    .card.danger { border-color:rgba(239,68,68,.35); }

    /* Breeze partials ko theme ke saath match karna */
    .vb-form header { display:none; }
    .vb-form label { font-size:12px; font-weight:700; color:var(--txt); }
    .vb-form input:not([type=checkbox]):not([type=radio]) { width:100%; border-radius:12px !important; border:1px solid var(--line) !important; background:var(--soft) !important; color:var(--txt) !important; padding:.65rem .9rem !important; font-size:13px; }
    .vb-form input:not([type=checkbox]):not([type=radio]):focus { outline:none; border-color:#3d5afe !important; box-shadow:0 0 0 4px rgba(61,90,254,.18) !important; }
    .vb-form p, .vb-form .text-gray-600, .vb-form .text-gray-800, .vb-form .text-gray-900 { color:var(--mut); }
    .vb-form button[type=submit]:not(.bg-red-600) { background:linear-gradient(135deg,#3d5afe,#6d5dfc) !important; border-radius:12px !important; padding:.7rem 1.3rem !important; font-size:11px !important; font-weight:800 !important; letter-spacing:.08em; color:#fff !important; border:0 !important; box-shadow:0 10px 22px -10px rgba(61,90,254,.8); transition:transform .15s ease, filter .15s ease; }
    .vb-form button[type=submit]:not(.bg-red-600):hover { transform:translateY(-2px); filter:brightness(1.08); }
    .vb-form .bg-red-600 { border-radius:12px !important; font-weight:800; box-shadow:0 10px 22px -10px rgba(220,38,38,.8); }
</style>
@endpush

@section('content')
@php
    // Layout ke variables child section mein nahi milte, isliye yahan define kiye hain
    $user        = auth()->user();
    $memberSince = $user?->created_at?->format('M Y') ?? '—';
@endphp

<!-- Profile hero -->
<section class="hero">
    <div class="grid items-center gap-6 md:grid-cols-[auto_1fr]">
        <span class="grid h-24 w-24 place-items-center rounded-3xl bg-gradient-to-br from-brand-500 to-violet-500 text-4xl font-extrabold text-white shadow-xl shadow-brand-500/40">
            {{ strtoupper(substr($user?->name ?? 'A', 0, 1)) }}
        </span>
        <div>
            <span class="hero-badge"><i class="fa-solid fa-user-shield"></i> MY PROFILE</span>
            <h1 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $user?->name ?? 'Admin' }}</h1>
            <p class="mt-1 text-sm text-slate-300">{{ $user?->email ?? '—' }}</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <span class="hero-badge"><i class="fa-solid {{ $user?->email_verified_at ? 'fa-circle-check' : 'fa-clock' }}"></i> {{ $user?->email_verified_at ? 'EMAIL VERIFIED' : 'EMAIL PENDING' }}</span>
                <span class="hero-badge"><i class="fa-solid fa-calendar-days"></i> MEMBER SINCE {{ strtoupper($memberSince) }}</span>
            </div>
        </div>
    </div>
</section>

<div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
    <!-- Profile information -->
    <section class="card p-6" style="--a:#3d5afe">
        <div class="mb-5 flex items-center gap-4">
            <span class="chipi h-12 w-12 text-lg"><i class="fa-solid fa-user-pen"></i></span>
            <div>
                <h2 class="sec-title">Profile Information</h2>
                <p class="muted mt-0.5 text-xs">Update your name and email address.</p>
            </div>
        </div>
        <div class="vb-form">
            @include('profile.partials.update-profile-information-form')
        </div>
    </section>

    <!-- Password -->
    <section class="card p-6" style="--a:#8b5cf6">
        <div class="mb-5 flex items-center gap-4">
            <span class="chipi h-12 w-12 text-lg"><i class="fa-solid fa-lock"></i></span>
            <div>
                <h2 class="sec-title">Update Password</h2>
                <p class="muted mt-0.5 text-xs">Use a long, random password to stay secure.</p>
            </div>
        </div>
        <div class="vb-form">
            @include('profile.partials.update-password-form')
        </div>
    </section>
</div>

<!-- Danger zone -->
<section class="card danger p-6" style="--a:#ef4444">
    <div class="mb-5 flex items-center gap-4">
        <span class="chipi h-12 w-12 text-lg"><i class="fa-solid fa-trash-can"></i></span>
        <div>
            <h2 class="sec-title">Delete Account</h2>
            <p class="muted mt-0.5 text-xs">Once deleted, all your data is permanently removed. Download anything you need first.</p>
        </div>
    </div>
    <div class="vb-form">
        @include('profile.partials.delete-user-form')
    </div>
</section>
@endsection