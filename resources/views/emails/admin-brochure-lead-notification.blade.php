@extends('emails.layouts.app')

@section('content')
<div style="max-width:600px;margin:0 auto;padding:24px;font-family:system-ui,-apple-system,sans-serif;">
    <div style="background:#fff;border-radius:16px;overflow:hidden;border:1px solid #e7e5e4;">
        <div style="background:linear-gradient(135deg,#8f6e0a,#a07d10);padding:24px 32px;">
            <h2 style="color:#fff;font-size:18px;font-weight:800;margin:0;">
                New Brochure Download Request
            </h2>
            <p style="color:rgba(255,255,255,0.85);font-size:13px;margin:4px 0 0;">
                A visitor has requested a brochure download.
            </p>
        </div>

        <div style="padding:28px 32px;">
            <table style="width:100%;font-size:14px;border-collapse:collapse;">
                <tr>
                    <td style="padding:10px 0;font-weight:700;color:#44403c;width:140px;">Customer Email:</td>
                    <td style="padding:10px 0;color:#1c1917;font-weight:600;">
                        <a href="mailto:{{ $customerEmail }}" style="color:#8f6e0a;text-decoration:none;">{{ $customerEmail }}</a>
                    </td>
                </tr>
                <tr style="border-top:1px solid #f5f5f4;">
                    <td style="padding:10px 0;font-weight:700;color:#44403c;">Tour / Package:</td>
                    <td style="padding:10px 0;color:#1c1917;font-weight:600;">
                        <a href="{{ $packageUrl }}" style="color:#8f6e0a;text-decoration:none;">{{ $packageTitle }}</a>
                    </td>
                </tr>
                <tr style="border-top:1px solid #f5f5f4;">
                    <td style="padding:10px 0;font-weight:700;color:#44403c;">Submitted:</td>
                    <td style="padding:10px 0;color:#1c1917;">
                        {{ now()->format('M d, Y \a\t H:i:s') }}
                    </td>
                </tr>
            </table>

            <div style="margin-top:24px;padding:16px;background:#fafaf9;border-radius:12px;border:1px solid #e7e5e4;">
                <p style="font-size:12px;color:#78716c;margin:0;line-height:1.6;">
                    This lead has been saved in the Brochure Leads dashboard.
                    You can view the full lead history and manage follow-ups from the admin panel.
                </p>
            </div>

            <div style="margin-top:20px;">
                <a href="{{ route('admin.brochure-leads.index') }}"
                   style="display:inline-block;background:#8f6e0a;color:#fff;text-decoration:none;font-weight:700;font-size:13px;padding:12px 28px;border-radius:10px;">
                    View All Brochure Leads
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
