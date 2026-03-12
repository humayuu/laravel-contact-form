<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Inquiry</title>
</head>

<body
    style="margin: 0; padding: 0; background-color: #f4f4f7; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #51545e;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
        style="background-color: #f4f4f7; padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="100%" max-width="600" cellpadding="0" cellspacing="0" role="presentation"
                    style="max-width: 600px; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 3px rgba(0,0,0,0.16);">

                    <tr>
                        <td style="padding: 25px; background-color: #333333; text-align: center;">
                            <h1
                                style="margin: 0; color: #ffffff; font-size: 18px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">
                                New Message Received
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 30px;">
                            <p style="margin-top: 0; color: #333333; font-size: 16px; line-height: 1.5;">
                                You have received a new inquiry through your website contact form.
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                                style="margin-top: 20px; border-top: 1px solid #e8e8e8;">
                                <tr>
                                    <td style="padding: 15px 0; border-bottom: 1px solid #e8e8e8;">
                                        <strong
                                            style="display: block; font-size: 12px; color: #a8aaaf; text-transform: uppercase;">Name</strong>
                                        <span style="font-size: 16px; color: #51545e;">{{ $user['name'] }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0; border-bottom: 1px solid #e8e8e8;">
                                        <strong
                                            style="display: block; font-size: 12px; color: #a8aaaf; text-transform: uppercase;">Email
                                            Address</strong>
                                        <span style="font-size: 16px; color: #51545e;">{{ $user['email'] }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 15px 0;">
                                        <strong
                                            style="display: block; font-size: 12px; color: #a8aaaf; text-transform: uppercase; margin-bottom: 5px;">Message</strong>
                                        <div
                                            style="font-size: 16px; line-height: 1.6; color: #51545e; background-color: #f9f9f9; padding: 15px; border-radius: 4px;">
                                            {{ $user['message'] }}
                                        </div>
                                    </td>
                                </tr>
                                @if (!empty($user['file']))
                                    <tr>
                                        <td style="padding: 0 30px 30px 30px;">
                                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                                <tr>
                                                    <td
                                                        style="padding: 20px; border: 1px dashed #e8e8e8; border-radius: 4px; background-color: #f9f9f9; text-align: center;">
                                                        <span style="font-size: 14px; color: #51545e;">
                                                            <strong>📎 1 File Attached</strong><br>
                                                            Check your email client's attachment area to view the file.
                                                        </span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td
                            style="padding: 20px; text-align: center; background-color: #f9f9f9; border-top: 1px solid #e8e8e8;">
                            <p style="margin: 0; font-size: 12px; color: #a8aaaf;">
                                Sent via your Automated Notification System
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
