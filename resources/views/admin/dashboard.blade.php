@extends('admin.layout')
@section('page-title', 'Overview')

@section('content')

<!-- ══ STATS ROW ══ -->
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:32px;">
    
    <!-- TOTAL LISTINGS -->
    <div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
            <div style="width:46px;height:46px;background:#eff6ff;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                <svg width="22" height="22" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <span style="font-size:10px;font-weight:800;letter-spacing:0.1em;text-transform:uppercase;color:#94a3b8;">Total</span>
        </div>
        <div style="font-size:2.5rem;font-weight:900;color:#0f172a;line-height:1;margin-bottom:8px;letter-spacing:-0.04em;">{{ number_format($stats['total_products']) }}</div>
        <div style="font-size:0.75rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">Global Listings</div>
    </div>

    <!-- ACTIVE ITEMS -->
    <div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
            <div style="width:46px;height:46px;background:#f0fdf4;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                <svg width="22" height="22" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span style="font-size:10px;font-weight:800;letter-spacing:0.1em;text-transform:uppercase;color:#94a3b8;">Live</span>
        </div>
        <div style="font-size:2.5rem;font-weight:900;color:#16a34a;line-height:1;margin-bottom:8px;letter-spacing:-0.04em;">{{ number_format($stats['active_products']) }}</div>
        <div style="font-size:0.75rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">Active Items</div>
    </div>

    <!-- USERS -->
    <div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
            <div style="width:46px;height:46px;background:#fffbeb;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                <svg width="22" height="22" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <span style="font-size:10px;font-weight:800;letter-spacing:0.1em;text-transform:uppercase;color:#94a3b8;">Sellers</span>
        </div>
        <div style="font-size:2.5rem;font-weight:900;color:#d97706;line-height:1;margin-bottom:8px;letter-spacing:-0.04em;">{{ number_format($stats['total_users']) }}</div>
        <div style="font-size:0.75rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">Registered Users</div>
    </div>

    <!-- CATEGORIES -->
    <div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
            <div style="width:46px;height:46px;background:#fdf4ff;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                <svg width="22" height="22" fill="none" stroke="#9333ea" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
            <span style="font-size:10px;font-weight:800;letter-spacing:0.1em;text-transform:uppercase;color:#94a3b8;">Types</span>
        </div>
        <div style="font-size:2.5rem;font-weight:900;color:#9333ea;line-height:1;margin-bottom:8px;letter-spacing:-0.04em;">{{ number_format($stats['total_categories']) }}</div>
        <div style="font-size:0.75rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.06em;">Item Categories</div>
    </div>
</div>

<!-- ══ BOTTOM GRID ══ -->
<div style="display:grid; grid-template-columns:1fr 320px; gap:24px; align-items:start;">

    <!-- RECENT ACTIVITY TABLE -->
    <div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
        <div style="display:flex; align-items:center; justify-content:space-between; padding:20px 28px; border-bottom:1px solid #f1f5f9;">
            <span style="font-size:0.95rem; font-weight:800; color:#0f172a; letter-spacing:-0.01em;">Recent Marketplace Activity</span>
            <a href="{{ route('admin.products') }}" style="font-size:0.78rem; font-weight:700; color:#2563eb; text-decoration:none;">Manage All →</a>
        </div>
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:14px 28px; font-size:10px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; text-align:left;">Listing Name</th>
                    <th style="padding:14px 28px; font-size:10px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; text-align:left;">Price</th>
                    <th style="padding:14px 28px; font-size:10px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; text-align:left;">Status</th>
                    <th style="padding:14px 28px; font-size:10px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; text-align:center;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentProducts as $product)
                <tr style="border-top:1px solid #f1f5f9;">
                    <td style="padding:18px 28px;">
                        <div style="font-size:0.9rem; font-weight:700; color:#0f172a; margin-bottom:5px;">{{ Str::limit($product->name, 40) }}</div>
                        <div style="font-size:0.7rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em;">{{ $product->category->name ?? '—' }} &bull; {{ $product->city->name ?? '—' }}</div>
                    </td>
                    <td style="padding:18px 28px; font-size:0.95rem; font-weight:800; color:#0f172a;">₹{{ number_format($product->price) }}</td>
                    <td style="padding:18px 28px;">
                        @if($product->status === 'active')
                            <span style="display:inline-block;padding:5px 12px;border-radius:99px;font-size:0.68rem;font-weight:800;letter-spacing:0.06em;text-transform:uppercase;background:#dcfce7;color:#15803d;">Active</span>
                        @else
                            <span style="display:inline-block;padding:5px 12px;border-radius:99px;font-size:0.68rem;font-weight:800;letter-spacing:0.06em;text-transform:uppercase;background:#fee2e2;color:#b91c1c;">Inactive</span>
                        @endif
                    </td>
                    <td style="padding:18px 28px; text-align:center;">
                        <a href="{{ route('admin.products.edit', $product->id) }}" style="display:inline-block;padding:7px 16px;border-radius:8px;font-size:0.75rem;font-weight:700;background:#eff6ff;color:#2563eb;text-decoration:none;transition:all 0.15s;"
                           onmouseover="this.style.background='#2563eb';this.style.color='#fff'"
                           onmouseout="this.style.background='#eff6ff';this.style.color='#2563eb'">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- SELLERS PANEL -->
    <div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
        <div style="display:flex; align-items:center; justify-content:space-between; padding:20px 24px; border-bottom:1px solid #f1f5f9;">
            <span style="font-size:0.95rem; font-weight:800; color:#0f172a;">Latest Sellers</span>
            <a href="{{ route('admin.users') }}" style="font-size:0.78rem; font-weight:700; color:#2563eb; text-decoration:none;">See All →</a>
        </div>
        @foreach($recentUsers as $user)
        <div style="display:flex; align-items:center; gap:14px; padding:18px 24px; border-bottom:1px solid #f8fafc;">
            <div style="width:40px;height:40px;background:#eff6ff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:0.85rem;font-weight:800;color:#2563eb;flex-shrink:0;">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div style="min-width:0; flex:1;">
                <div style="font-size:0.875rem; font-weight:700; color:#0f172a; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $user->name }}</div>
                <div style="font-size:0.7rem; color:#94a3b8; font-weight:500; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $user->email }}</div>
            </div>
            <div style="font-size:0.65rem; font-weight:800; color:#cbd5e1; text-transform:uppercase; letter-spacing:0.04em; flex-shrink:0;">
                {{ $user->created_at->diffForHumans(null, true) }}
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
