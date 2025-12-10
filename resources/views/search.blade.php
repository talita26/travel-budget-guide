@extends('layouts.app')

@section('content')
<div style="min-height: 100vh; background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); padding: 40px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Back Button -->
        <div style="margin-bottom: 30px;">
            <a href="{{ route('home') }}" style="color: #4f46e5; font-weight: 600; text-decoration: none; font-size: 16px; display: inline-block; padding: 10px 0;">
                ← Back to Home
            </a>
        </div>

        <!-- Search Parameters Card -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); padding: 30px; margin-bottom: 40px; border-left: 5px solid #4f46e5;">
            <h2 style="font-size: 28px; font-weight: bold; color: #1f2937; margin-bottom: 25px;">🔍 Search Results</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div style="padding: 15px; background: #f9fafb; border-radius: 8px;">
                    <p style="color: #6b7280; font-size: 14px; margin-bottom: 5px;">💰 Budget</p>
                    <p style="font-weight: 600; font-size: 18px; color: #1f2937;">{{ request('budget') ? '$' . number_format(request('budget')) : 'N/A' }}</p>
                </div>
                <div style="padding: 15px; background: #f9fafb; border-radius: 8px;">
                    <p style="color: #6b7280; font-size: 14px; margin-bottom: 5px;">📍 Location</p>
                    <p style="font-weight: 600; font-size: 18px; color: #1f2937;">{{ request('location') ?? 'N/A' }}</p>
                </div>
                <div style="padding: 15px; background: #f9fafb; border-radius: 8px;">
                    <p style="color: #6b7280; font-size: 14px; margin-bottom: 5px;">🏷️ Category</p>
                    <p style="font-weight: 600; font-size: 18px; color: #1f2937;">{{ request('category') ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        @if($results->count() > 0)
            <!-- Results Found -->
            <div style="margin-bottom: 40px;">
                <h3 style="font-size: 22px; font-weight: bold; color: #1f2937; margin-bottom: 20px;">
                    Found {{ $results->total() }} destination(s)
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px;">
                    @foreach($results as $destination)
                    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.1)'">
                        <div style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); height: 120px; display: flex; align-items: center; justify-content: center; font-size: 48px;">
                            🌍
                        </div>
                        <div style="padding: 25px;">
                            <h3 style="font-size: 20px; font-weight: bold; color: #1f2937; margin-bottom: 8px;">{{ $destination->name }}</h3>
                            <p style="color: #6b7280; font-size: 14px; margin-bottom: 15px;">📍 {{ $destination->location }}</p>
                            
                            <div style="margin-bottom: 15px;">
                                <span style="display: inline-block; background: #dbeafe; color: #1e40af; font-size: 12px; padding: 6px 12px; border-radius: 20px; font-weight: 600;">
                                    {{ $destination->category }}
                                </span>
                            </div>

                            <p style="color: #4b5563; font-size: 14px; line-height: 1.6; margin-bottom: 15px;">
                                {{ Str::limit($destination->description, 100) }}
                            </p>

                            <div style="border-top: 1px solid #e5e7eb; padding-top: 15px;">
                                <p style="font-size: 28px; font-weight: bold; color: #4f46e5;">
                                    ${{ number_format($destination->estimated_cost) }}
                                </p>
                                <p style="font-size: 12px; color: #9ca3af;">Estimated cost</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 40px; display: flex; justify-content: center;">
                {{ $results->links() }}
            </div>
        @else
            <!-- No Results -->
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); padding: 60px 30px; text-align: center;">
                <div style="font-size: 64px; margin-bottom: 20px;">😔</div>
                <p style="font-size: 18px; color: #6b7280; margin-bottom: 30px;">
                    No destinations found matching your criteria. Try adjusting your search filters.
                </p>

                @if(isset($suggestions) && $suggestions->count() > 0)
                    <div style="margin-top: 50px; padding-top: 50px; border-top: 2px solid #e5e7eb;">
                        <h3 style="font-size: 20px; font-weight: bold; color: #1f2937; margin-bottom: 30px;">
                            💡 Suggestion: Increase your budget to ${{ number_format($suggestedBudget) }}
                        </h3>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
                            @foreach($suggestions as $suggestion)
                            <div style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-radius: 12px; padding: 25px; border: 2px solid #f59e0b; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                                <h4 style="font-weight: bold; color: #1f2937; margin-bottom: 8px; font-size: 16px;">{{ $suggestion->name }}</h4>
                                <p style="font-size: 13px; color: #92400e; margin-bottom: 12px;">📍 {{ $suggestion->location }}</p>
                                <p style="font-size: 18px; font-weight: bold; color: #d97706;">${{ number_format($suggestion->estimated_cost) }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <a href="{{ route('home') }}" style="display: inline-block; margin-top: 30px; padding: 14px 40px; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; font-weight: 600; text-decoration: none; border-radius: 8px; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    🔍 Try New Search
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
