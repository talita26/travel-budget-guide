@extends('layouts.app')

@section('content')
<div style="min-height: 80vh; padding: 40px; background: linear-gradient(135deg,#f8fafc 0%,#eef2ff 100%)">
    <div style="max-width:700px;margin:0 auto;">
        <div style="background:white;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);padding:30px;">
            <h1 style="font-size:24px;font-weight:700;color:#0f172a;margin-bottom:20px;">➕ Add New Destination</h1>

            <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Destination Name</label>
                    <input type="text" name="name" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;" required>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Location</label>
                    <input type="text" name="location" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;" required>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Category</label>
                    <select name="category" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;" required>
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Estimated Cost (USD)</label>
                    <input type="number" name="estimated_cost" step="0.01" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;" required>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Upload Image</label>
                    <input type="file" name="image" accept="image/*" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;" required>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Description</label>
                    <textarea name="description" rows="4" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;"></textarea>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:12px;">
                    <a href="{{ route('admin.destinations.index') }}" style="padding:10px 20px;background:#e5e7eb;color:#1f2937;border-radius:8px;text-decoration:none;font-weight:600;">Cancel</a>
                    <button type="submit" style="padding:10px 20px;background:#4f46e5;color:white;border:none;border-radius:8px;cursor:pointer;font-weight:600;">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
