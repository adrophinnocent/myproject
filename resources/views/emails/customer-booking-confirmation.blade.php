@extends('emails.layouts.luxury')

@section('content')
    <h1>{{ __('Jambo') }} {{ $booking->first_name }},</h1>
    <p>{{ __('Thank you for choosing') }} <span class="highlight">Twina Safaris</span>. {{ __('We are delighted to confirm that we have received your booking for an unforgettable African experience.') }}</p>

    <div style="background-color: #fcfaf7; padding: 25px; border-radius: 15px; margin: 30px 0; border: 1px solid #eee;">
        <h3 style="margin-top: 0; color: #D4AF37;">{{ __('Booking Summary') }}</h3>
        <table width="100%" cellpadding="5">
            <tr>
                <td width="40%" style="font-weight: 600; color: #888;">{{ __('Reference') }}:</td>
                <td style="font-weight: 600;">{{ $booking->booking_reference }}</td>
            </tr>
            <tr>
                <td style="font-weight: 600; color: #888;">{{ __('Safari Package') }}:</td>
                <td>{{ $booking->tour->translate('title') ?? $booking->safari->translate('title') ?? __('Safari Expedition') }}</td>
            </tr>
            <tr>
                <td style="font-weight: 600; color: #888;">{{ __('Travel Date') }}:</td>
                <td>{{ $booking->travel_date->format('d M, Y') }}</td>
            </tr>
            <tr>
                <td style="font-weight: 600; color: #888;">{{ __('Guests') }}:</td>
                <td>
                    {{ $booking->number_of_adults }} {{ __('Adults') }}, {{ $booking->number_of_children }} {{ __('Children') }}
                    @if(!empty($booking->children_ages))
                        ({{ __('ages') }} {{ implode(', ', $booking->children_ages) }})
                    @endif
                </td>
            </tr>
            @if($booking->adult_subtotal !== null)
                <tr>
                    <td style="font-weight: 600; color: #888;">{{ __('Adult subtotal') }}:</td>
                    <td>{{ $booking->currency_symbol }}{{ number_format((float) $booking->adult_subtotal, 2) }}</td>
                </tr>
                @if($booking->number_of_children > 0)
                    <tr>
                        <td style="font-weight: 600; color: #888;">{{ __('Child subtotal') }}:</td>
                        <td>{{ $booking->currency_symbol }}{{ number_format((float) $booking->child_subtotal, 2) }}</td>
                    </tr>
                @endif
                @if((float) $booking->group_discount_amount > 0)
                    <tr>
                        <td style="font-weight: 600; color: #888;">{{ __('Group discount') }} ({{ rtrim(rtrim(number_format((float) $booking->group_discount_percentage, 2, '.', ''), '0'), '.') }}%):</td>
                        <td style="color: #047857;">−{{ $booking->currency_symbol }}{{ number_format((float) $booking->group_discount_amount, 2) }}</td>
                    </tr>
                @endif
                @if((float) $booking->room_supplement_amount > 0)
                    <tr>
                        <td style="font-weight: 600; color: #888;">{{ __('Room supplement') }}:</td>
                        <td>{{ $booking->currency_symbol }}{{ number_format((float) $booking->room_supplement_amount, 2) }}</td>
                    </tr>
                @endif
                @if((float) $booking->arrival_accommodation_amount > 0)
                    <tr>
                        <td style="font-weight: 600; color: #888;">{{ __('Pre-tour accommodation') }} ({{ (int) $booking->arrival_nights }} {{ __('night(s)') }}):</td>
                        <td>{{ $booking->currency_symbol }}{{ number_format((float) $booking->arrival_accommodation_amount, 2) }}</td>
                    </tr>
                @endif
                @if((float) $booking->airport_transfer_amount > 0)
                    <tr>
                        <td style="font-weight: 600; color: #888;">{{ $booking->airport_transfer_label ?: __('Airport transfer') }}:</td>
                        <td>{{ $booking->currency_symbol }}{{ number_format((float) $booking->airport_transfer_amount, 2) }}</td>
                    </tr>
                @endif
                @if((float) $booking->pickup_fee_charged > 0)
                    <tr>
                        <td style="font-weight: 600; color: #888;">{{ __('Pickup service fee') }}:</td>
                        <td>{{ $booking->currency_symbol }}{{ number_format((float) $booking->pickup_fee_charged, 2) }}</td>
                    </tr>
                @endif
                @if($booking->pickup_type)
                    <tr>
                        <td style="font-weight: 600; color: #888;">{{ __('Pickup arrangement') }}:</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $booking->pickup_type)) }}
                            @if($booking->pickup_hotel_name) - {{ $booking->pickup_hotel_name }}@endif
                            @if($booking->pickup_airport_name) - {{ $booking->pickup_airport_name }}@endif
                            @if($booking->pickup_other_name) - {{ $booking->pickup_other_name }}@endif
                        </td>
                    </tr>
                @endif
                @if((float) $booking->extras_total > 0)
                    <tr>
                        <td style="font-weight: 600; color: #888;">{{ __('Optional extras') }}:</td>
                        <td>{{ $booking->currency_symbol }}{{ number_format((float) $booking->extras_total, 2) }}</td>
                    </tr>
                @endif
            @endif
            <tr>
                <td style="font-weight: 600; color: #888;">{{ __('Total Price') }}:</td>
                <td style="color: #D4AF37; font-weight: bold; font-size: 18px;">{{ $booking->formatted_total_price }}</td>
            </tr>
        </table>
    </div>

    <p>{{ __('We have attached your official') }} <span class="highlight">{{ __('Safari Itinerary') }}</span> {{ __('to this email. Please review the details carefully.') }}</p>

    <p>{{ __('Our team is already preparing for your arrival. If you have any questions or need to customize your trip further, feel free to reply to this email or contact us on WhatsApp.') }}</p>

    <div style="text-align: center;">
        <a href="{{ url('/') }}" class="button">{{ __('View My Booking') }}</a>
    </div>

    <p style="margin-top: 40px; font-size: 13px; color: #666;">{{ __('Warm regards') }},<br>{{ __('The Twina Safaris Team') }}</p>
@endsection
