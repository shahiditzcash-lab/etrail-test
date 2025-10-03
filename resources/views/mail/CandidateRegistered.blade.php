<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome — You're Registered!</title>
    <style>
      /* CLIENT-SAFE STYLES */
      img { border: 0; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
      a { color: inherit; text-decoration: none; }
      a[x-apple-data-detectors] { color: inherit !important; text-decoration: none !important; }
      body { margin: 0; padding: 0; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
      table { border-collapse: collapse !important; }

      /* MOBILE STYLES */
      @media screen and (max-width: 600px) {
        .container { width: 100% !important; padding: 16px !important; }
        .hero { padding: 24px !important; }
        .stack { display: block !important; width: 100% !important; }
        .h1 { font-size: 22px !important; }
        .p { font-size: 15px !important; }
        .btn { width: 100% !important; }
      }
    </style>
  </head>
  <body style="background-color:#f4f6f8; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">

    <!-- Outer wrapper -->
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
      <tr>
        <td align="center" style="padding: 24px 12px;">

          <!-- Container -->
          <table class="container" width="600" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 6px 18px rgba(17,24,39,0.08);">

            <!-- Header / Logo -->
            <tr>
              <td align="center" style="padding:20px 24px; background: linear-gradient(90deg,#6c5ce7,#00b894);">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                  <tr>
                    <td align="left">
                      <img src="{{url('/')}}/assets/images/logos/dark-logo.svg" width="48" height="48" alt="Logo" style="display:block; border-radius:8px;">
                    </td>
                    <td align="right" style="color:#ffffff; font-weight:600; font-size:14px;">Welcome to <span style="font-weight:700;">{{env('APP_NAME')}}</span></td>
                  </tr>
                </table>
              </td>
            </tr>

            <!-- Hero -->
            <tr>
              <td class="hero" style="padding:32px 32px 20px; text-align:left;">
                <h1 class="h1" style="margin:0 0 8px; font-size:28px; line-height:1.2; color:#111827;">You're all set, {{$name}}!</h1>
                <p class="p" style="margin:0 0 18px; font-size:16px; color:#6b7280;">Thanks for creating an account. Your registration is complete — here are the details you might need to get started.</p>

                <!-- Card with account details -->
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-top:12px;">
                  <tr>
                    <td style="background-color:#f8fafc; border:1px solid #eef2f7; border-radius:8px; padding:16px;">
                      <p style="margin:0 0 8px; font-size:14px; color:#374151;"><strong>Email:</strong> {{$email}}</p>
                      <p style="margin:0 0 8px; font-size:14px; color:#374151;"><strong>Password:</strong> {{$password}}</p>
                      <p style="margin:0 0 8px; font-size:14px; color:#374151;"><strong>Registered on:</strong> {{date('d M,Y')}}</p>
                      <p style="margin:0; font-size:14px; color:#374151;"><strong>Need help?</strong> Contact <a href="mailto:{{env('SUPPORT_EMAIL')}}">{{env('SUPPORT_EMAIL')}}</a></p>
                    </td>
                  </tr>
                </table>

                <!-- CTA -->
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-top:20px;">
                  <tr>
                    <td align="center">
                      <a href="{{$url}}" class="btn" style="display:inline-block; padding:12px 22px; border-radius:10px; background:linear-gradient(90deg,#6c5ce7,#00b894); color:#ffffff; font-weight:600;">Verify your account</a>
                    </td>
                  </tr>
                </table>

              </td>
            </tr>

            <!-- Tips / Next steps -->
            <tr>
              <td style="padding:0 32px 28px 32px;">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                  <tr>
                    <td style="padding:12px;">
                      <h2 style="margin:0 0 8px; font-size:16px; color:#111827;">Quick tips to get started</h2>
                      <ul style="margin:8px 0 0 16px; padding:0; color:#6b7280; font-size:14px;">
                        <li style="margin-bottom:6px;">Complete your profile to get personalized recommendations.</li>
                        <li style="margin-bottom:6px;">Explore the dashboard to track your activity.</li>
                        <li style="margin-bottom:6px;">Enable notifications so you never miss important updates.</li>
                      </ul>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>

            <!-- Divider -->
            <tr>
              <td style="padding:0 32px;">
                <hr style="border:none; height:1px; background:#eef2f7; margin:0;">
              </td>
            </tr>

            <!-- Footer -->
            <tr>
              <td style="padding:18px 32px; font-size:13px; color:#9ca3af;">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                  <tr>
                    <td style="vertical-align:middle;">
                      <p style="margin:0 0 6px;">If you didn't register for an account, please <a href="{{url('/')}}">contact support</a> or ignore this email.</p>
                      <p style="margin:0;">© {{date('Y')}} {{env('APP_NAME')}}. All rights reserved.</p>
                    </td>

                  </tr>
                </table>
              </td>
            </tr>

          </table>
          <!-- /Container -->

        </td>
      </tr>
    </table>

  </body>
</html>
