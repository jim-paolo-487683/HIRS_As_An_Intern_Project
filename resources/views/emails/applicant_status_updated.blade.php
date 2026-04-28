<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Applicant Status Update</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; padding: 20px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <tr>
            <td>
                <h2 style="color: #2c3e50; font-size: 24px; margin-bottom: 20px;">
                    Dear {{ $applicant->first_name }} {{ $applicant->last_name }},
                </h2>

                <p style="font-size: 16px; color: #555;">
                    We would like to inform you that the status of your application for the position 
                    {{-- <strong>{{ $applicant->jobpost->position->role_name }}</strong> has been updated. --}}
                </p>

                <p style="font-size: 16px; color: #333; font-weight: bold; margin: 15px 0;">
                    Current Status: {{ $applicant->status }}
                </p>

                @if($applicant->status === 'Accepted')
                    <p style="font-size: 16px; color: #27ae60;">
                        🎉 Congratulations! You have been accepted. Our HR team will contact you with further instructions.
                    </p>
                @elseif($applicant->status === 'Rejected')
                    <p style="font-size: 16px; color: #c0392b;">
                        ❌ We regret to inform you that you were not selected for this position. Thank you for your interest and we encourage you to apply for other openings in the future.
                    </p>
                @elseif($applicant->status === 'Reviewed')
                    <p style="font-size: 16px; color: #2980b9;">
                        🔍 Your application has been reviewed and is under consideration. We will keep you updated on the next steps.
                    </p>
                @endif

                <p style="font-size: 16px; color: #555; margin-top: 25px;">
                    Thank you for applying with us!
                </p>

                <p style="font-size: 16px; color: #555; margin-top: 20px;">
                    Best regards,<br>
                    <strong>Human Resources Team</strong>
                </p>

                <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">

                <p style="font-size: 12px; color: #999;">
                    This is an automated email. Please do not reply to this message.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
