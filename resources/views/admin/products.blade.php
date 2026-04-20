@extends('admin.layout')
@section('page-title', 'Manage Listings')

@section('content')

<!-- ══ FILTER SECTION ══ -->
<div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; padding:28px; margin-bottom:32px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
    <form method="GET" action="{{ route('admin.products') }}" style="display:grid; grid-template-columns:1fr 1fr 1fr auto; gap:20px; align-items:end;">
        <div>
            <label style="display:block; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:10px;">Search Keywords</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search listings..." 
                   style="width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:12px 16px; font-family:'Outfit',sans-serif; background:#f8fafc; font-size:0.9rem; outline:none; transition:all 0.15s;"
                   onfocus="this.style.background='#fff';this.style.borderColor='#2563eb'">
        </div>
        <div>
            <label style="display:block; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:10px;">Filter Status</label>
            <select name="status" style="width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:12px 16px; font-family:'Outfit',sans-serif; background:#f8fafc; font-size:0.9rem; outline:none; cursor:pointer;"
                    onfocus="this.style.background='#fff';this.style.borderColor='#2563eb'">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
            </select>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" style="flex:1; background:#2563eb; color:#fff; font-weight:800; padding:12px; border-radius:12px; border:none; cursor:pointer; font-size:0.875rem; transition:all 0.15s;"
                    onmouseover="this.style.background='#1d4ed8';this.style.transform='translateY(-1px)'"
                    onmouseout="this.style.background='#2563eb';this.style.transform='none'">Apply Filter</button>
            <a href="{{ route('admin.products') }}" style="background:#f1f5f9; color:#64748b; padding:12px; border-radius:12px; display:flex; align-items:center; justify-content:center; text-decoration:none;" title="Clear Filters">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </a>
        </div>
    </form>
</div>

<!-- ══ LISTINGS TABLE ══ -->
<div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
    <div style="display:flex; align-items:center; justify-content:between; padding:24px 32px; border-bottom:1px solid #f1f5f9;">
        <h2 style="font-size:1.1rem; font-weight:900; color:#0f172a; margin:0;">All Marketplace Listings</h2>
        <div style="margin-left:auto; display:flex; align-items:center; gap:8px;">
            <span style="background:#f8fafc; padding:6px 14px; border-radius:10px; font-size:0.75rem; font-weight:800; color:#64748b; border:1px solid #e2e8f0;">{{ $products->total() }} Total items</span>
        </div>
    </div>
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:left;">ID</th>
                    <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:left;">Listing Details</th>
                    <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:left;">Category & City</th>
                    <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:right;">Price</th>
                    <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:center;">Status</th>
                    <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr style="border-top:1px solid #f1f5f9; transition:all 0.15s;" onmouseover="this.style.background='#fcfdfe'" onmouseout="this.style.background='white'">
                    <td style="padding:20px 32px; font-size:0.875rem; font-weight:800; color:#cbd5e1;">#{{ $product->id }}</td>
                    <td style="padding:20px 32px;">
                        <div style="font-size:0.95rem; font-weight:800; color:#0f172a; margin-bottom:5px;">{{ $product->name }}</div>
                        <div style="font-size:0.75rem; font-weight:600; color:#94a3b8;">Listed by: <span style="color:#64748b">{{ $product->user->name ?? 'Unknown' }}</span></div>
                    </td>
                    <td style="padding:20px 32px;">
                        <div style="font-size:0.8rem; font-weight:800; color:#64748b; margin-bottom:4px;">{{ $product->category->name ?? '—' }}</div>
                        <div style="font-size:0.7rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.02em;">{{ $product->city->name ?? '—' }}</div>
                    </td>
                    <td style="padding:20px 32px; text-align:right; font-size:1rem; font-weight:900; color:#0f172a;">₹{{ number_format($product->price) }}</td>
                    <td style="padding:20px 32px; text-align:center;">
                        @if($product->status === 'active')
                            <span style="display:inline-block; padding:6px 16px; border-radius:99px; background:#dcfce7; color:#15803d; font-size:0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:0.04em;">Active</span>
                        @else
                            <span style="display:inline-block; padding:6px 16px; border-radius:99px; background:#fee2e2; color:#b91c1c; font-size:0.7rem; font-weight:800; text-transform:uppercase; letter-spacing:0.04em;">Inactive</span>
                        @endif
                    </td>
                    <td style="padding:20px 32px; text-align:center;">
                        <div style="display:flex; justify-content:center; gap:10px;">
                            <a href="{{ route('admin.products.edit', $product->id) }}" style="padding:8px 16px; background:#eff6ff; color:#2563eb; border-radius:10px; font-size:0.75rem; font-weight:800; text-decoration:none; transition:0.15s;" onmouseover="this.style.background='#2563eb';this.style.color='#fff'" onmouseout="this.style.background='#eff6ff';this.style.color='#2563eb'">Edit</a>
                            
                            <form method="POST" action="{{ route('admin.products.toggle', $product->id) }}">
                                @csrf
                                <button type="submit" style="padding:8px 16px; background:#f8fafc; color:#64748b; border:1px solid #e2e8f0; border-radius:10px; font-size:0.75rem; font-weight:800; cursor:pointer;" onmouseover="this.style.borderColor='#64748b';this.style.color='#0f172a'" onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#64748b'">{{ $product->status === 'active' ? 'Disable' : 'Enable' }}</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding:60px; text-align:center; color:#94a3b8; font-weight:700;">No marketplace items found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div style="padding:24px 32px; background:#f8fafc; border-top:1px solid #f1f5f9;">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
