<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7fc;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        h1 {
            color: #006850;
        }

        p {
            font-size: 16px;
            line-height: 1.6;
        }

        .message-body {
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .footer {
            font-size: 12px;
            color: #aaa;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>New Contact Message</h1>

        <p>You have received a new contact message. Below are the details:</p>

        <p><strong>Name:</strong> {{ $data['name'] }}</p>
        <p><strong>Email:</strong> {{ $data['email'] }}</p>
        <p><strong>Number:</strong> {{ $data['number'] }}</p>
        @if( $data['subject'] )
            <p><strong>Subject:</strong> {{ $data['subject'] }}</p>
        @endif
        <div class="message-body">
            <p><strong>Message:</strong></p>
            <p>{{ $data['message'] }}</p>
        </div>

        <div class="footer">
            <p>This email was sent from [Web-site] contact form.</p>
        </div>
    </div>
</body>

</html>
