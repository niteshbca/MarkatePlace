@extends('admin.layout')
@section('page-title', 'Marketplace Categories')

@section('content')

<div style="display:grid; grid-template-columns:1fr; gap:32px;">
    
    <!-- ══ CATEGORIES LIST ══ -->
    <div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
        <div style="display:flex; align-items:center; justify-content:between; padding:24px 32px; border-bottom:1px solid #f1f5f9;">
            <h2 style="font-size:1.1rem; font-weight:900; color:#0f172a; margin:0;">Defined Listing Categories</h2>
            <div style="margin-left:auto;">
                <span style="background:#f8fafc; padding:6px 14px; border-radius:10px; font-size:0.75rem; font-weight:800; color:#64748b; border:1px solid #e2e8f0;">{{ $categories->count() }} Total categories</span>
            </div>
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:left;">Category ID</th>
                        <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:left;">Category Profile</th>
                        <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:left;">Direct URL Slug</th>
                        <th style="padding:16px 32px; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; text-align:center;">Listings Count</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr style="border-top:1px solid #f1f5f9; transition:all 0.15s;" onmouseover="this.style.background='#fcfdfe'" onmouseout="this.style.background='white'">
                        <td style="padding:24px 32px; font-size:0.875rem; font-weight:800; color:#cbd5e1;">#{{ $cat->id }}</td>
                        <td style="padding:24px 32px;">
                            <div style="display:flex; align-items:center; gap:16px;">
                                <div style="width:40px; height:40px; background:#f0fdf4; border-radius:12px; display:flex; align-items:center; justify-content:center; text-blue-600; font-weight:900; font-size:1rem; color:#16a34a; flex-shrink:0;">
                                    {{ substr($cat->name, 0, 1) }}
                                </div>
                                <div style="font-size:0.95rem; font-weight:800; color:#0f172a;">{{ $cat->name }}</div>
                            </div>
                        </td>
                        <td style="padding:24px 32px;">
                            <span style="display:inline-block; font-family:monospace; background:#f1f5f9; padding:4px 10px; border-radius:6px; font-size:0.75rem; color:#64748b; font-weight:700;">{{ $cat->slug }}</span>
                        </td>
                        <td style="padding:24px 32px; text-align:center;">
                            <span style="display:inline-block; padding:6px 14px; background:#f0f9ff; color:#0369a1; border-radius:10px; font-size:0.75rem; font-weight:800;">{{ $cat->products_count }} active items</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding:60px; text-align:center; color:#94a3b8; font-weight:700;">No categories found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
