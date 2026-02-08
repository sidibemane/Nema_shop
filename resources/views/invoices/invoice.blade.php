<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            line-height: 1.6;
            padding: 40px;
        }
        
        .header {
            display: table;
            width: 100%;
            margin-bottom: 40px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
        }
        
        .header-left {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }
        
        .header-right {
            display: table-cell;
            width: 40%;
            text-align: right;
            vertical-align: top;
        }
        
        .logo {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .company-info {
            font-size: 12px;
            color: #666;
            line-height: 1.8;
        }
        
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .invoice-number {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .invoice-date {
            font-size: 12px;
            color: #999;
        }
        
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        
        .info-box {
            display: table-cell;
            width: 48%;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .info-box + .info-box {
            margin-left: 4%;
        }
        
        .info-title {
            font-size: 14px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        
        .info-content {
            font-size: 12px;
            line-height: 1.8;
        }
        
        .info-content strong {
            display: inline-block;
            width: 120px;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        thead {
            background: #667eea;
            color: white;
        }
        
        thead th {
            padding: 15px 10px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
        }
        
        tbody tr {
            border-bottom: 1px solid #e0e0e0;
        }
        
        tbody tr:last-child {
            border-bottom: 2px solid #667eea;
        }
        
        tbody td {
            padding: 15px 10px;
            font-size: 12px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .product-name {
            font-weight: 600;
            color: #333;
        }
        
        .totals {
            margin-top: 20px;
            float: right;
            width: 350px;
        }
        
        .totals-row {
            display: table;
            width: 100%;
            padding: 10px 0;
        }
        
        .totals-label {
            display: table-cell;
            width: 60%;
            text-align: right;
            padding-right: 20px;
            font-size: 14px;
            color: #666;
        }
        
        .totals-value {
            display: table-cell;
            width: 40%;
            text-align: right;
            font-size: 14px;
            font-weight: 600;
        }
        
        .total-final {
            background: #667eea;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-top: 10px;
        }
        
        .total-final .totals-label,
        .total-final .totals-value {
            color: white;
            font-size: 18px;
            font-weight: bold;
        }
        
        .footer {
            clear: both;
            margin-top: 60px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
            text-align: center;
            font-size: 11px;
            color: #999;
        }
        
        .payment-info {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 30px 0;
            border-radius: 4px;
        }
        
        .payment-info-title {
            font-weight: bold;
            color: #856404;
            margin-bottom: 8px;
            font-size: 13px;
        }
        
        .payment-info-text {
            font-size: 12px;
            color: #856404;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-shipped {
            background: #e2d9f3;
            color: #5a2d82;
        }
        
        .status-delivered {
            background: #d4edda;
            color: #155724;
        }
        
        .thank-you {
            text-align: center;
            margin: 40px 0;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .thank-you h3 {
            color: #667eea;
            font-size: 20px;
            margin-bottom: 10px;
        }
        
        .thank-you p {
            color: #666;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-left">
            <div class="logo">Nema's Shop</div>
            <div class="company-info">
                <strong>Mode & Élégance</strong><br>
                Liberté 6, Dakar, Sénégal<br>
                Tél: +221 77 123 45 67<br>
                Email: contact@nemasshop.sn
            </div>
        </div>
        <div class="header-right">
            <div class="invoice-title">FACTURE</div>
            <div class="invoice-number">N° {{ $order->order_number }}</div>
            <div class="invoice-date">Date: {{ $order->created_at->format('d/m/Y') }}</div>
            <div style="margin-top: 10px;">
                @if($order->status == 'pending')
                    <span class="status-badge status-pending">En attente</span>
                @elseif($order->status == 'confirmed')
                    <span class="status-badge status-confirmed">Confirmée</span>
                @elseif($order->status == 'shipped')
                    <span class="status-badge status-shipped">Expédiée</span>
                @elseif($order->status == 'delivered')
                    <span class="status-badge status-delivered">Livrée</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Client Info -->
    <div class="info-section">
        <div class="info-box">
            <div class="info-title">Informations Client</div>
            <div class="info-content">
                <strong>Nom:</strong> {{ $order->customer_name }}<br>
                <strong>Téléphone:</strong> {{ $order->customer_phone }}<br>
                @if($order->customer_email)
                    <strong>Email:</strong> {{ $order->customer_email }}<br>
                @endif
                <strong>Adresse:</strong> {{ $order->delivery_address }}
            </div>
        </div>
        <div class="info-box">
            <div class="info-title">Informations Paiement</div>
            <div class="info-content">
                <strong>Mode de paiement:</strong> 
                @if($order->payment_method == 'wave')
                    Wave
                @elseif($order->payment_method == 'orange_money')
                    Orange Money
                @else
                    Carte bancaire
                @endif
                <br>
                <strong>Date commande:</strong> {{ $order->created_at->format('d/m/Y à H:i') }}<br>
                <strong>Statut:</strong> 
                @if($order->status == 'pending')
                    En attente de confirmation
                @elseif($order->status == 'confirmed')
                    Confirmée
                @elseif($order->status == 'shipped')
                    En cours de livraison
                @elseif($order->status == 'delivered')
                    Livrée
                @endif
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">#</th>
                <th style="width: 40%;">Produit</th>
                <th style="width: 15%;" class="text-center">Quantité</th>
                <th style="width: 17%;" class="text-right">Prix unitaire</th>
                <th style="width: 18%;" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    <div class="product-name">{{ $item->product->name }}</div>
                    <div style="font-size: 10px; color: #999;">{{ $item->product->category->name }}</div>
                </td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->price, 0, ',', ' ') }} FCFA</td>
                <td class="text-right"><strong>{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} FCFA</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals -->
    <div class="totals">
        <div class="totals-row">
            <div class="totals-label">Sous-total:</div>
            <div class="totals-value">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</div>
        </div>
        <div class="totals-row">
            <div class="totals-label">Frais de livraison:</div>
            <div class="totals-value">À définir</div>
        </div>
        <div class="totals-row total-final">
            <div class="totals-label">TOTAL:</div>
            <div class="totals-value">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</div>
        </div>
    </div>

    <!-- Payment Info -->
    <div style="clear: both;"></div>
    <div class="payment-info">
        <div class="payment-info-title">📞 Information importante</div>
        <div class="payment-info-text">
            Les frais de livraison seront confirmés lors de l'appel de notre équipe. 
            Vous serez contacté au {{ $order->customer_phone }} pour finaliser les détails.
        </div>
    </div>

    <!-- Thank You -->
    <div class="thank-you">
        <h3>Merci pour votre confiance!</h3>
        <p>Pour toute question, contactez-nous au +221 77 123 45 67 ou par email à contact@nemasshop.sn</p>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>
            Nema's Shop - Mode & Élégance | Liberté 6, Dakar, Sénégal<br>
            Tél: +221 77 123 45 67 | Email: contact@nemasshop.sn<br>
            <strong>Facture générée le {{ now()->format('d/m/Y à H:i') }}</strong>
        </p>
    </div>
</body>
</html>