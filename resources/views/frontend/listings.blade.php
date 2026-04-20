<x-frontend-layout>
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <h1 class="text-3xl font-bold text-gray-900">{{ $title }}</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="w-full md:w-64 flex-shrink-0">
            <form action="" method="GET" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 sticky top-24">
                <h3 class="font-bold text-lg mb-4">Filters</h3>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="What are you looking for?" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 text-sm">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
                    <div class="flex gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 text-sm">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 text-sm">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                    <select name="city_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 text-sm">
                        <option value="">All Cities</option>
                        @foreach(\App\Models\City::all() as $filterCity)
                            <option value="{{ $filterCity->id }}" {{ request('city_id') == $filterCity->id ? 'selected' : '' }}>
                                {{ $filterCity->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select name="category_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 text-sm">
                        <option value="">All Categories</option>
                        @foreach(\App\Models\Category::all() as $filterCat)
                            <option value="{{ $filterCat->id }}" {{ request('category_id') == $filterCat->id ? 'selected' : '' }}>
                                {{ $filterCat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2.5 rounded-md hover:bg-blue-700 transition text-sm shadow-sm">
                    Apply Filters
                </button>
                <a href="{{ url()->current() }}" class="block text-center mt-3 text-sm text-gray-500 hover:text-gray-700 hover:underline">Clear</a>
            </form>
        </div>

        <!-- Listings -->
        <div class="flex-grow">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                <a href="{{ route('product.show', $product->slug) }}" class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition flex flex-col">
                    <div class="relative h-48 bg-gray-200">
                        @if($product->images->isNotEmpty())
                            <img src="{{ Storage::url($product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                        @endif
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-xl font-bold text-gray-900 mb-1">₹{{ number_format($product->price) }}</h3>
                        <p class="text-gray-600 text-sm mb-2 line-clamp-2">{{ $product->name }}</p>
                        <div class="mt-auto flex justify-between text-xs text-gray-500 uppercase font-semibold">
                            <span>{{ $product->city->name }}</span>
                            <span>{{ $product->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </a>
                @empty
                <div class="col-span-full py-12 text-center text-gray-500">
                    <p class="text-lg">No listings found matching your criteria.</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-frontend-layout>
