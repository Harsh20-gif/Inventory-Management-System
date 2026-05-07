@extends('warehousezone.layouts.app')
@section('title', 'My Profile')
@section('content')

<div class="page-header-bar">
    <div><h1 class="page-heading">My Profile</h1><p class="page-subheading">Manage your account details and view performance metrics</p></div>
</div>

<div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start;">
    <!-- Profile Info -->
    <div class="form-card" style="flex:1;min-width:300px;text-align:center;">
        <div style="width:100px;height:100px;border-radius:50%;background:#f59e0b;color:white;display:flex;align-items:center;justify-content:center;font-size:3rem;font-weight:700;margin:0 auto 16px;">
            J
        </div>
        <h2 style="font-size:1.5rem;font-weight:700;color:#0f172a;margin-bottom:4px;">John Worker</h2>
        <p style="color:#64748b;margin-bottom:20px;">Warehouse Staff</p>
        
        <div style="text-align:left;border-top:1px solid #e2e8f0;padding-top:16px;">
            <div style="margin-bottom:12px;">
                <div style="font-size:0.75rem;color:#64748b;margin-bottom:2px;">Email</div>
                <div style="font-weight:600;">john.w@inventorypro.com</div>
            </div>
            <div style="margin-bottom:12px;">
                <div style="font-size:0.75rem;color:#64748b;margin-bottom:2px;">Phone</div>
                <div style="font-weight:600;">+1 234 567 8901</div>
            </div>
            <div style="margin-bottom:12px;">
                <div style="font-size:0.75rem;color:#64748b;margin-bottom:2px;">Employee ID</div>
                <div style="font-weight:600;">EMP-W-104</div>
            </div>
            <div style="margin-bottom:12px;">
                <div style="font-size:0.75rem;color:#64748b;margin-bottom:2px;">Assigned Zone</div>
                <div style="font-weight:600;">Zone A & C</div>
            </div>
        </div>
        <button class="btn-outline" style="width:100%;margin-top:16px;">Edit Profile</button>
    </div>

    <!-- Performance Metrics -->
    <div class="form-card" style="flex:2;min-width:400px;margin-bottom:0;">
        <h3 class="table-title" style="margin-bottom:16px;">My Performance (This Month)</h3>
        
        <div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:16px;margin-bottom:24px;">
            <div style="padding:16px;background:#f8fafc;border-radius:8px;text-align:center;">
                <div style="font-size:2rem;font-weight:700;color:#10b981;">142</div>
                <div style="font-size:0.85rem;color:#64748b;">Tasks Completed</div>
            </div>
            <div style="padding:16px;background:#f8fafc;border-radius:8px;text-align:center;">
                <div style="font-size:2rem;font-weight:700;color:#4f46e5;">3,500</div>
                <div style="font-size:0.85rem;color:#64748b;">Items Picked</div>
            </div>
            <div style="padding:16px;background:#f8fafc;border-radius:8px;text-align:center;">
                <div style="font-size:2rem;font-weight:700;color:#f59e0b;">99.2%</div>
                <div style="font-size:0.85rem;color:#64748b;">Accuracy Rate</div>
            </div>
        </div>
        
        <h3 class="table-title" style="margin-bottom:12px;">Recent Achievements</h3>
        <ul style="list-style:none;padding:0;margin:0;">
            <li style="padding:10px 0;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;gap:12px;">
                <i class="ph ph-medal" style="font-size:1.5rem;color:#f59e0b;"></i>
                <div>
                    <div style="font-weight:600;color:#0f172a;">Picker of the Week</div>
                    <div style="font-size:0.75rem;color:#64748b;">Awarded on May 1st, 2025</div>
                </div>
            </li>
            <li style="padding:10px 0;display:flex;align-items:center;gap:12px;">
                <i class="ph ph-check-circle" style="font-size:1.5rem;color:#10b981;"></i>
                <div>
                    <div style="font-weight:600;color:#0f172a;">100% Accuracy Day</div>
                    <div style="font-size:0.75rem;color:#64748b;">Achieved on April 28th, 2025</div>
                </div>
            </li>
        </ul>
    </div>
</div>
@endsection
