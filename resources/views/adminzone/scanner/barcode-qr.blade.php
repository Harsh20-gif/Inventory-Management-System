@extends('adminzone.layouts.app')
@section('title', 'Barcode / QR Scanner')
@section('content')
<div class="page-header-bar">
    <div><h1 class="page-heading">Barcode / QR Scanner</h1><p class="page-subheading">Scan product barcodes or QR codes for quick lookup</p></div>
</div>
<div style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap;">
    <div class="form-card" style="flex:1;min-width:280px;text-align:center;">
        <div style="width:80px;height:80px;border-radius:50%;background:#e0e7ff;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:2.5rem;color:#4f46e5;">
            <i class="ph ph-barcode"></i>
        </div>
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:6px;">Scan a Code</h3>
        <p style="font-size:0.8rem;color:#64748b;margin-bottom:20px;">Point your camera at a barcode or QR code, or enter it manually below.</p>
        <div class="form-field" style="text-align:left;margin-bottom:12px;">
            <label class="field-label">Manual Entry</label>
            <div style="display:flex;gap:8px;">
                <input type="text" class="field-input" placeholder="Enter barcode or SKU..." style="flex:1;">
                <button class="btn-primary-action" style="padding:10px 14px;"><i class="ph ph-magnifying-glass"></i></button>
            </div>
        </div>
    </div>
    <div class="table-container-premium" style="flex:2;min-width:300px;margin-bottom:0;">
        <div class="table-header"><h3 class="table-title">Recent Scans</h3></div>
        <table class="premium-table">
            <thead><tr><th>Scanned At</th><th>Barcode</th><th>Product</th><th>Stock</th><th>Location</th></tr></thead>
            <tbody>
                <tr><td class="text-muted">10:32 AM</td><td class="text-muted">PRD-0001</td><td><strong>Office Chair</strong></td><td style="font-weight:700;">150</td><td class="text-muted">WH-01 / Zone A</td></tr>
                <tr><td class="text-muted">09:55 AM</td><td class="text-muted">PRD-0002</td><td><strong>Work Table</strong></td><td style="font-weight:700;">80</td><td class="text-muted">WH-02 / Zone B</td></tr>
                <tr><td class="text-muted">09:20 AM</td><td class="text-muted">RAW-0001</td><td><strong>Steel Sheet 2mm</strong></td><td style="color:#ef4444;font-weight:700;">0</td><td class="text-muted">WH-01 / Zone C</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
