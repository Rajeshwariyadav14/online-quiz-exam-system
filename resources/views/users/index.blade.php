@extends('layouts.master')

@section('content')

<div class="dashboard-grid">

    <!-- TITLE -->
    <div class="title-box" style="text-align: center; margin-bottom: 20px;">
        <h1 class="page-title" style="margin-bottom: 10px;">
            👥 Users Management
        </h1>
        <p style="color: var(--text-muted); font-size: 18px;">
            Manage students, administrators and their roles.
        </p>
    </div>

    <!-- TOP ACTION -->
    <div style="display: flex; justify-content: flex-end; margin-bottom: 24px; width: 100%;">
        <a href="{{ route('users.create') }}" class="btn-hero-primary" style="padding: 12px 24px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add New User
        </a>
    </div>

    <!-- TABLE PANEL -->
    <div class="dashboard-panel" style="padding: 0; overflow: hidden;">
        
        <div class="panel-header-row" style="padding: 24px; margin: 0; border-bottom: 1px solid var(--border-color); background: rgba(0,0,0,0.2);">
            <h2 class="section-header-title" style="margin: 0;">Users List</h2>
        </div>

        <div style="overflow-x: auto;">
            <table class="dt-select" style="width: 100%; border-collapse: collapse; text-align: left; table-layout: fixed;">
                <colgroup>
                    <col style="width: 50px;">
                    <col style="width: 220px;">
                    <col>
                    <col style="width: 120px;">
                    <col style="width: 220px;">
                </colgroup>
                <thead style="background: rgba(255,255,255,0.02); border-bottom: 1px solid var(--border-color);">
                    <tr>
                        <th style="text-align:center; padding: 16px 12px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Select</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Name</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Email</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Role</th>
                        <th style="padding: 16px 24px; color: var(--text-muted); font-weight: 600; font-size: 13px; text-transform: uppercase;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                    <tr data-entry-id="{{ $user->id }}" style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                        <td style="text-align:center; padding: 16px 12px;">
                            <input type="checkbox" name="select[]" value="{{ $user->id }}" style="width: 16px; height: 16px; accent-color: var(--color-primary);">
                        </td>
                        <td style="padding: 16px 24px; font-weight: 600; color: white;">
                            <div style="display: flex; align-items: center; gap: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <div class="student-avatar" style="width: 32px; height: 32px; font-size: 11px; display:flex; align-items:center; justify-content:center; background: rgba(255,255,255,0.08); border-radius:50%; color:#fff;">
                                    @php
                                        $initials = 'US';
                                        if(isset($user->name)){
                                            $parts = explode(' ', $user->name);
                                            $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                                        }
                                    @endphp
                                    {{ $initials }}
                                </div>
                                <span style="display:inline-block; min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td style="padding: 16px 24px; color: var(--text-muted); overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $user->email }}</td>
                        <td style="padding: 16px 24px;">
                            @if(($user->role->title ?? '') == 'Admin')
                                <span class="score-badge pass" style="background: rgba(168, 85, 247, 0.2); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.3);">Admin</span>
                            @else
                                <span class="score-badge" style="background: rgba(14, 165, 233, 0.2); color: #38bdf8; border: 1px solid rgba(14, 165, 233, 0.3);">Student</span>
                            @endif
                        </td>
                        <td style="padding: 16px 24px; text-align: right; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('users.show', $user->id) }}" class="panel-link-btn" style="padding: 6px 10px; font-size: 12px;" title="View">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </a>
                                <a href="{{ route('users.edit', $user->id) }}" class="panel-link-btn" style="padding: 6px 10px; font-size: 12px; background: rgba(56, 189, 248, 0.1); color: #38bdf8;" title="Edit">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                </a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('{{ trans('quickadmin.are_you_sure') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="panel-link-btn" style="padding: 6px 10px; font-size: 12px; background: rgba(239, 68, 68, 0.1); color: #ef4444;" title="Delete">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">😔 No Users Found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@stop

@section('javascript')
<script>
    window.route_mass_crud_entries_destroy = '{{ route('users.mass_destroy') }}';
</script>
@endsection
