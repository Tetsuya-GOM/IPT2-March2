<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Product Info</title>
    <style>
        body {
            background-color: #f9fafb;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header {
            border-bottom: 2px solid #667eea;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 24px;
            color: #111827;
            margin: 0 0 4px 0;
        }
        .header p {
            font-size: 13px;
            color: #6b7280;
            margin: 0;
        }
        .section {
            margin-bottom: 20px;
        }
        .section h2 {
            font-size: 14px;
            color: #6b7280;
            margin: 0 0 4px 0;
            font-weight: normal;
        }
        .section p {
            font-size: 14px;
            color: #374151;
            line-height: 1.5;
            margin: 0;
        }
        .price {
            font-size: 28px;
            font-weight: bold;
            color: #111827;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 600;
        }
        .badge-green {
            background-color: #d1fae5;
            color: #065f46;
        }
        .badge-red {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .grid {
            display: table;
            width: 100%;
            border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
            padding: 16px 0;
            margin-bottom: 20px;
        }
        .grid-cell {
            display: table-cell;
            width: 50%;
            padding: 0 8px;
        }
        .timestamps {
            border-top: 1px solid #e5e7eb;
            padding-top: 16px;
            font-size: 12px;
            color: #9ca3af;
        }
        .footer {
            border-top: 1px solid #e5e7eb;
            margin-top: 20px;
            padding-top: 10px;
            font-size: 12px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>{{ $product->name }}</h1>
            <p>SKU: {{ $product->sku }}</p>
        </div>

        <!-- Price & Stock -->
        <div class="grid">
            <div class="grid-cell">
                <h2>Price</h2>
                <p class="price">₱{{ number_format($product->price, 2) }}</p>
            </div>
            <div class="grid-cell">
                <h2>Stock</h2>
                <span class="badge {{ $product->stock > 0 ? 'badge-green' : 'badge-red' }}">
                    {{ $product->stock }} {{ $product->stock == 1 ? 'unit' : 'units' }}
                </span>
            </div>
        </div>

        <!-- Description -->
        @if ($product->description)
            <div class="section">
                <h2>Description</h2>
                <p>{{ $product->description }}</p>
            </div>
        @endif

        <!-- Timestamps -->
        <div class="timestamps">
            <p>Created: {{ $product->created_at->format('M d, Y H:i') }}</p>
            <p>Updated: {{ $product->updated_at->format('M d, Y H:i') }}</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>
