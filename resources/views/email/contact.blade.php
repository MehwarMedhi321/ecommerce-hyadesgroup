<div style="font-family: Arial, sans-serif; line-height: 1.6;">
    <div style="display: flex; align-items: center; justify-content: space-between;">
        <h2 style="margin: 0; color: #222;">Hyades Group Contact Message</h2>
        <img src="{{ $message->embed(public_path('frontend/images/logotext.jpg')) }}" 
             alt="Hyades Group" 
             width="120"
             style="border-radius: 8px; margin-left: 10px;">
    </div>

    <hr style="margin: 15px 0; border: none; border-top: 1px solid #ccc;">

    <p><strong>Name:</strong> {{ $name }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    <p><strong>Phone:</strong> {{ $phone }}</p>
    <p><strong>Subject:</strong> {{ $subject }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $userMessage }}</p>

    <p><small>Sent on {{ now()->format('d M Y, h:i A') }}</small></p>
    
    
</div>
