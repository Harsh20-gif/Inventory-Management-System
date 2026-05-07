@extends('warehousezone.layouts.app')
@section('title', 'Receive Goods')
@section('content')

<div class="page-header-bar">
    <div><h1 class="page-heading">Receive Goods</h1><p class="page-subheading">Process incoming shipments against Purchase Orders</p></div>
</div>

<div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start;">
    <!-- Scanner/Entry Block -->
    <div class="form-card" style="flex:1;min-width:300px;margin-bottom:0;">
        <h3 class="table-title" style="margin-bottom:16px;">Scan Incoming Shipment</h3>
        <div class="form-field">
            <label class="field-label">PO Number or Shipment ID</label>
            <div style="display:flex;gap:8px;">
                <input type="text" class="field-input" placeholder="e.g. PO-2025-081" style="flex:1;">
                <button class="btn-primary-action" style="padding:10px 14px;"><i class="ph ph-magnifying-glass"></i></button>
            </div>
        </div>
        <div style="text-align:center;margin:24px 0;">
            <div style="display:inline-flex;align-items:center;justify-content:center;width:80px;height:80px;border-radius:50%;background:#e0e7ff;color:#4f46e5;font-size:2.5rem;margin-bottom:12px;">
                <i class="ph ph-barcode"></i>
            </div>
            <p style="font-size:0.85rem;color:#64748b;">Waiting for scanner input...</p>
        </div>
    </div>

    <!-- Incoming Orders List -->
    <div class="table-container-premium" style="flex:2;min-width:400px;margin-bottom:0;">
        <div class="table-header">
            <h3 class="table-title">Expected Deliveries Today</h3>
        </div>
        <table class="premium-table">
            <thead>
                <tr>
                    <th>PO Number</th>
                    <th>Supplier</th>
                    <th>Items</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                $pos=[
                    ['po'=>'PO-2025-081','sup'=>'Steel Traders Inc','items'=>'2 pallets','status'=>'Arrived'],
                    ['po'=>'PO-2025-082','sup'=>'WoodWorks Co','items'=>'150 boards','status'=>'Expected'],
                    ['po'=>'PO-2025-083','sup'=>'Fasteners Direct','items'=>'5 boxes','status'=>'Expected'],
                ];
                @endphp
                @foreach($pos as $p)
                <tr>
                    <td style="font-weight:600;color:#4f46e5;">{{ $p['po'] }}</td>
                    <td><strong>{{ $p['sup'] }}</strong></td>
                    <td class="text-muted">{{ $p['items'] }}</td>
                    <td>
                        @if($p['status']=='Arrived')<span class="status-pill status-completed">Arrived</span>
                        @else<span class="status-pill status-pending">Expected</span>@endif
                    </td>
                    <td><button class="btn-outline" style="padding:4px 12px;font-size:0.75rem;">Receive</button></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
