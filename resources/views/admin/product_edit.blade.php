@extends('admin.layout')
@section('page-title', 'Edit Marketplace Listing')

@section('content')

<div style="max-width:800px; margin:0 auto;">
    
    <a href="{{ route('admin.products') }}" style="display:inline-flex; align-items:center; gap:8px; text-decoration:none; color:#94a3b8; font-size:0.875rem; font-weight:800; margin-bottom:24px; transition:color 0.15s;" onmouseover="this.style.color='#2563eb'" onmouseout="this.style.color='#94a3b8'">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Listings
    </a>

    <!-- ══ EDIT FORM CARD ══ -->
    <div style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.05); margin-bottom:40px;">
        <div style="padding:28px 36px; border-bottom:1px solid #f1f5f9; background:#fcfdfe;">
            <h2 style="font-size:1.25rem; font-weight:900; color:#0f172a; margin:0; letter-spacing:-0.01em;">Modify Listing #{{ $product->id }}</h2>
            <p style="margin-top:6px; font-size:0.8rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.04em;">Update product information and marketplace status</p>
        </div>

        <form method="POST" action="{{ route('admin.products.update', $product->id) }}" style="padding:36px;">
            @csrf
            @method('PUT')

            <div style="display:grid; grid-template-columns:1fr; gap:32px;">
                
                <!-- PRODUCT NAME -->
                <div>
                    <label style="display:block; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:12px;">Product Title</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                           style="width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:14px 18px; font-family:'Outfit',sans-serif; background:#f8fafc; font-size:1rem; font-weight:700; color:#0f172a; outline:none; transition:all 0.15s;"
                           onfocus="this.style.background='#fff';this.style.borderColor='#2563eb'">
                    @error('name') <p style="color:#ef4444; font-size:0.75rem; font-weight:700; margin-top:8px;">{{ $message }}</p> @enderror
                </div>

                <!-- DESCRIPTION -->
                <div>
                    <label style="display:block; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:12px;">Market Description</label>
                    <textarea name="description" rows="5" required
                              style="width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:14px 18px; font-family:'Outfit',sans-serif; background:#f8fafc; font-size:0.95rem; line-height:1.6; color:#475569; outline:none; transition:all 0.15s;"
                              onfocus="this.style.background='#fff';this.style.borderColor='#2563eb'">{{ old('description', $product->description) }}</textarea>
                    @error('description') <p style="color:#ef4444; font-size:0.75rem; font-weight:700; margin-top:8px;">{{ $message }}</p> @enderror
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px;">
                    <!-- PRICE -->
                    <div>
                        <label style="display:block; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:12px;">Asking Price (INR)</label>
                        <div style="position:relative;">
                            <span style="position:absolute; left:18px; top:50%; transform:translateY(-50%); font-weight:900; color:#cbd5e1;">₹</span>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0"
                                   style="width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:14px 18px 14px 36px; font-family:'Outfit',sans-serif; background:#f8fafc; font-size:1.1rem; font-weight:900; color:#0f172a; outline:none; transition:all 0.15s;"
                                   onfocus="this.style.background='#fff';this.style.borderColor='#2563eb'">
                        </div>
                        @error('price') <p style="color:#ef4444; font-size:0.75rem; font-weight:700; margin-top:8px;">{{ $message }}</p> @enderror
                    </div>

                    <!-- STATUS -->
                    <div>
                        <label style="display:block; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:12px;">Listing Status</label>
                        <select name="status" required style="width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:14px 18px; font-family:'Outfit',sans-serif; background:#f8fafc; font-size:0.95rem; font-weight:800; color:#0f172a; outline:none; cursor:pointer;"
                                onfocus="this.style.background='#fff';this.style.borderColor='#2563eb'">
                            <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>🟢 Public Listing</option>
                            <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>🔴 Hidden / Inactive</option>
                        </select>
                        @error('status') <p style="color:#ef4444; font-size:0.75rem; font-weight:700; margin-top:8px;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px;">
                    <!-- CATEGORY -->
                    <div>
                        <label style="display:block; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:12px;">Category</label>
                        <select name="category_id" required style="width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:14px 18px; font-family:'Outfit',sans-serif; background:#f8fafc; font-size:0.95rem; font-weight:800; color:#0f172a; outline:none; cursor:pointer;"
                                onfocus="this.style.background='#fff';this.style.borderColor='#2563eb'">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p style="color:#ef4444; font-size:0.75rem; font-weight:700; margin-top:8px;">{{ $message }}</p> @enderror
                    </div>

                    <!-- CITY -->
                    <div>
                        <label style="display:block; font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:12px;">Location City</label>
                        <select name="city_id" required style="width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:14px 18px; font-family:'Outfit',sans-serif; background:#f8fafc; font-size:0.95rem; font-weight:800; color:#0f172a; outline:none; cursor:pointer;"
                                onfocus="this.style.background='#fff';this.style.borderColor='#2563eb'">
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}" {{ old('city_id', $product->city_id) == $city->id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('city_id') <p style="color:#ef4444; font-size:0.75rem; font-weight:700; margin-top:8px;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- SUBMIT ACTIONS -->
                <div style="margin-top:16px; display:flex; align-items:center; justify-content:space-between; padding-top:32px; border-top:1px solid #f1f5f9;">
                    <button type="submit" style="background:#2563eb; color:#fff; font-weight:900; padding:14px 36px; border-radius:12px; border:none; cursor:pointer; font-size:0.95rem; transition:all 0.2s; box-shadow:0 4px 12px rgba(37,99,235,0.25);"
                            onmouseover="this.style.background='#1d4ed8';this.style.transform='translateY(-1.5px)'"
                            onmouseout="this.style.background='#2563eb';this.style.transform='none'">Update Listing Info</button>
                    
                    <div style="display:flex; align-items:center; gap:20px;">
                        <a href="{{ route('admin.products') }}" style="text-decoration:none; color:#94a3b8; font-size:0.875rem; font-weight:800;">Cancel</a>
                        
                        <form method="POST" action="{{ route('admin.products.delete', $product->id) }}" onsubmit="return confirm('WARNING: Are you sure you want to delete this listing permanently?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#fef2f2; color:#ef4444; font-weight:800; padding:10px 20px; border-radius:10px; border:1px solid #fee2e2; cursor:pointer; font-size:0.8rem;" onmouseover="this.style.background='#ef4444';this.style.color='#fff'" onmouseout="this.style.background='#fef2f2';this.style.color='#ef4444'">Delete Listing</button>
                        </form>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection
