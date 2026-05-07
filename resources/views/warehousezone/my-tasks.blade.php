@extends('warehousezone.layouts.app')
@section('title', 'My Tasks')
@section('content')

<div class="page-header-bar">
    <div><h1 class="page-heading">My Assigned Tasks</h1><p class="page-subheading">Tasks currently assigned to you</p></div>
</div>

<div class="table-container-premium" style="margin-bottom:0;">
    <table class="premium-table">
        <thead>
            <tr>
                <th>Task ID</th>
                <th>Type</th>
                <th>Location</th>
                <th>Assigned By</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php
            $tasks=[
                ['id'=>'TSK-1042','type'=>'Pick Order','zone'=>'Zone A','by'=>'Admin','status'=>'Pending','pri'=>'High'],
                ['id'=>'TSK-1043','type'=>'Put Away','zone'=>'Receiving','by'=>'System','status'=>'Pending','pri'=>'Medium'],
                ['id'=>'TSK-1044','type'=>'Cycle Count','zone'=>'Zone C','by'=>'Warehouse Mgr','status'=>'In Progress','pri'=>'Low'],
                ['id'=>'TSK-1040','type'=>'Stock Transfer','zone'=>'Zone B','by'=>'System','status'=>'Completed','pri'=>'Medium'],
            ];
            @endphp
            @foreach($tasks as $t)
            <tr>
                <td style="font-weight:600;">{{ $t['id'] }}</td>
                <td><strong>{{ $t['type'] }}</strong></td>
                <td class="text-muted">{{ $t['zone'] }}</td>
                <td class="text-muted">{{ $t['by'] }}</td>
                <td>
                    @if($t['status']=='Completed')<span class="status-pill status-completed">Completed</span>
                    @elseif($t['status']=='In Progress')<span class="status-pill status-inprogress">In Progress</span>
                    @else<span class="status-pill status-pending">Pending</span>@endif
                </td>
                <td>
                    @if($t['pri']=='High')<span class="status-pill status-onhold">High</span>
                    @elseif($t['pri']=='Medium')<span class="status-pill status-inprogress">Medium</span>
                    @else<span class="status-pill status-completed">Low</span>@endif
                </td>
                <td>
                    @if($t['status']!='Completed')
                    <button class="btn-primary-action" style="padding:4px 12px;font-size:0.75rem;">Action</button>
                    @else
                    <span class="text-muted"><i class="ph ph-check-circle"></i> Done</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
