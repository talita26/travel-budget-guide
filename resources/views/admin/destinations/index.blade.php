@extends('layouts.app')

@section('content')
<div style="min-height: 80vh; padding: 40px; background: linear-gradient(135deg,#f8fafc 0%,#eef2ff 100%)">
    <div style="max-width:1200px;margin:0 auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;">
            <h1 style="font-size:28px;font-weight:700;color:#0f172a;">📍 Manage Destinations</h1>
            <a href="{{ route('admin.destinations.create') }}" style="padding:10px 20px;background:#4f46e5;color:white;border-radius:8px;text-decoration:none;font-weight:600;">+ Add Destination</a>
        </div>

        <div style="background:white;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);overflow:hidden;">
            <table style="width:100%;border-collapse:collapse;">
                <thead style="background:#f3f4f6;border-bottom:2px solid #e5e7eb;">
                    <tr>
                        <th style="padding:12px 16px;text-align:left;font-weight:600;color:#374151;">Image</th>
                        <th style="padding:12px 16px;text-align:left;font-weight:600;color:#374151;">Name</th>
                        <th style="padding:12px 16px;text-align:left;font-weight:600;color:#374151;">Category</th>
                        <th style="padding:12px 16px;text-align:left;font-weight:600;color:#374151;">Location</th>
                        <th style="padding:12px 16px;text-align:left;font-weight:600;color:#374151;">Cost (USD)</th>
                        <th style="padding:12px 16px;text-align:left;font-weight:600;color:#374151;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($destinations as $d)
                    <tr style="border-bottom:1px solid #e5e7eb;transition:all 0.2s ease;">
                        <td style="padding:12px 16px;">
                            <img src="{{ asset('storage/'.$d->image) }}" style="width:50px;height:50px;border-radius:8px;object-fit:cover;border:1px solid #e5e7eb;">
                        </td>
                        <td style="padding:12px 16px;font-weight:500;color:#0f172a;">{{ $d->name }}</td>
                        <td style="padding:12px 16px;color:#6b7280;">{{ $d->category }}</td>
                        <td style="padding:12px 16px;color:#6b7280;">{{ $d->location }}</td>
                        <td style="padding:12px 16px;color:#059669;font-weight:600;">${{ number_format($d->estimated_cost, 2) }}</td>
                        <td style="padding:12px 16px;">
                            <div style="display:flex;gap:10px;">
                                <a href="{{ route('admin.destinations.edit', $d->id) }}" style="color:#4f46e5;text-decoration:none;font-weight:500;padding:4px 8px;border-radius:4px;transition:all 0.2s ease;">✏️ Edit</a>
                                <form action="{{ route('admin.destinations.destroy', $d->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Are you sure you want to delete this destination?')" style="background:none;border:none;color:#dc2626;cursor:pointer;font-weight:500;padding:4px 8px;border-radius:4px;transition:all 0.2s ease;">🗑️ Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding:20px;text-align:center;color:#6b7280;">No destinations found. <a href="{{ route('admin.destinations.create') }}" style="color:#4f46e5;text-decoration:none;font-weight:600;">Create one now</a></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($destinations->hasPages())
        <div style="margin-top:20px;display:flex;justify-content:center;gap:10px;">
            {{ $destinations->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
