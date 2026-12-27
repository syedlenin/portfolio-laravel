<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>New Contact Message</title>
<style>
  body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f4f6f9; color: #1a1a2e; margin: 0; padding: 20px; }
  .email-wrapper { max-width: 600px; margin: 0 auto; }
  .email-header { background: linear-gradient(135deg, #6C63FF, #43CBFF); border-radius: 16px 16px 0 0; padding: 32px; text-align: center; }
  .email-header h1 { margin: 0; color: #fff; font-size: 24px; font-weight: 700; }
  .email-body { background: #ffffff; border-radius: 0 0 16px 16px; padding: 32px; border: 1px solid #e2e8f0; border-top: none; }
  .field { margin-bottom: 20px; }
  .field-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #6C63FF; margin-bottom: 6px; }
  .field-value { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; color: #1a1a2e; font-size: 15px; }
  .message-box { background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #6C63FF; border-radius: 8px; padding: 16px; white-space: pre-wrap; line-height: 1.7; color: #374151; }
  .btn { display: inline-block; background: linear-gradient(135deg, #6C63FF, #43CBFF); color: #fff !important; text-decoration: none; padding: 14px 32px; border-radius: 8px; font-weight: 600; margin-top: 24px; font-size: 15px; }
  .footer { text-align: center; color: #9ca3af; font-size: 12px; margin-top: 24px; }
</style>
</head>
<body>
<div class="email-wrapper">
  <div class="email-header">
    <div style="font-size:2rem;margin-bottom:12px">📨</div>
    <h1>New Contact Message</h1>
    <p style="margin:8px 0 0;color:rgba(255,255,255,0.9);font-size:14px">You have a new message from your portfolio</p>
  </div>
  <div class="email-body">
    <div class="field">
      <div class="field-label">From</div>
      <div class="field-value">{{ $contactMessage->name }} &lt;{{ $contactMessage->email }}&gt;</div>
    </div>
    @if($contactMessage->phone)
    <div class="field">
      <div class="field-label">Phone</div>
      <div class="field-value">{{ $contactMessage->phone }}</div>
    </div>
    @endif
    <div class="field">
      <div class="field-label">Subject</div>
      <div class="field-value">{{ $contactMessage->subject }}</div>
    </div>
    @if($contactMessage->budget)
    <div class="field">
      <div class="field-label">Budget</div>
      <div class="field-value">{{ $contactMessage->budget }}</div>
    </div>
    @endif
    <div class="field">
      <div class="field-label">Message</div>
      <div class="message-box">{{ $contactMessage->message }}</div>
    </div>
    <div style="text-align:center">
      <a href="mailto:{{ $contactMessage->email }}?subject=Re: {{ $contactMessage->subject }}" class="btn">
        Reply to {{ $contactMessage->name }}
      </a>
    </div>
    <p style="margin-top:24px;color:#9ca3af;font-size:13px;text-align:center">
      Received on {{ $contactMessage->created_at->format('F d, Y \a\t H:i') }}
    </p>
  </div>
  <div class="footer">This notification was sent from your portfolio contact form.</div>
</div>
</body>
</html>