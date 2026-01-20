<div style="font-family: Arial, sans-serif; line-height: 1.6; background: #f9f9f9; padding: 20px; border-radius: 10px;">
    <div style="display: flex; align-items: center; justify-content: space-between; background: #fff; padding: 15px 20px; border-radius: 10px;">
        <h2 style="margin: 0; color: #333;">{{ $title }}</h2>
        <img src="{{ $message->embed(public_path('frontend/images/logotext.jpg')) }}" 
             alt="Hyades Group" 
             width="100" 
             style="margin-left: 15px;">
    </div>

    <div style="background: #fff; margin-top: 15px; padding: 20px; border-radius: 10px;">
        {!! $body !!}
    </div>

    <p style="font-size: 12px; color: #888; margin-top: 15px;">Sent on {{ now()->format('d M Y, h:i A') }}</p>
</div>
