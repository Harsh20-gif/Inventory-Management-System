@extends('warehousezone.layouts.app')
@section('title', 'Warehouse Dashboard')
@section('content')

<div class="page-header-bar">
    <div><h1 class="page-heading">Warehouse Overview</h1><p class="page-subheading">Your daily tasks and operational metrics</p></div>
    <div style="display:flex;gap:12px;">
        <button class="btn-outline"><i class="ph ph-clock"></i> Punch In</button>
        <button class="btn-primary-action"><i class="ph ph-barcode"></i> Scan Item</button>
    </div>
</div>

<!-- Metrics Row -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:20px;">
    @php
    $metrics = [
        ['title'=>'Pending Put-Aways','value'=>'14','icon'=>'ph-box-arrow-down','color'=>'#f59e0b'],
        ['title'=>'Orders to Pick','value'=>'28','icon'=>'ph-package','color'=>'#4f46e5'],
        ['title'=>'Items to Count','value'=>'150','icon'=>'ph-clipboard-text','color'=>'#10b981'],
        ['title'=>'Low Stock Alerts','value'=>'5','icon'=>'ph-warning','color'=>'#ef4444'],
    ];
    @endphp
    @foreach($metrics as $m)
    <div class="form-card" style="margin-bottom:0;display:flex;align-items:center;padding:16px;gap:16px;cursor:pointer;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
        <div style="width:50px;height:50px;border-radius:12px;background:{{ $m['color'] }}15;color:{{ $m['color'] }};display:flex;align-items:center;justify-content:center;font-size:1.8rem;">
            <i class="ph {{ $m['icon'] }}"></i>
        </div>
        <div>
            <div style="font-size:1.6rem;font-weight:700;color:#0f172a;line-height:1;">{{ $m['value'] }}</div>
            <div style="font-size:0.8rem;color:#64748b;margin-top:4px;">{{ $m['title'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start;">
    <!-- My Active Tasks -->
    <div class="table-container-premium" style="flex:2;min-width:400px;margin-bottom:0;">
        <div class="table-header">
            <h3 class="table-title">My Active Tasks</h3>
            <a href="/warehouse/tasks" class="btn-outline" style="padding:4px 10px;font-size:0.75rem;">View All</a>
        </div>
        <table class="premium-table">
            <thead>
                <tr>
                    <th>Task ID</th>
                    <th>Type</th>
                    <th>Location/Zone</th>
                    <th>Priority</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                $tasks=[
                    ['id'=>'TSK-1042','type'=>'Pick Order','zone'=>'Zone A - Racks 1-5','pri'=>'High'],
                    ['id'=>'TSK-1043','type'=>'Put Away','zone'=>'Receiving Dock','pri'=>'Medium'],
                    ['id'=>'TSK-1044','type'=>'Cycle Count','zone'=>'Zone C - Bin 12','pri'=>'Low'],
                ];
                @endphp
                @foreach($tasks as $t)
                <tr>
                    <td style="font-weight:600;">{{ $t['id'] }}</td>
                    <td><strong>{{ $t['type'] }}</strong></td>
                    <td class="text-muted">{{ $t['zone'] }}</td>
                    <td>
                        @if($t['pri']=='High')<span class="status-pill status-onhold">High</span>
                        @elseif($t['pri']=='Medium')<span class="status-pill status-inprogress">Medium</span>
                        @else<span class="status-pill status-completed">Low</span>@endif
                    </td>
                    <td><button class="btn-primary-action" style="padding:4px 12px;font-size:0.75rem;">Start</button></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Quick Operations -->
    <div class="form-card" style="flex:1;min-width:300px;margin-bottom:0;padding:20px;">
        <h3 class="table-title" style="margin-bottom:16px;">Quick Links</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <a href="/warehouse/operations/receive" class="btn-outline" style="display:flex;flex-direction:column;align-items:center;padding:16px;text-decoration:none;color:#0f172a;border-color:#e2e8f0;background:#f8fafc;">
                <i class="ph ph-truck" style="font-size:1.8rem;color:#4f46e5;margin-bottom:8px;"></i>
                <span style="font-size:0.85rem;font-weight:600;">Receive</span>
            </a>
            <a href="/warehouse/operations/put-away" class="btn-outline" style="display:flex;flex-direction:column;align-items:center;padding:16px;text-decoration:none;color:#0f172a;border-color:#e2e8f0;background:#f8fafc;">
                <i class="ph ph-box-arrow-down" style="font-size:1.8rem;color:#f59e0b;margin-bottom:8px;"></i>
                <span style="font-size:0.85rem;font-weight:600;">Put Away</span>
            </a>
            <a href="/warehouse/operations/pick-pack" class="btn-outline" style="display:flex;flex-direction:column;align-items:center;padding:16px;text-decoration:none;color:#0f172a;border-color:#e2e8f0;background:#f8fafc;">
                <i class="ph ph-package" style="font-size:1.8rem;color:#10b981;margin-bottom:8px;"></i>
                <span style="font-size:0.85rem;font-weight:600;">Pick/Pack</span>
            </a>
            <a href="/warehouse/operations/count" class="btn-outline" style="display:flex;flex-direction:column;align-items:center;padding:16px;text-decoration:none;color:#0f172a;border-color:#e2e8f0;background:#f8fafc;">
                <i class="ph ph-clipboard-text" style="font-size:1.8rem;color:#8b5cf6;margin-bottom:8px;"></i>
                <span style="font-size:0.85rem;font-weight:600;">Count</span>
            </a>
        </div>
    </div>
</div>
@endsection
