<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
            color: #333333;
        }

        /* Email container */
        .email-container {
            width: 100%;
            max-width: 650px;
            margin: 20px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-top: 5px solid #0074b1;
        }

        /* Header */
        .email-header {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 25px;
        }

        /* Message */
        .email-body {
            font-size: 16px;
            color: #555555;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .email-body p {
            margin: 15px 0;
        }

        .email-body ul {
            list-style-type: none;
            padding: 0;
        }

        .email-body li {
            margin: 10px 0;
        }

        .email-body strong {
            color: #333333;
        }

        /* Footer */
        .email-footer {
            text-align: center;
            font-size: 14px;
            color: #777777;
            margin-top: 30px;
            border-top: 1px solid #f0f0f0;
            padding-top: 20px;
        }

        .email-footer a {
            color: #0074b1;
            text-decoration: none;
        }

        .email-footer a:hover {
            text-decoration: underline;
        }

        .email-logo {
            margin-top: 20px;
            text-align: left;
        }

        .email-logo img {
            max-width: 120px;
        }

        .contact-info p {
            margin: 8px 0;
            font-size: 14px;
        }

        .contact-info strong {
            font-weight: bold;
            color: #333333;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="email-header">
            <h2>Application Submitted</h2>
        </div>

        <div class="email-body">
            <p>Dear {{ $applicationData['firstname'] }} {{ $applicationData['surname'] }},</p>

            <p>Thank you for submitting your application for admission at International Business College Manchester.</p>

            <p><strong>Application Details:</strong></p>
            <div
                style="max-width: 800px; margin: 0 auto; background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                <table
                    style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; margin-top: 20px;">
                    <tr>
                        <th
                            style="padding: 12px; text-align: left; border: 1px solid #ddd; background-color: #f4f4f4; color: #333; font-weight: bold;">
                            Field</th>
                        <th
                            style="padding: 12px; text-align: left; border: 1px solid #ddd; background-color: #f4f4f4; color: #333; font-weight: bold;">
                            Value</th>
                    </tr>
                    <tr style="background-color: #f9f9f9;">
                        <td style="padding: 12px; text-align: left; border: 1px solid #ddd; color: #555;">
                            <strong>Title</strong></td>
                        <td style="padding: 12px; text-align: left; border: 1px solid #ddd; color: #555;">
                            {{ $applicationData['title'] }}  {{ $applicationData['firstname'] }}  {{ $applicationData['surname'] }}</td>
                    </tr>
                   
                    <tr style="background-color: #ffffff;">
                        <td style="padding: 12px; text-align: left; border: 1px solid #ddd; color: #555;">
                            <strong>Course</strong></td>
                        <td style="padding: 12px; text-align: left; border: 1px solid #ddd; color: #555;">
                            {{ $applicationData['course'] }}</td>
                    </tr>
                    <tr style="background-color: #f9f9f9;">
                        <td style="padding: 12px; text-align: left; border: 1px solid #ddd; color: #555;">
                            <strong>Email</strong></td>
                        <td style="padding: 12px; text-align: left; border: 1px solid #ddd; color: #555;">
                            {{ $applicationData['email'] }}</td>
                    </tr>
                    <tr style="background-color: #ffffff;">
                        <td style="padding: 12px; text-align: left; border: 1px solid #ddd; color: #555;">
                            <strong>Phone</strong></td>
                        <td style="padding: 12px; text-align: left; border: 1px solid #ddd; color: #555;">
                            {{ $applicationData['mobile'] }}</td>
                    </tr>
                </table>
            </div>

            <p>If you need a copy of your application form, you can download it by clicking the button below:</p>
            <p>
                <a href="https://soeapplications.com/application/{{ $applicationData['id'] }}" 
                style="display: inline-block; background-color: #0074b1; color: #ffffff; padding: 5px 10px; text-decoration: none; 
                        border-radius: 5px; font-size: 16px; font-weight: bold;">
                    Download Application Form
                </a>
            </p>


            <p>We will notify you once your application has been reviewed and processed.</p>

            <p>If you have any questions or need further assistance, feel free to contact us at any time.</p>

            <p>Best regards,</p>
            <p><strong>Skillsoft Overseas Education</strong></p>

            <div class="email-logo">
                <img src="https://soeapplications.com/public/images/logo.jpg" alt="Skillsoft Overseas Education Logo">
            </div>

            <div class="contact-info">
                <p><strong>Head Office:</strong><br>
                    Shop no. 13, Sai Sthaan CHS Ltd,<br>
                    Plot No. 4, 5 & 6, Sector - 29,<br>
                    Opp Cidco Office, Nerul (E),<br>
                    Navi Mumbai, Maharashtra, India. 400706
                </p>
                <p><strong>Contact:</strong> +91 9820109494 / +91 9653176122 Whatsapp / UK - +447341427486</p>
                <p><strong>Skype ID:</strong> samir_bubere</p>
            </div>

            <p><strong>"Education is our Passport to the future, for tomorrow belongs to the people who prepare for it
                    today."</strong></p>

            <p><a href="http://www.skillsoftoverseas.com" target="_blank">www.skillsoftoverseas.com</a></p>

        </div>

        <div class="email-footer">
            <hr>
            <p><strong>Disclaimer:</strong> This email has been sent from Skillsoft Overseas Education. All
                communications regarding this email must be replied back at the address(s) mentioned above only. The
                information in this e-mail and any attached files is <strong>CONFIDENTIAL</strong> and may be legally
                privileged or prohibited from disclosure and unauthorised use. The views of the author may not
                necessarily reflect those of the firm. It is intended solely for the addressee, or the employee or agent
                responsible for delivering such materials to the addressee. If you have received this message in error,
                please return it to the sender, then delete the email and destroy any copies of it. If you are not the
                intended recipient, any form of reproduction, dissemination, copying, disclosure, modification,
                distribution and/or publication or any action taken or omitted to be taken in reliance upon this message
                or its attachments is prohibited and may be unlawful.</p>
        </div>
    </div>
</body>

</html>