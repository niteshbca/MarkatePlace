@extends('admin.layout')
@section('page-title', 'User Management')

@section('content')

<!-- ══ USER SEARCH SECTION ══ -->
<div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; padding:28px; margin-bottom:32px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
    <form method="GET" action="{{ route('admin.users') }}" style="display:flex; gap:16px; align-items:end;">
        <div style="flex:1;">
            <label style="display:block; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:10px;">Search Name or Email</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name or email..." 
                   style="width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:12px 16px; font-family:'Outfit',sans-serif; background:#f8fafc; font-size:0.9rem; outline:none; transition:all 0.15s;"
                   onfocus="this.style.background='#fff';this.style.borderColor='#2563eb'">
        </div>
        <button type="submit" style="background:#2563eb; color:#fff; font-weight:800; padding:12px 32px; border-radius:12px; border:none; cursor:pointer; font-size:0.875rem; transition:all 0.15s;"
                onmouseover="this.style.background='#1d4ed8';this.style.transform='translateY(-1px)'"
                onmouseout="this.style.background='#2563eb';this.style.transform='none'">Find Sellers</button>
        <a href="{{ route('admin.users') }}" style="background:#f1f5f9; color:#64748b; padding:12px; border-radius:12px; display:flex; align-items:center; justify-content:center; text-decoration:none;" title="Clear Search">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </a>
    </form>
</div>

<!-- ══ USERS TABLE ══ -->
<div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
    <div style="display:flex; align-items:center; justify-content:between; padding:24px 32px; border-bottom:1px solid #f1f5f9;">
        <h2 style="font-size:1.1rem; font-weight:900; color:#0f172a; margin:0;">Platform Sellers</h2>
        <div style="margin-left:auto;">
            <span style="background:#f8fafc; padding:6px 14px; border-radius:10px; font-size:0.75rem; font-weight:800; color:#64748b; border:1px solid #e2e8f0;">{{ $users->total() }} Users listed</span>
        </div>
    </div>
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:left;">Sellers Profile</th>
                    <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:center;">Listings Count</th>
                    <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:left;">Member Since</th>
                    <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:center;">Management Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr style="border-top:1px solid #f1f5f9; transition:all 0.15s;" onmouseover="this.style.background='#fcfdfe'" onmouseout="this.style.background='white'">
                    <td style="padding:24px 32px;">
                        <div style="display:flex; align-items:center; gap:16px;">
                            <div style="width:48px; height:48px; background:#eff6ff; border-radius:14px; display:flex; align-items:center; justify-content:center; text-blue-600; font-weight:900; font-size:1rem; color:#2563eb; flex-shrink:0;">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div style="min-width:0;">
                                <div style="font-size:0.95rem; font-weight:800; color:#0f172a; margin-bottom:4px;">{{ $user->name }}</div>
                                <div style="font-size:0.8rem; font-weight:600; color:#94a3b8;">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding:24px 32px; text-align:center;">
                        <span style="display:inline-block; padding:6px 14px; background:#f0f9ff; color:#0369a1; border-radius:10px; font-size:0.75rem; font-weight:800;">{{ $user->products_count }} Products</span>
                    </td>
                    <td style="padding:24px 32px; font-size:0.875rem; font-weight:700; color:#64748b;">
                        {{ $user->created_at->format('M d, Y') }}
                    </td>
                    <td style="padding:24px 32px; text-align:center;">
                        <div style="display:flex; justify-content:center; gap:12px;">
                            <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" onsubmit="return confirm('WARNING: Are you sure you want to delete this user? ALL of their listings will also be removed permanentely.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="padding:8px 16px; background:#fef2f2; color:#ef4444; border-radius:10px; font-size:0.75rem; font-weight:800; cursor:pointer;" onmouseover="this.style.background='#ef4444';this.style.color='#fff'" onmouseout="this.style.background='#fef2f2';this.style.color='#ef4444'">Remove Seller</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding:60px; text-align:center; color:#94a3b8; font-weight:700;">No marketplace users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div style="padding:24px 32px; background:#f8fafc; border-top:1px solid #f1f5f9;">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
