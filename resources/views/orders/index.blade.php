<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Pedidos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        .order-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .order-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 12px rgba(0,0,0,0.15);
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }
        .order-id {
            font-size: 1.25rem;
            font-weight: bold;
            color: #667eea;
        }
        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-processed {
            background: #d1fae5;
            color: #065f46;
        }
        .status-failed {
            background: #fee2e2;
            color: #991b1b;
        }
        .order-detail {
            margin-bottom: 0.75rem;
        }
        .order-label {
            font-size: 0.85rem;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .order-value {
            font-size: 1rem;
            color: #1f2937;
            margin-top: 0.25rem;
        }
        .order-amount {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .empty-state h2 {
            color: #6b7280;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .empty-state p {
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 Lista de Pedidos</h1>

        @if($orders->isEmpty())
            <div class="empty-state">
                <h2>No hay pedidos registrados</h2>
                <p>Los pedidos aparecerán aquí cuando se creen a través de la API</p>
            </div>
        @else
            <div class="orders-grid">
                @foreach($orders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-id">#{{ $order->id }}</div>
                            <span class="status-badge status-{{ $order->status }}">
                                {{ $order->status }}
                            </span>
                        </div>

                        <div class="order-detail">
                            <div class="order-label">Cliente</div>
                            <div class="order-value">{{ $order->customer_name }}</div>
                        </div>

                        <div class="order-detail">
                            <div class="order-label">Email</div>
                            <div class="order-value">{{ $order->customer_email }}</div>
                        </div>

                        <div class="order-detail">
                            <div class="order-label">Producto</div>
                            <div class="order-value">{{ $order->product_name }}</div>
                        </div>

                        <div class="order-detail">
                            <div class="order-label">Monto Total</div>
                            <div class="order-amount">${{ number_format($order->total_amount, 2) }}</div>
                        </div>

                        @if($order->external_username)
                            <div class="order-detail">
                                <div class="order-label">Username Externo</div>
                                <div class="order-value">{{ $order->external_username }}</div>
                            </div>
                        @endif

                        <div class="order-detail" style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #f0f0f0;">
                            <div class="order-label">Fecha de Creación</div>
                            <div class="order-value" style="font-size: 0.875rem;">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
