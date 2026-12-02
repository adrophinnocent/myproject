<!DOCTYPE html>
<html lang="{{ $language ?? 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $packageTitle }} — Twina Safaris</title>
    <style>
        body { font-family: 'Inter', Helvetica, Arial, sans-serif; background-color: #faf9f6; color: #1c1917; margin: 0; padding: 0; line-height: 1.6; }
        .container { max-width: 600px; margin: 30px auto; background: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e7e5e4; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .header { background: #0a0703; padding: 32px 24px; text-align: center; border-bottom: 3px solid #d4af37; }
        .logo-text { color: #d4af37; font-size: 24px; font-weight: 900; letter-spacing: 2px; text-transform: uppercase; margin: 0; }
        .sub-logo { color: #faf9f6; font-size: 11px; text-transform: uppercase; tracking: 3px; margin-top: 4px; font-weight: 600; }
        .body-content { padding: 32px 28px; }
        .greeting { font-size: 20px; font-weight: 800; color: #1c1917; margin-bottom: 16px; }
        .package-card { background: #fffdfa; border: 1px solid #f3e8d3; border-radius: 12px; padding: 20px; margin: 24px 0; }
        .package-title { font-size: 18px; font-weight: 800; color: #b8920d; margin-top: 0; margin-bottom: 8px; }
        .badge { display: inline-block; background: #fef3c7; color: #92400e; font-size: 10px; font-weight: 900; text-transform: uppercase; padding: 4px 8px; border-radius: 6px; margin-bottom: 12px; }
        .btn-gold { display: inline-block; background: linear-gradient(135deg, #d4af37, #b8920d); color: #0a0703; font-weight: 900; text-decoration: none; padding: 14px 28px; border-radius: 10px; text-transform: uppercase; font-size: 13px; letter-spacing: 1px; margin-top: 12px; }
        .btn-whatsapp { display: inline-block; background: #25d366; color: #ffffff; font-weight: 800; text-decoration: none; padding: 12px 24px; border-radius: 10px; font-size: 13px; margin-top: 8px; }
        .footer { background: #f5f5f4; padding: 24px; text-align: center; font-size: 12px; color: #78716c; border-t: 1px solid #e7e5e4; }
        .footer a { color: #b8920d; text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="logo-text">TWINA SAFARIS</h1>
            <div class="sub-logo">Tanzania Safari & Adventure Specialists</div>
        </div>

        <div class="body-content">
            @if(($language ?? 'en') === 'sw')
                <div class="greeting">Jambo {{ $customerName }},</div>
                <p>Asante kwa kuonyesha nia na kufuatilia safari yetu ya <strong>{{ $packageTitle }}</strong>. Broshua yako imefungwa kwenye barua pepe hii kama faili la PDF.</p>

                <div class="package-card">
                    <span class="badge">Lugha: Swahili</span>
                    <h2 class="package-title">{{ $packageTitle }}</h2>
                    <p style="font-size: 13px; color: #57534e; margin-bottom: 16px;">Unaweza pia kutazama maelezo kamili ya safari hii pamoja na picha na bei kwenye tovuti yetu:</p>
                    <a href="{{ $packageUrl }}" class="btn-gold">Tazama Safari Kwenye Tovuti</a>
                    @if(! empty($downloadUrl))
                        <p style="font-size: 12px; color: #57534e; margin: 16px 0 0;">Kiungo cha kupakua broshua kinaisha baada ya saa 24:</p>
                        <a href="{{ $downloadUrl }}" class="btn-gold">Pakua Broshua (PDF)</a>
                    @endif
                </div>

                <p>Je, ungependa kupanga safari au una maswali? Wataalamu wetu wa safari wapo tayari kukusaidia:</p>

                <div style="margin-top: 20px;">
                    <a href="https://wa.me/255795482197?text={{ urlencode('Jambo Twina Safaris, nimepakua broshua ya ' . $packageTitle . ' na ningependa kujua zaidi.') }}" class="btn-whatsapp">
                        💬 Wasiliana Nasi WhatsApp (+255 795 482 197)
                    </a>
                </div>
            @else
                <div class="greeting">Hello {{ $customerName }},</div>
                <p>Thank you for your interest in our <strong>{{ $packageTitle }}</strong> safari. Your official PDF brochure is attached to this email for easy offline viewing.</p>

                <div class="package-card">
                    <span class="badge">Language: English</span>
                    <h2 class="package-title">{{ $packageTitle }}</h2>
                    <p style="font-size: 13px; color: #57534e; margin-bottom: 16px;">You can also explore full day-by-day details, lodging options, and photos directly on our site:</p>
                    <a href="{{ $packageUrl }}" class="btn-gold">View Package Online</a>
                    @if(! empty($downloadUrl))
                        <p style="font-size: 12px; color: #57534e; margin: 16px 0 0;">This download link expires in 24 hours:</p>
                        <a href="{{ $downloadUrl }}" class="btn-gold">Download Brochure (PDF)</a>
                    @endif
                </div>

                <p>Have questions or ready to customize your itinerary? Our local safari specialists are standing by to assist you:</p>

                <div style="margin-top: 20px;">
                    <a href="https://wa.me/255795482197?text={{ urlencode('Hello Twina Safaris, I downloaded the brochure for ' . $packageTitle . ' and would like more details.') }}" class="btn-whatsapp">
                        💬 Chat with Us on WhatsApp (+255 795 482 197)
                    </a>
                </div>
            @endif
        </div>

        <div class="footer">
            <p style="margin-bottom: 8px;"><strong>Twina Safaris Tanzania</strong> • Arusha, Tanzania</p>
            <p style="margin-bottom: 8px;">Email: <a href="mailto:info@twinasafaris.com">info@twinasafaris.com</a> • Website: <a href="{{ config('app.url') }}">{{ config('app.url') }}</a></p>
            <p style="font-size: 10px; color: #a8a29e; margin-top: 16px;">This email was sent in response to your brochure download request on Twina Safaris. If you opted out of marketing, you will only receive direct responses related to your enquiry.</p>
        </div>
    </div>
</body>
</html>
