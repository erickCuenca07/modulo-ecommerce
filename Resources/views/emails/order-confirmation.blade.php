<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>
        @if($locale === 'en')
            Order Confirmation
        @elseif($locale === 'de')
            Bestellbestätigung
        @else
            Confirmación de Pedido
        @endif
    </title>
    <!--[if mso]>
    <style type="text/css">
        body, table, td, a { font-family: Arial, sans-serif !important; }
    </style>
    <![endif]-->
    <style>
        /* Reset styles */
        body, table, td, p, a, li, blockquote {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }
        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            outline: none;
            text-decoration: none;
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">
    <!-- Wrapper -->
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f3f4f6;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <!-- Container -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="max-width: 600px; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">

                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: 700; line-height: 1.2;">
                                @if($locale === 'en')
                                    Order Confirmed! 🎉
                                @elseif($locale === 'de')
                                    Bestellung bestätigt! 🎉
                                @else
                                    ¡Pedido Confirmado! 🎉
                                @endif
                            </h1>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <!-- Greeting -->
                            <p style="margin: 0 0 20px 0; font-size: 18px; color: #1f2937; font-weight: 600;">
                                @if($locale === 'en')
                                    Hello {{ $order->user->name ?? 'Customer' }},
                                @elseif($locale === 'de')
                                    Hallo {{ $order->user->name ?? 'Kunde' }},
                                @else
                                    Hola {{ $order->user->name ?? 'Cliente' }},
                                @endif
                            </p>

                            <p style="margin: 0 0 30px 0; font-size: 16px; color: #4b5563; line-height: 1.6;">
                                @if($locale === 'en')
                                    Thank you for your purchase! We're excited to confirm that your order has been received and is being processed.
                                @elseif($locale === 'de')
                                    Vielen Dank für Ihren Einkauf! Wir freuen uns, Ihnen mitteilen zu können, dass Ihre Bestellung eingegangen ist und bearbeitet wird.
                                @else
                                    ¡Gracias por tu compra! Nos complace confirmar que tu pedido ha sido recibido y está siendo procesado.
                                @endif
                            </p>

                            <!-- Order Details Card -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f9fafb; border-radius: 8px; margin: 30px 0; border: 1px solid #e5e7eb;">
                                <tr>
                                    <td style="padding: 25px;">
                                        <h2 style="margin: 0 0 20px 0; font-size: 20px; color: #1f2937; font-weight: 700;">
                                            @if($locale === 'en')
                                                Order Details
                                            @elseif($locale === 'de')
                                                Bestelldetails
                                            @else
                                                Detalles del Pedido
                                            @endif
                                        </h2>

                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="padding: 8px 0; font-size: 14px; color: #6b7280;">
                                                    @if($locale === 'en')
                                                        Order Number:
                                                    @elseif($locale === 'de')
                                                        Bestellnummer:
                                                    @else
                                                        Número de Pedido:
                                                    @endif
                                                </td>
                                                <td align="right" style="padding: 8px 0; font-size: 14px; color: #1f2937; font-weight: 600;">
                                                    #{{ $order->id }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; font-size: 14px; color: #6b7280;">
                                                    @if($locale === 'en')
                                                        Date:
                                                    @elseif($locale === 'de')
                                                        Datum:
                                                    @else
                                                        Fecha:
                                                    @endif
                                                </td>
                                                <td align="right" style="padding: 8px 0; font-size: 14px; color: #1f2937; font-weight: 600;">
                                                    {{ $order->created_at->format('d/m/Y') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; font-size: 14px; color: #6b7280;">
                                                    @if($locale === 'en')
                                                        Total:
                                                    @elseif($locale === 'de')
                                                        Gesamt:
                                                    @else
                                                        Total:
                                                    @endif
                                                </td>
                                                <td align="right" style="padding: 8px 0; font-size: 18px; color: #1f2937; font-weight: 700;">
                                                    {{ number_format($order->total, 2, ',', '.') }} €
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Items List -->
                            <h2 style="margin: 30px 0 15px 0; font-size: 20px; color: #1f2937; font-weight: 700;">
                                @if($locale === 'en')
                                    Items Ordered
                                @elseif($locale === 'de')
                                    Bestellte Artikel
                                @else
                                    Artículos Pedidos
                                @endif
                            </h2>

                            @foreach($order->items as $item)
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 15px; border: 1px solid #e5e7eb; border-radius: 6px; overflow: hidden;">
                                <tr>
                                    <td style="padding: 15px; background-color: #ffffff;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="font-size: 16px; color: #1f2937; font-weight: 600; padding-bottom: 8px;">
                                                    {{ $item->product->name ?? 'Producto' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                                        <tr>
                                                            <td style="font-size: 14px; color: #6b7280;">
                                                                @if($locale === 'en')
                                                                    Quantity:
                                                                @elseif($locale === 'de')
                                                                    Menge:
                                                                @else
                                                                    Cantidad:
                                                                @endif
                                                                <strong style="color: #1f2937;">{{ $item->quantity }}</strong>
                                                            </td>
                                                            <td align="right" style="font-size: 16px; color: #1f2937; font-weight: 600;">
                                                                {{ number_format($item->subtotal, 2, ',', '.') }} €
                                                            </td>
                                                        </tr>
                                                        @if($item->stock_insufficient)
                                                        <tr>
                                                            <td colspan="2" style="padding-top: 8px;">
                                                                <span style="display: inline-block; padding: 4px 12px; background-color: #fef3c7; color: #92400e; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                                                    @if($locale === 'en')
                                                                        ⚠️ Partial Stock: {{ $item->quantity_fulfilled }}/{{ $item->quantity }} fulfilled
                                                                    @elseif($locale === 'de')
                                                                        ⚠️ Teilweise Lagerbestand: {{ $item->quantity_fulfilled }}/{{ $item->quantity }} erfüllt
                                                                    @else
                                                                        ⚠️ Stock Parcial: {{ $item->quantity_fulfilled }}/{{ $item->quantity }} cumplido
                                                                    @endif
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            @endforeach

                            <!-- Partial Stock Warning -->
                            @if($hasPartialStock)
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: 30px 0; background-color: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <p style="margin: 0 0 10px 0; font-size: 16px; color: #92400e; font-weight: 700;">
                                            @if($locale === 'en')
                                                ⚠️ Partial Stock Notice
                                            @elseif($locale === 'de')
                                                ⚠️ Hinweis zu teilweisem Lagerbestand
                                            @else
                                                ⚠️ Aviso de Stock Parcial
                                            @endif
                                        </p>
                                        <p style="margin: 0; font-size: 14px; color: #78350f; line-height: 1.6;">
                                            @if($locale === 'en')
                                                Some items in your order have limited stock availability. We've processed what we could and will notify you when the remaining items are back in stock.
                                            @elseif($locale === 'de')
                                                Einige Artikel in Ihrer Bestellung haben begrenzte Lagerverfügbarkeit. Wir haben verarbeitet, was wir konnten, und werden Sie benachrichtigen, wenn die restlichen Artikel wieder auf Lager sind.
                                            @else
                                                Algunos artículos de tu pedido tienen disponibilidad limitada de stock. Hemos procesado lo que pudimos y te notificaremos cuando los artículos restantes vuelvan a estar en stock.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <!-- Invoice Notice -->
                            <p style="margin: 30px 0 20px 0; font-size: 14px; color: #6b7280; line-height: 1.6;">
                                @if($locale === 'en')
                                    Your invoice has been attached to this email. You can also download it from your order history.
                                @elseif($locale === 'de')
                                    Ihre Rechnung wurde dieser E-Mail beigefügt. Sie können sie auch aus Ihrem Bestellverlauf herunterladen.
                                @else
                                    Tu factura ha sido adjuntada a este correo. También puedes descargarla desde tu historial de pedidos.
                                @endif
                            </p>

                            <!-- CTA Button -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td align="center" style="padding: 20px 0;">
                                        <a href="{{ url('/orders') }}" style="display: inline-block; padding: 14px 28px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 16px;">
                                            @if($locale === 'en')
                                                View Order Details
                                            @elseif($locale === 'de')
                                                Bestelldetails anzeigen
                                            @else
                                                Ver Detalles del Pedido
                                            @endif
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Closing -->
                            <p style="margin: 30px 0 0 0; font-size: 16px; color: #4b5563; line-height: 1.6;">
                                @if($locale === 'en')
                                    If you have any questions, please don't hesitate to contact our support team.
                                @elseif($locale === 'de')
                                    Wenn Sie Fragen haben, zögern Sie bitte nicht, unser Support-Team zu kontaktieren.
                                @else
                                    Si tienes alguna pregunta, no dudes en contactar con nuestro equipo de soporte.
                                @endif
                            </p>

                            <p style="margin: 20px 0 0 0; font-size: 16px; color: #1f2937; font-weight: 600;">
                                @if($locale === 'en')
                                    Best regards,<br>
                                    The {{ config('app.name') }} Team
                                @elseif($locale === 'de')
                                    Mit freundlichen Grüßen,<br>
                                    Das {{ config('app.name') }} Team
                                @else
                                    Saludos cordiales,<br>
                                    El equipo de {{ config('app.name') }}
                                @endif
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 30px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="margin: 0 0 10px 0; font-size: 14px; color: #6b7280;">
                                © {{ date('Y') }} {{ config('app.name') }}.
                                @if($locale === 'en')
                                    All rights reserved.
                                @elseif($locale === 'de')
                                    Alle Rechte vorbehalten.
                                @else
                                    Todos los derechos reservados.
                                @endif
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #9ca3af;">
                                @if($locale === 'en')
                                    This is an automated email. Please do not reply.
                                @elseif($locale === 'de')
                                    Dies ist eine automatische E-Mail. Bitte antworten Sie nicht.
                                @else
                                    Este es un correo automatizado. Por favor, no respondas.
                                @endif
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
