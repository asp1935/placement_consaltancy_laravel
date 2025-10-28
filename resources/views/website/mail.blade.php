<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>New Inquiry</title>
  </head>
  <body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, sans-serif;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
      <tr>
        <td align="center" style="padding:30px 15px;">
          <!-- Container -->
          <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="600" style="background:#ffffff; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0;">
            <!-- Header -->
            <tr>
              <td align="center" style="background:#667eea; padding:25px;">
                <h1 style="margin:0; color:#ffffff; font-size:22px;">📬 New Inquiry Received</h1>
                <p style="margin:8px 0 0; color:#e2e8f0; font-size:14px;">Someone has submitted the contact form on your website.</p>
              </td>
            </tr>

            <!-- Content -->
            <tr>
              <td style="padding:25px;">
                <p style="font-size:15px; margin:0 0 15px; color:#2d3748;">Here are the details:</p>

                <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                  <tr>
                    <td width="30%" style="padding:8px; font-size:13px; color:#718096; font-weight:bold;">Full Name:</td>
                    <td style="padding:8px; font-size:14px; color:#2d3748;">{{ $name }}</td>
                  </tr>
                  <tr style="background:#f9fafb;">
                    <td width="30%" style="padding:8px; font-size:13px; color:#718096; font-weight:bold;">Email:</td>
                    <td style="padding:8px; font-size:14px; color:#2d3748;">
                      <a href="mailto:{{ $email }}" style="color:#667eea; text-decoration:none;">{{ $email }}</a>
                    </td>
                  </tr>
                  <tr>
                    <td width="30%" style="padding:8px; font-size:13px; color:#718096; font-weight:bold;">Mobile:</td>
                    <td style="padding:8px; font-size:14px; color:#2d3748;">
                      <a href="tel:{{ $phone }}" style="color:#2d3748; text-decoration:none;">{{ $phone }}</a>
                    </td>
                  </tr>
                  <tr style="background:#f9fafb;">
                    <td width="30%" style="padding:8px; font-size:13px; color:#718096; font-weight:bold;">Subject:</td>
                    <td style="padding:8px; font-size:14px; color:#2d3748;">{{ $subject }}</td>
                  </tr>
                </table>

                <!-- Message -->
                <h3 style="margin:25px 0 10px; font-size:15px; color:#2d3748;">💬 Message:</h3>
                <div style="background:#f9fafb; border:1px solid #e2e8f0; border-radius:6px; padding:15px; font-size:14px; color:#2d3748; line-height:1.6; white-space:pre-wrap;">
                  {{ $messageContent }}
                </div>

                <!-- Tip -->
                <div style="margin-top:25px; padding:12px 15px; background:#fffaf0; border-left:4px solid #f6ad55; border-radius:4px; font-size:13px; color:#744210;">
                  💡 <strong>Quick Reply:</strong> Simply hit reply to this email to respond directly to {{ $name }} ({{ $email }}).
                </div>
              </td>
            </tr>

            <!-- Footer -->
            <tr>
              <td align="center" style="background:#2d3748; padding:20px; color:#cbd5e0; font-size:12px;">
                <p style="margin:0; font-size:12px;">This email was automatically generated from your website contact form.</p>
                <p style="margin:8px 0 0; font-size:12px;">© {{ date('Y') }} All Rights Reserved</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
</html>
