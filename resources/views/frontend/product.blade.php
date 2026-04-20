<x-frontend-layout>
    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200 py-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex text-sm text-gray-500 font-medium">
                <a href="/" class="hover:text-blue-600">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('category.show', $product->category->slug) }}" class="hover:text-blue-600">{{ $product->category->name }}</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Image Gallery -->
                <div class="bg-black rounded-xl overflow-hidden h-96 flex items-center justify-center mb-6">
                    @if($product->images->isNotEmpty())
                        <img src="{{ Storage::url($product->images->first()->image_path) }}" alt="{{ $product->name }}" class="max-h-full object-contain">
                    @else
                        <div class="text-gray-500">No images available for this listing.</div>
                    @endif
                </div>

                <!-- Description -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-2xl font-bold mb-4">Description</h2>
                    <div class="prose max-w-none text-gray-700 whitespace-pre-wrap">{{ $product->description }}</div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Price and Title -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                    <h1 class="text-4xl font-extrabold text-gray-900 mb-2">₹{{ number_format($product->price) }}</h1>
                    <p class="text-lg text-gray-700 mb-4">{{ $product->name }}</p>
                    
                    <div class="flex items-center text-sm text-gray-500 mb-6">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $product->area ? $product->area->name . ', ' : '' }}{{ $product->city->name }}, {{ $product->city->state->name ?? 'State' }}
                        <span class="mx-2">•</span>
                        <span>{{ $product->created_at->diffForHumans() }}</span>
                    </div>

                    <!-- Contact Seller Action -->
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow transition mb-3">
                        Call Seller
                    </button>
                    <button class="w-full bg-white border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-bold py-3 px-4 rounded-lg shadow-sm transition">
                        Chat
                    </button>
                </div>

                <!-- Seller Info -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-bold mb-4 border-b pb-2">Seller Information</h2>
                    <div class="flex items-center">
                        <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-800 font-bold text-xl uppercase">
                            {{ substr($product->user->name, 0, 1) }}
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-900 font-bold">{{ $product->user->name }}</p>
                            <p class="text-sm text-gray-500">Member since {{ $product->user->created_at->format('M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Similar Products -->
        @if($similarProducts->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Similar Adverts</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($similarProducts as $similar)
                <a href="{{ route('product.show', $similar->slug) }}" class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition flex flex-col">
                    <div class="relative h-48 bg-gray-200">
                        @if($similar->images->isNotEmpty())
                            <img src="{{ Storage::url($similar->images->first()->image_path) }}" alt="{{ $similar->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                        @endif
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-xl font-bold text-gray-900 mb-1">₹{{ number_format($similar->price) }}</h3>
                        <p class="text-gray-600 text-sm truncate mb-2">{{ $similar->name }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-frontend-layout>
