@extends('warehousezone.layouts.app')
@section('title', 'Pick / Pack / Ship')
@section('content')

<div class="page-header-bar">
    <div><h1 class="page-heading">Outbound Orders</h1><p class="page-subheading">Pick items, pack boxes, and prepare for shipment</p></div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;">
    <!-- Pick List -->
    <div class="form-card" style="margin-bottom:0;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h3 class="table-title">Pick Queue</h3>
            <span class="badge" style="background:#4f46e5;">3 Orders</span>
        </div>
        
        @php
        $picks=[
            ['id'=>'ORD-095','items'=>4,'locs'=>'Zone A, Zone C','status'=>'Ready'],
            ['id'=>'ORD-096','items'=>1,'locs'=>'Zone B','status'=>'Ready'],
            ['id'=>'ORD-098','items'=>12,'locs'=>'Multiple','status'=>'In Progress'],
        ];
        @endphp
        
        @foreach($picks as $p)
        <div style="border:1px solid #e2e8f0;border-radius:8px;padding:12px;margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div style="font-weight:700;color:#0f172a;margin-bottom:4px;">{{ $p['id'] }}</div>
                <div style="font-size:0.8rem;color:#64748b;">{{ $p['items'] }} Items &bull; {{ $p['locs'] }}</div>
            </div>
            <button class="btn-primary-action" style="padding:6px 12px;font-size:0.75rem;">
                {{ $p['status']=='Ready' ? 'Start Pick' : 'Resume' }}
            </button>
        </div>
        @endforeach
    </div>

    <!-- Pack Station -->
    <div class="form-card" style="margin-bottom:0;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h3 class="table-title">Pack Station</h3>
            <span class="badge" style="background:#f59e0b;">1 Order</span>
        </div>
        
        <div style="border:1px solid #f59e0b;background:#fffbeb;border-radius:8px;padding:16px;">
            <div style="font-weight:700;color:#b45309;font-size:1.1rem;margin-bottom:8px;">ORD-094</div>
            <p style="font-size:0.85rem;color:#92400e;margin-bottom:12px;">All items picked. Ready for packing and label generation.</p>
            <button class="btn-primary-action" style="width:100%;background:#f59e0b;color:#fff;">Open Pack View</button>
        </div>
    </div>

    <!-- Shipping Dock -->
    <div class="form-card" style="margin-bottom:0;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h3 class="table-title">Shipping Dock</h3>
            <span class="badge" style="background:#10b981;">2 Orders</span>
        </div>
        
        <table class="premium-table" style="font-size:0.85rem;">
            <thead><tr><th>Order</th><th>Carrier</th><th>Action</th></tr></thead>
            <tbody>
                <tr>
                    <td style="font-weight:600;">ORD-091</td>
                    <td>FedEx Express</td>
                    <td><button class="btn-outline" style="padding:4px 8px;font-size:0.7rem;">Dispatch</button></td>
                </tr>
                <tr>
                    <td style="font-weight:600;">ORD-092</td>
                    <td>BlueDart</td>
                    <td><button class="btn-outline" style="padding:4px 8px;font-size:0.7rem;">Dispatch</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
