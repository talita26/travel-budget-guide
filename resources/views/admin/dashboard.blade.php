@extends('layouts.app')

@section('content')
<div style="min-height: 100vh; background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); padding: 40px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Header -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 30px; margin-bottom: 30px; border-left: 5px solid #4f46e5;">
            <h1 style="font-size: 36px; font-weight: bold; color: #1f2937; margin-bottom: 5px;">
                🎛️ Admin Dashboard
            </h1>
            <p style="color: #6b7280;">Manage all destinations and content</p>
        </div>

        <!-- Stats Section -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
            <!-- Total Destinations Card -->
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 25px; border-top: 4px solid #4f46e5;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="color: #6b7280; font-size: 14px; margin-bottom: 8px;">Total Destinations</p>
                        <p style="font-size: 32px; font-weight: bold; color: #1f2937;">{{ $totalDestinations }}</p>
                    </div>
                    <div style="font-size: 48px; opacity: 0.2;">🌍</div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 25px; border-top: 4px solid #10b981;">
                <p style="color: #6b7280; font-size: 14px; margin-bottom: 15px;">Quick Actions</p>
                <a href="{{ route('admin.destinations.create') }}" style="display: inline-block; padding: 10px 20px; background: #10b981; color: white; text-decoration: none; border-radius: 6px; font-weight: 500; transition: all 0.3s;" onmouseover="this.style.background='#059669'" onmouseout="this.style.background='#10b981'">
                    ➕ Add Destination
                </a>
            </div>

            <!-- Manage Card -->
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 25px; border-top: 4px solid #f59e0b;">
                <p style="color: #6b7280; font-size: 14px; margin-bottom: 15px;">Management</p>
                <a href="{{ route('admin.destinations.index') }}" style="display: inline-block; padding: 10px 20px; background: #f59e0b; color: white; text-decoration: none; border-radius: 6px; font-weight: 500; transition: all 0.3s;" onmouseover="this.style.background='#d97706'" onmouseout="this.style.background='#f59e0b'">
                    📋 View All
                </a>
            </div>
        </div>

        <!-- Recent Destinations Table -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden;">
            <div style="padding: 25px; border-bottom: 1px solid #e5e7eb;">
                <h2 style="font-size: 22px; font-weight: bold; color: #1f2937;">📊 Recent Destinations</h2>
            </div>

            @if($destinations->count() > 0)
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #374151;">Name</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #374151;">Location</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #374151;">Category</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #374151;">Cost</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; color: #374151;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($destinations as $destination)
                            <tr style="border-bottom: 1px solid #e5e7eb; transition: all 0.3s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                                <td style="padding: 15px;">
                                    <p style="font-weight: 600; color: #1f2937;">{{ $destination->name }}</p>
                                </td>
                                <td style="padding: 15px; color: #6b7280;">{{ $destination->location }}</td>
                                <td style="padding: 15px;">
                                    <span style="background: #dbeafe; color: #1e40af; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        {{ $destination->category }}
                                    </span>
                                </td>
                                <td style="padding: 15px; font-weight: 600; color: #4f46e5;">${{ number_format($destination->estimated_cost) }}</td>
                                <td style="padding: 15px;">
                                    <a href="{{ route('admin.destinations.edit', $destination->id) }}" style="color: #4f46e5; text-decoration: none; font-weight: 500; transition: all 0.3s;" onmouseover="this.style.color='#7c3aed'" onmouseout="this.style.color='#4f46e5'">
                                        ✏️ Edit
                                    </a>
                                    |
                                    <form action="{{ route('admin.destinations.destroy', $destination->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="color: #ef4444; background: none; border: none; cursor: pointer; font-weight: 500; transition: all 0.3s; padding: 0;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#ef4444'">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div style="padding: 20px; border-top: 1px solid #e5e7eb; display: flex; justify-content: center;">
                    {{ $destinations->links() }}
                </div>
            @else
                <div style="padding: 40px; text-align: center;">
                    <p style="color: #6b7280; font-size: 16px;">No destinations yet. <a href="{{ route('admin.destinations.create') }}" style="color: #4f46e5; font-weight: 600;">Create one now</a></p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
