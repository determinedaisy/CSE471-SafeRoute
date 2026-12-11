<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOS Acknowledgement | SafeRoute</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f5f8f9;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 480px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.07);
        }

        h1 {
            color: #087f83;
            margin-top: 0;
            font-size: 25px;
        }

        p {
            color: #53636a;
            line-height: 1.6;
        }

        .option {
            display: block;
            width: 100%;
            padding: 15px;
            margin: 12px 0;
            border: 1px solid #dce5e7;
            border-radius: 9px;
            background: white;
            text-align: left;
            cursor: pointer;
            color: #26383d;
            font-size: 15px;
        }

        .option:hover {
            border-color: #087f83;
            background: #f0fafa;
        }

        .submit-btn {
            width: 100%;
            margin-top: 15px;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #087f83;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #06696d;
        }

        .message {
            padding: 15px;
            border-radius: 9px;
            background: #f0fafa;
            color: #24575a;
            line-height: 1.6;
        }

        .error {
            color: #b42318;
            font-size: 14px;
            margin-top: 10px;
        }

        .brand {
            color: #087f83;
            font-weight: bold;
            margin-top: 25px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>SafeRoute SOS Alert</h1>

    @if ($state === 'open')

        <p>
            Someone has selected you as a trusted contact for an SOS alert.
            Please indicate your response below.
        </p>

        @if ($errors->any())
            <div class="error">
                Please select a valid response before submitting.
            </div>
        @endif

        <form method="POST"
              action="{{ route('notifications.acknowledge.store', ['token' => $token]) }}">

            @csrf

            <label class="option">
                <input type="radio"
                       name="response"
                       value="received"
                       required
                       {{ old('response') === 'received' ? 'checked' : '' }}>
                I received the alert.
            </label>

            <label class="option">
                <input type="radio"
                       name="response"
                       value="responding"
                       {{ old('response') === 'responding' ? 'checked' : '' }}>
                I am responding / on my way.
            </label>

            <label class="option">
                <input type="radio"
                       name="response"
                       value="unable_to_help"
                       {{ old('response') === 'unable_to_help' ? 'checked' : '' }}>
                I am unable to help.
            </label>

            <button type="submit" class="submit-btn">
                Submit Response
            </button>
        </form>

    @elseif ($state === 'success')

        <div class="message">
            <strong>Your response has been recorded.</strong>
            <p>Thank you for responding to the SafeRoute SOS alert.</p>
        </div>

    @elseif ($state === 'already_responded')

        <div class="message">
            <strong>A response has already been submitted.</strong>
            <p>This acknowledgement link cannot be used to submit another response.</p>
        </div>

    @elseif ($state === 'closed')

        <div class="message">
            <strong>This SOS alert is no longer active.</strong>
            <p>The alert has been resolved or is unavailable. No response was recorded.</p>
        </div>

    @endif

    <div class="brand">
        SafeRoute
    </div>

</div>

</body>
</html>
