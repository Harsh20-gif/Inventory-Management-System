@extends('warehousezone.layouts.app')
@section('title', 'View Stock')
@section('content')

<div class="page-header-bar">
    <div><h1 class="page-heading">View Stock</h1><p class="page-subheading">Look up item locations and quantities</p></div>
</div>

<div class="table-container-premium" style="margin-bottom:0;">
    <div class="table-filter-bar">
        <div class="search-wrap"><i class="ph ph-magnifying-glass"></i><input type="text" class="search-input" placeholder="Search by SKU or Item Name..."></div>
        <select class="field-input" style="width:200px;"><option>All Zones</option><option>Zone A</option><option>Zone B</option><option>Zone C</option></select>
    </div>
    <table class="premium-table">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Item Name</th>
                <th>Zone/Location</th>
                <th>Quantity</th>
                <th>UOM</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php
            $stock=[
                ['sku'=>'RAW-01','name'=>'Steel Frame','loc'=>'Zone C-1','qty'=>120,'uom'=>'Pcs','status'=>'Good'],
                ['sku'=>'PRD-12','name'=>'Office Chair','loc'=>'Zone A-12','qty'=>45,'uom'=>'Box','status'=>'Good'],
                ['sku'=>'PKG-05','name'=>'Bubble Wrap','loc'=>'Zone B-4','qty'=>2,'uom'=>'Rolls','status'=>'Low Stock'],
            ];
            @endphp
            @foreach($stock as $s)
            <tr>
                <td style="font-weight:600;color:#4f46e5;">{{ $s['sku'] }}</td>
                <td><strong>{{ $s['name'] }}</strong></td>
                <td class="text-muted">{{ $s['loc'] }}</td>
                <td style="font-weight:700;">{{ $s['qty'] }}</td>
                <td class="text-muted">{{ $s['uom'] }}</td>
                <td>
                    @if($s['status']=='Good')<span class="status-pill status-completed">Good</span>
                    @else<span class="status-pill status-onhold">Low Stock</span>@endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
