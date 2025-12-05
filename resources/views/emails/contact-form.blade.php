<!DOCTYPE html>
<html>

<head>
    <title>New Contact Form Submission</title>
</head>

<body>
    <h1>New Contact Form Submission</h1>
    <p><strong>Full Name:</strong> {{ $data['full_name'] }}</p>
    <p><strong>Company Name:</strong> {{ $data['company_name'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $data['message'] }}</p>
    <br>
    <p>You can also contact them via WhatsApp at +62 813-8500-0701.</p>
</body>

</html>
