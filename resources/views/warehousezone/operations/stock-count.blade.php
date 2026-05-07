@extends('warehousezone.layouts.app')
@section('title', 'Stock Count (Cycle Counting)')
@section('content')

<div class="page-header-bar">
    <div><h1 class="page-heading">Stock Count</h1><p class="page-subheading">Perform physical inventory checks and audit discrepancies</p></div>
    <button class="btn-primary-action"><i class="ph ph-plus"></i> New Count Task</button>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;">
    <!-- Active Tasks -->
    @php
    $counts=[
        ['zone'=>'Zone A - Racks 1-5','type'=>'Quarterly Audit','progress'=>45,'items'=>120],
        ['zone'=>'Zone C - High Value','type'=>'Cycle Count','progress'=>10,'items'=>25],
        ['zone'=>'Zone B - Racks 10-12','type'=>'Discrepancy Check','progress'=>80,'items'=>10],
    ];
    @endphp

    @foreach($counts as $c)
    <div class="form-card" style="margin-bottom:0;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <div style="font-weight:700;color:#0f172a;">{{ $c['zone'] }}</div>
            <span class="status-pill {{ $c['progress']<50 ? 'status-pending' : 'status-inprogress' }}">{{ $c['type'] }}</span>
        </div>
        <p style="font-size:0.85rem;color:#64748b;margin-bottom:16px;">Items to count: <strong>{{ $c['items'] }}</strong></p>
        
        <div style="margin-bottom:16px;">
            <div style="display:flex;justify-content:space-between;font-size:0.75rem;margin-bottom:4px;color:#64748b;">
                <span>Progress</span>
                <span>{{ $c['progress'] }}%</span>
            </div>
            <div style="width:100%;height:6px;background:#e2e8f0;border-radius:3px;overflow:hidden;">
                <div style="height:100%;background:#4f46e5;width:{{ $c['progress'] }}%;"></div>
            </div>
        </div>
        
        <button class="btn-primary-action" style="width:100%;">Continue Counting</button>
    </div>
    @endforeach
</div>
@endsection
