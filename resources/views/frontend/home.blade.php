<x-frontend-layout>
    <!-- Hero Search -->
    <div class="bg-gray-100 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                    Buy and Sell <span class="text-blue-600">Anything.</span>
                </h1>
                <p class="mt-3 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                    Find the best local deals on cars, apartments, electronics and more.
                </p>
            </div>
            <!-- Search bar -->
            <div class="mt-10 max-w-xl mx-auto">
                <form action="{{ route('search') }}" method="GET" class="sm:flex">
                    <input type="text" name="q" placeholder="Search for apartments, cars..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-5 py-3 text-base">
                    <button type="submit" class="mt-3 w-full sm:mt-0 sm:ml-3 sm:w-auto inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-blue-600 hover:bg-blue-700">
                        Search
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Categories -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse Categories</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($categories as $category)
                <a href="{{ route('category.show', $category->slug) }}" class="flex flex-col items-center justify-center p-6 bg-white border border-gray-100 shadow-sm rounded-xl hover:shadow-md transition">
                    <div class="h-12 w-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-3">
                        <!-- Icon Placeholder -->
                        <span class="font-bold text-xl">{{ strtoupper(substr($category->name, 0, 1)) }}</span>
                    </div>
                    <span class="text-sm font-semibold text-gray-700">{{ $category->name }}</span>
                </a>
                @endforeach
            </div>
        </div>

        <!-- Recent Listings -->
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Fresh Recommendations</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($recentProducts as $product)
                <a href="{{ route('product.show', $product->slug) }}" class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition flex flex-col">
                    <div class="relative h-48 bg-gray-200">
                        @if($product->images->isNotEmpty())
                            <img src="{{ Storage::url($product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                        @endif
                        <div class="absolute bottom-2 left-2 bg-yellow-400 text-xs font-bold px-2 py-1 rounded">FEATURED</div>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-xl font-bold text-gray-900 mb-1">₹{{ number_format($product->price) }}</h3>
                        <p class="text-gray-600 text-sm truncate mb-2">{{ $product->name }}</p>
                        <div class="mt-auto flex justify-between text-xs text-gray-500 uppercase font-semibold">
                            <span>{{ $product->city->name }}</span>
                            <span>{{ $product->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </a>
                @empty
                    <p class="text-gray-500">No listings found.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-frontend-layout>
