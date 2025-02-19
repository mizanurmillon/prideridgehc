<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Property Inquiry</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }
        .section-title {
            font-size: 18px;
            color: #333333;
            margin-top: 20px;
        }
        .content {
            font-size: 16px;
            color: #555555;
            margin-bottom: 20px;
        }
        .footer {
            font-size: 14px;
            color: #999999;
            text-align: center;
            margin-top: 20px;
        }

        .message-body {
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset($data['property_thumbnail']) }}" alt="Property Thumbnail">
        </div>
        <p><strong>Property Name:</strong> {{ $data['property_name'] }}</p>
        <p><strong>Name:</strong> {{ $data['name'] }}</p>
        <p><strong>Phone Number:</strong> {{ $data['number'] }}</p>
        <p><strong>Email:</strong> {{ $data['email'] }}</p>
        <p><strong>Who Am I:</strong> {{ $data['who_am_i'] }}</p>
        <p><strong>Message:</strong></p>
        <div class="message-body">
            <p class="content">{{ $data['message'] }}</p>
        </div>
    </div>
</body>
</html>
