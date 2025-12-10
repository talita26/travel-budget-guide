@extends('layouts.app')

@section('content')
<div style="min-height: 80vh; padding: 40px; background: linear-gradient(135deg,#f8fafc 0%,#eef2ff 100%)">
    <div style="max-width:700px;margin:0 auto;">
        <div style="background:white;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);padding:30px;">
            <h1 style="font-size:24px;font-weight:700;color:#0f172a;margin-bottom:20px;">✏️ Edit Destination</h1>

            <form action="{{ route('admin.destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Destination Name</label>
                    <input type="text" name="name" value="{{ old('name', $destination->name) }}" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;" required>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Location</label>
                    <input type="text" name="location" value="{{ old('location', $destination->location) }}" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;" required>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Category</label>
                    <select name="category" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;" required>
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @if(old('category', $destination->category) === $cat) selected @endif>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Estimated Cost (USD)</label>
                    <input type="number" name="estimated_cost" step="0.01" value="{{ old('estimated_cost', $destination->estimated_cost) }}" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;" required>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Upload Image</label>
                    @if($destination->image)
                        <p style="color:#6b7280;margin-bottom:8px;font-size:14px;">Current: {{ $destination->image }}</p>
                    @endif
                    <input type="file" name="image" accept="image/*" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;">
                    <p style="color:#6b7280;margin-top:8px;font-size:12px;">Leave blank to keep existing image</p>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:600;color:#374151;margin-bottom:8px;">Description</label>
                    <textarea name="description" rows="4" style="width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px;">{{ old('description', $destination->description) }}</textarea>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:12px;">
                    <a href="{{ route('admin.destinations.index') }}" style="padding:10px 20px;background:#e5e7eb;color:#1f2937;border-radius:8px;text-decoration:none;font-weight:600;">Cancel</a>
                    <button type="submit" style="padding:10px 20px;background:#4f46e5;color:white;border:none;border-radius:8px;cursor:pointer;font-weight:600;">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
