@extends('warehousezone.layouts.app')
@section('title', 'Put Away (Stock In)')
@section('content')

<div class="page-header-bar">
    <div><h1 class="page-heading">Put Away Items</h1><p class="page-subheading">Move received items to their assigned storage bins</p></div>
</div>

<div class="table-container-premium" style="margin-bottom:0;">
    <div class="table-filter-bar">
        <div class="search-wrap"><i class="ph ph-magnifying-glass"></i><input type="text" class="search-input" placeholder="Scan Item or Pallet ID..."></div>
        <button class="btn-primary-action"><i class="ph ph-check"></i> Complete Selected</button>
    </div>
    <table class="premium-table">
        <thead>
            <tr>
                <th style="width:40px;"><input type="checkbox"></th>
                <th>Receipt ID</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Suggested Location</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php
            $putaways=[
                ['rcpt'=>'RCV-1021','product'=>'Steel Sheet 2mm','qty'=>'50 Sheets','loc'=>'Zone A - Rack 2 - Bin A4','status'=>'Pending'],
                ['rcpt'=>'RCV-1021','product'=>'Aluminum Profile','qty'=>'200 Pcs','loc'=>'Zone A - Rack 3 - Bin B1','status'=>'Pending'],
                ['rcpt'=>'RCV-1020','product'=>'Office Chair Castors','qty'=>'500 Pcs','loc'=>'Zone C - Bin 44','status'=>'In Progress'],
            ];
            @endphp
            @foreach($putaways as $p)
            <tr>
                <td><input type="checkbox"></td>
                <td class="text-muted">{{ $p['rcpt'] }}</td>
                <td><strong>{{ $p['product'] }}</strong></td>
                <td style="font-weight:600;">{{ $p['qty'] }}</td>
                <td style="color:#4f46e5;font-weight:600;"><i class="ph ph-map-pin"></i> {{ $p['loc'] }}</td>
                <td>
                    @if($p['status']=='Pending')<span class="status-pill status-pending">Pending</span>
                    @else<span class="status-pill status-inprogress">In Progress</span>@endif
                </td>
                <td>
                    <button class="btn-primary-action" style="padding:4px 12px;font-size:0.75rem;">Confirm</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
