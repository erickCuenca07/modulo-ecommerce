<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'E-commerce') }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
        }
        .message {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 30px;
            line-height: 1.7;
        }
        .features {
            margin: 30px 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        .feature {
            display: flex;
            align-items: center;
            padding: 15px;
            background-color: #f7fafc;
            border-radius: 6px;
            border-left: 4px solid #667eea;
        }
        .feature-icon {
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }
        .feature-text {
            font-size: 14px;
            color: #4a5568;
            font-weight: 500;
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.4);
        }
        .footer {
            background-color: #f7fafc;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        .salutation {
            font-size: 14px;
            color: #718096;
            margin-bottom: 10px;
        }
        .company-name {
            font-weight: 600;
            color: #2d3748;
        }
        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 4px;
            }
            .content {
                padding: 20px 15px;
            }
            .header {
                padding: 20px 15px;
            }
            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ config('app.name', 'E-commerce') }}</h1>
        </div>

        <div class="content">
            <div class="greeting">
                {{ $greeting }}
            </div>

            <div class="message">
                {{ $intro }}
            </div>

            <div class="features">
                <div class="feature">
                    <div class="feature-icon">✓</div>
                    <span class="feature-text">{{ __('emails.welcome.features.quality') }}</span>
                </div>
                <div class="feature">
                    <div class="feature-icon">✓</div>
                    <span class="feature-text">{{ __('emails.welcome.features.fast_shipping') }}</span>
                </div>
                <div class="feature">
                    <div class="feature-icon">✓</div>
                    <span class="feature-text">{{ __('emails.welcome.features.24_7_support') }}</span>
                </div>
                <div class="feature">
                    <div class="feature-icon">✓</div>
                    <span class="feature-text">{{ __('emails.welcome.features.guarantee') }}</span>
                </div>
            </div>

            <div class="button-container">
                <a href="{{ $ctaUrl }}" class="button">
                    {{ $action }}
                </a>
            </div>

            <div class="message">
                {{ $outro }}
            </div>
        </div>

        <div class="footer">
            <div class="salutation">
                {{ $salutation }}
                <div class="company-name">{{ config('app.name', 'E-commerce') }}</div>
            </div>
        </div>
    </div>
</body>
</html>
