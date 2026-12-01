@extends('emails.layouts.luxury')

@section('content')
    <h1 style="color: #d9534f;">New Booking Received!</h1>
    <p>A new reservation has been made on the website. Please review the details and confirm availability.</p>

    <div style="background-color: #f8f8f8; padding: 20px; border-radius: 10px; margin: 20px 0;">
        <h3 style="margin-top: 0;">Customer Information</h3>
        <p><strong>Name:</strong> {{ $booking->first_name }} {{ $booking->last_name }}</p>
        <p><strong>Email:</strong> {{ $booking->email }}</p>
        <p><strong>Phone:</strong> {{ $booking->phone }}</p>
        <p><strong>Nationality:</strong> {{ $booking->nationality }}</p>
    </div>

    <div style="background-color: #fcfaf7; padding: 20px; border-radius: 10px; margin: 20px 0; border: 1px solid #D4AF37;">
        <h3 style="margin-top: 0; color: #D4AF37;">Booking Details</h3>
        <p><strong>Package:</strong> {{ $booking->tour->title ?? $booking->safari->title ?? 'N/A' }}</p>
        <p><strong>Date:</strong> {{ $booking->travel_date->format('M d, Y') }}</p>
        <p><strong>Guests:</strong> {{ $booking->number_of_adults }} adults, {{ $booking->number_of_children }} children
            @if(!empty($booking->children_ages))
                (ages {{ implode(', ', $booking->children_ages) }})
            @endif
        </p>
        @if($booking->adult_subtotal !== null)
            <p><strong>Adult subtotal:</strong> {{ $booking->currency_symbol }}{{ number_format((float) $booking->adult_subtotal, 2) }}</p>
            @if($booking->number_of_children > 0)
                <p><strong>Child subtotal:</strong> {{ $booking->currency_symbol }}{{ number_format((float) $booking->child_subtotal, 2) }}</p>
            @endif
            @if((float) $booking->group_discount_amount > 0)
                <p><strong>Group discount ({{ rtrim(rtrim(number_format((float) $booking->group_discount_percentage, 2, '.', ''), '0'), '.') }}%):</strong>
                    −{{ $booking->currency_symbol }}{{ number_format((float) $booking->group_discount_amount, 2) }}</p>
            @endif
        @endif
        <p><strong>Total Value:</strong> {{ $booking->formatted_total_price }}</p>
    </div>

    @if($booking->special_requests)
        <div style="background-color: #fff4f4; padding: 15px; border-radius: 10px; border: 1px solid #ffcccc;">
            <p><strong>Special Requests:</strong><br>{{ $booking->special_requests }}</p>
        </div>
    @endif

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ route('admin.bookings.show', $booking) }}" class="button">Open in Admin Panel</a>
    </div>
@endsection
