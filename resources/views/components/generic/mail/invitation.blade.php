<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('mail.title') }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f5f5f5; font-family: Arial, sans-serif; color: #262626;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0">
    <tr>
        <td align="center" style="padding: 40px 16px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 600px; background-color: #ffffff; border: 1px solid #e5e5e5;">
                <tr>
                    <td style="padding: 32px;">
                        <p style="margin: 0 0 28px; font-size: 32px; font-weight: bold; color: #cf4345;">Jiri.</p>
                        <h1 style="margin: 0 0 24px; font-size: 25px; line-height: 1.4;">{{ __('mail.invitation') }}</h1>
                        <p style="font-size: 15px; line-height: 1.7; color: #525252;">{{ __('mail.greeting', ['name' => $evaluator->firstname . ' ' . $evaluator->lastname]) }}</p>
                        <p style="font-size: 15px; line-height: 1.7; color: #525252;">{{ __('mail.invitation_desc', ['jiri' => $jiri->name]) }}</p>
                        <p style="font-size: 15px; line-height: 1.7; color: #525252;">{{ __('mail.evaluation_desc') }}</p>
                        <table role="presentation" cellspacing="0" cellpadding="0" style="margin: 28px 0;">
                            <tr>
                                <td style="background-color: #cf4345; border-radius: 8px;">
                                    <a href="{{ route('evaluation.evaluated.index', ['token' => $token]) }}" title="{{ __('mail.access_title') }}" style="display: inline-block; padding: 14px 24px; color: #ffffff; font-size: 14px; font-weight: bold; text-decoration: none;">{{ __('mail.access') }}</a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
