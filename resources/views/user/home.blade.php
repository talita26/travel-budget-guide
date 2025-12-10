@extends('layouts.app')

@section('content')
<div style="min-height: 100vh; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); padding: 50px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Welcome Header -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 40px; margin-bottom: 40px; text-align: center;">
            <h1 style="font-size: 36px; font-weight: bold; color: #1f2937; margin-bottom: 10px;">
                👋 Welcome, {{ auth()->user()->name }}!
            </h1>
            <p style="font-size: 18px; color: #6b7280; margin-bottom: 20px;">
                Ready to find your next amazing travel destination?
            </p>
        </div>

        <!-- Search Form -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 20px 25px rgba(0,0,0,0.1); padding: 40px; margin-bottom: 50px;">
            <h2 style="font-size: 24px; font-weight: bold; color: #1f2937; margin-bottom: 30px;">🔍 Search Destinations</h2>
            <form action="{{ route('search') }}" method="GET">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; margin-bottom: 30px;">
                    <!-- Budget Input -->
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 10px;">
                            💰 Budget (USD)
                        </label>
                        <input 
                            type="number" 
                            id="budget" 
                            name="budget" 
                            placeholder="e.g., 5000"
                            min="0"
                            step="100"
                            style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 16px; transition: all 0.3s;"
                            onmouseover="this.style.borderColor='#4f46e5'"
                            onmouseout="this.style.borderColor='#e5e7eb'"
                            required
                        >
                    </div>

                    <!-- Location Input -->
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 10px;">
                            📍 Location
                        </label>
                        <input 
                            type="text" 
                            id="location" 
                            name="location" 
                            placeholder="e.g., Bali, Japan"
                            style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 16px; transition: all 0.3s;"
                            onmouseover="this.style.borderColor='#4f46e5'"
                            onmouseout="this.style.borderColor='#e5e7eb'"
                            required
                        >
                    </div>

                    <!-- Category Select -->
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 10px;">
                            🏷️ Category
                        </label>
                        <select 
                            id="category" 
                            name="category"
                            style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 16px; transition: all 0.3s;"
                            onmouseover="this.style.borderColor='#4f46e5'"
                            onmouseout="this.style.borderColor='#e5e7eb'"
                            required
                        >
                            <option value="">Select a category</option>
                            <option value="Beach">🏖️ Beach</option>
                            <option value="Mountain">⛰️ Mountain</option>
                            <option value="City">🏙️ City</option>
                            <option value="Cultural">🏛️ Cultural</option>
                            <option value="Adventure">🎒 Adventure</option>
                        </select>
                    </div>
                </div>

                <!-- Search Button -->
                <div style="text-align: center;">
                    <button 
                        type="submit"
                        style="padding: 14px 40px; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; font-weight: 600; font-size: 16px; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(79, 70, 229, 0.6)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(79, 70, 229, 0.4)'"
                    >
                        🔍 Search Destinations
                    </button>
                </div>
            </form>
        </div>

        <!-- Popular Categories -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 40px;">
            <h2 style="font-size: 24px; font-weight: bold; color: #1f2937; margin-bottom: 30px;">✨ Popular Categories</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
                <div style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); padding: 30px; border-radius: 12px; text-align: center; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size: 40px; margin-bottom: 10px;">🏖️</div>
                    <p style="font-weight: 600; color: #92400e;">Beach</p>
                </div>
                <div style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); padding: 30px; border-radius: 12px; text-align: center; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size: 40px; margin-bottom: 10px;">⛰️</div>
                    <p style="font-weight: 600; color: #1e40af;">Mountain</p>
                </div>
                <div style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); padding: 30px; border-radius: 12px; text-align: center; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size: 40px; margin-bottom: 10px;">🏙️</div>
                    <p style="font-weight: 600; color: #9f1239;">City</p>
                </div>
                <div style="background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); padding: 30px; border-radius: 12px; text-align: center; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size: 40px; margin-bottom: 10px;">🏛️</div>
                    <p style="font-weight: 600; color: #166534;">Cultural</p>
                </div>
                <div style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); padding: 30px; border-radius: 12px; text-align: center; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size: 40px; margin-bottom: 10px;">🎒</div>
                    <p style="font-weight: 600; color: #3730a3;">Adventure</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
