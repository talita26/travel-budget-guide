@extends('layouts.app')

@section('content')
<div style="min-height: 80vh; padding: 40px; background: linear-gradient(135deg,#f8fafc 0%,#eef2ff 100%)">
    <div style="max-width:1100px;margin:0 auto;">
        <div style="background:white;padding:30px;border-radius:12px;box-shadow:0 8px 30px rgba(31,41,55,0.06)">
            <h1 style="font-size:28px;font-weight:700;color:#0f172a;margin-bottom:10px;">👤 User Dashboard</h1>
            <p style="color:#6b7280;margin-bottom:20px;">Welcome back, {{ auth()->user()->name }} — here are some quick actions.</p>

            <div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:24px;">
                <a href="{{ route('profile.edit') }}" style="padding:10px 16px;background:#4f46e5;color:white;border-radius:8px;text-decoration:none;font-weight:600;">Edit Profile</a>
                <a href="{{ route('home') }}" style="padding:10px 16px;background:#e6eefc;color:#1e40af;border-radius:8px;text-decoration:none;font-weight:600;">Search Destinations</a>
            </div>

            <div style="margin-top:20px;">
                <h2 style="font-size:18px;font-weight:600;color:#0f172a;margin-bottom:12px;">Recent Searches</h2>
                <p style="color:#6b7280;">You don't have recent searches yet. Use the search form to find destinations.</p>
            </div>
        </div>
    </div>
</div>
@endsection
