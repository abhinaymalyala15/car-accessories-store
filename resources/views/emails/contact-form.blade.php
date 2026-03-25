<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact form submission</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        h1 { font-size: 1.25rem; }
        .field { margin: 1rem 0; }
        .label { font-weight: 600; color: #555; }
        .message { white-space: pre-wrap; padding: 1rem; background: #f5f5f5; border-radius: 8px; }
    </style>
</head>
<body>
    <h1>New contact form message</h1>

    <div class="field">
        <span class="label">From:</span> {{ $name }} &lt;{{ $email }}&gt;
    </div>
    @if($subject)
    <div class="field">
        <span class="label">Subject:</span> {{ $subject }}
    </div>
    @endif
    <div class="field">
        <span class="label">Message:</span>
        <div class="message">{{ $messageBody }}</div>
    </div>

    <p style="margin-top: 1.5rem; font-size: 0.9rem; color: #666;">Reply directly to this email to respond to the customer.</p>
</body>
</html>
