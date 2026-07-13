<div style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">

    {{-- Header --}}
    <div style="text-align: center; padding-bottom: 30px; border-bottom: 2px solid #C9A84C;">
        <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 32px; color: #0D0D0D; margin: 0;">💛</h1>
        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 24px; color: #0D0D0D; margin: 10px 0 0;">Thank You</h2>
    </div>

    {{-- Body --}}
    <div style="padding: 30px 0;">
        <p style="font-size: 16px; color: #333; line-height: 1.6; margin: 0 0 20px;">
            Dear <strong>{{ $donor_name }}</strong>,
        </p>

        <p style="font-size: 16px; color: #333; line-height: 1.6; margin: 0 0 20px;">
            We are deeply grateful for your generous gift of <strong style="color: #C9A84C;">{{ $currency }} {{ number_format($amount, 2) }}</strong> towards our wedding celebration.
        </p>

        <p style="font-size: 16px; color: #333; line-height: 1.6; margin: 0 0 20px;">
            Your kindness and love mean the world to us. We can't wait to celebrate this special day with you and create memories that will last a lifetime.
        </p>

        {{-- Transaction Details --}}
        <div style="background: #FAF7F2; border-left: 4px solid #C9A84C; padding: 20px; margin: 30px 0;">
            <p style="font-size: 14px; color: #6B6B6B; margin: 0 0 10px;">
                <strong>Transaction Reference:</strong> {{ $reference }}
            </p>
            <p style="font-size: 14px; color: #6B6B6B; margin: 0;">
                <strong>Date:</strong> {{ $date }}
            </p>
        </div>

        <p style="font-size: 16px; color: #333; line-height: 1.6; margin: 0 0 20px;">
            With heartfelt gratitude,
        </p>

        <p style="font-family: 'Cormorant Garamond', serif; font-size: 20px; color: #0D0D0D; margin: 0;">
            Tochi & Manna
        </p>
    </div>

    {{-- Footer --}}
    <div style="text-align: center; padding-top: 30px; border-top: 1px solid #E2D9C8; font-size: 12px; color: #999;">
        <p style="margin: 0;">
            Tochi & Manna Wedding | December 22, 2026
        </p>
        <p style="margin: 5px 0 0;">
            #TochiAndManna2026
        </p>
    </div>

</div>