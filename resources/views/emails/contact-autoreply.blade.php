<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thank you for contacting me</title>
<style>
  body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f4f6f9; color: #1a1a2e; margin: 0; padding: 20px; }
  .email-wrapper { max-width: 600px; margin: 0 auto; }
  .email-header { background: linear-gradient(135deg, #6C63FF, #43CBFF); border-radius: 16px 16px 0 0; padding: 32px; text-align: center; }
  .email-header h1 { margin: 0; color: #fff; font-size: 22px; font-weight: 700; }
  .email-body { background: #ffffff; border-radius: 0 0 16px 16px; padding: 32px; border: 1px solid #e2e8f0; border-top: none; color: #374151; line-height: 1.7; }
  .summary-box { background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #6C63FF; border-radius: 8px; padding: 16px 20px; margin: 24px 0; }
  .summary-box p { margin: 0; color: #374151; font-size: 15px; }
  .btn { display: inline-block; background: linear-gradient(135deg, #6C63FF, #43CBFF); color: #fff !important; text-decoration: none; padding: 14px 32px; border-radius: 8px; font-weight: 600; font-size: 15px; }
  .social-links { text-align: center; margin: 20px 0; }
  .social-links a { color: #6C63FF; text-decoration: none; margin: 0 10px; font-weight: 500; }
  .footer { text-align: center; color: #9ca3af; font-size: 12px; margin-top: 24px; }
</style>
</head>
<body>
<div class="email-wrapper">
  <div class="email-header">
    <div style="font-size:2rem;margin-bottom:12px">✉️</div>
    <h1>Message Received!</h1>
    <p style="margin:8px 0 0;color:rgba(255,255,255,0.9);font-size:14px">Thank you for reaching out</p>
  </div>
  <div class="email-body">
    <p>Hi <strong>{{ $senderName }}</strong>,</p>
    <p>Thank you for reaching out! I've received your message and will reply by email.</p>

    <div class="summary-box">
      <p>📌 <strong>Subject:</strong> {{ $subject }}</p>
    </div>

    <p>In the meantime, feel free to explore my portfolio or connect with me on social media.</p>

    <div style="text-align:center;margin:28px 0">
      <a href="{{ $portfolioUrl }}" class="btn">View My Portfolio</a>
    </div>

    @if($githubUrl || $linkedinUrl)
    <div class="social-links">
      @if($githubUrl)<a href="{{ $githubUrl }}">GitHub</a>@endif
      @if($linkedinUrl)<a href="{{ $linkedinUrl }}">LinkedIn</a>@endif
    </div>
    @endif

    <p style="margin-top:24px">Looking forward to talking with you!</p>
    <p><strong>{{ $ownerName }}</strong></p>
  </div>
  <div class="footer">This is an automated reply. Please do not reply directly to this email.</div>
</div>
</body>
</html>