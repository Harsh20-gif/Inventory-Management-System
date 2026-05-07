@extends('warehousezone.layouts.app')
@section('title', 'Stock Transfer')
@section('content')

<div class="page-header-bar">
    <div><h1 class="page-heading">Stock Transfer</h1><p class="page-subheading">Move items between warehouse locations or zones</p></div>
</div>

<div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start;">
    <!-- Transfer Form -->
    <div class="form-card" style="flex:1;min-width:350px;margin-bottom:0;">
        <h3 class="table-title" style="margin-bottom:16px;">New Transfer Request</h3>
        
        <div class="form-field">
            <label class="field-label">Scan Item Barcode</label>
            <input type="text" class="field-input" placeholder="Barcode or SKU...">
        </div>
        
        <div class="form-field">
            <label class="field-label">Quantity to Move</label>
            <input type="number" class="field-input" value="1" min="1">
        </div>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div class="form-field">
                <label class="field-label">From Location</label>
                <input type="text" class="field-input" placeholder="e.g. Zone A-01">
            </div>
            <div class="form-field">
                <label class="field-label">To Location</label>
                <input type="text" class="field-input" placeholder="e.g. Zone B-05">
            </div>
        </div>
        
        <div class="form-field">
            <label class="field-label">Reason</label>
            <select class="field-input">
                <option>Consolidation</option>
                <option>Damaged Bin</option>
                <option>Picking Replenishment</option>
                <option>Other</option>
            </select>
        </div>
        
        <button class="btn-primary-action" style="width:100%;margin-top:12px;">Initiate Transfer</button>
    </div>

    <!-- Recent Transfers -->
    <div class="table-container-premium" style="flex:2;min-width:400px;margin-bottom:0;">
        <div class="table-header">
            <h3 class="table-title">Recent Transfers</h3>
        </div>
        <table class="premium-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @php
                $transfers=[
                    ['item'=>'Steel Frame (RAW-01)','qty'=>10,'from'=>'Docking','to'=>'Zone C-1','status'=>'Completed'],
                    ['item'=>'Office Chair','qty'=>5,'from'=>'Zone A-12','to'=>'Dispatch','status'=>'In Progress'],
                    ['item'=>'MDF Board 18mm','qty'=>20,'from'=>'Zone B-4','to'=>'Zone B-2','status'=>'Completed'],
                ];
                @endphp
                @foreach($transfers as $t)
                <tr>
                    <td><strong>{{ $t['item'] }}</strong></td>
                    <td style="font-weight:600;">{{ $t['qty'] }}</td>
                    <td class="text-muted">{{ $t['from'] }}</td>
                    <td class="text-muted"><i class="ph ph-arrow-right" style="margin-right:4px;"></i>{{ $t['to'] }}</td>
                    <td>
                        @if($t['status']=='Completed')<span class="status-pill status-completed">Completed</span>
                        @else<span class="status-pill status-inprogress">In Progress</span>@endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
