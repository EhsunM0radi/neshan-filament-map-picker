@push('styles')
	<link rel="stylesheet" href="https://static.neshan.org/sdk/leaflet/v1.9.4/neshan-sdk/v1.0.8/index.css" />
@endpush

@push('scripts')
	<script src="https://static.neshan.org/sdk/leaflet/v1.9.4/neshan-sdk/v1.0.8/index.js"></script>
@endpush

<x-filament-widgets::widget>
	<x-slot name="heading">
		نقشه نشن
	</x-slot>

	<div class="filament-neshan-map-container">
		<div class="map-controls">
			<div class="search-container">
				<div class="relative">
					<input
						type="text"
						id="address-search"
						class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
						placeholder="جستجوی آدرس..."
						wire:model.live.debounce.500ms="address"
					/>
					<div id="search-results" class="search-results {{ count($searchResults) > 0 ? '' : 'hidden' }}">
						@if(count($searchResults) > 0)
							@foreach(array_slice($searchResults, 0, 5) as $result)
							<div class="search-result-item" 
								 onclick="selectSearchResult({{ $result['location']['y'] }}, {{ $result['location']['x'] }}, '{{ addslashes($result['title'] ?? '') }}')">
								<div class="p-3 hover:bg-gray-100 cursor-pointer rounded-lg">
									<p class="text-sm font-medium text-gray-900">{{ $result['title'] ?? 'بدون عنوان' }}</p>
									<p class="text-xs text-gray-500">{{ $result['address'] ?? '' }}</p>
								</div>
							</div>
							@endforeach
						@endif
					</div>
				</div>
			</div>

			@if($address)
			<div class="address-info">
				<div class="flex items-center gap-2 p-3 bg-white rounded-lg shadow-sm">
					<svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
					</svg>
					<span class="text-sm text-gray-700">{{ $address }}</span>
				</div>
			</div>
			@endif

			@if(count($nearestTransit) > 0)
			<div class="transit-info">
				<h3 class="text-sm font-semibold text-gray-700 mb-2">نزدیک‌ترین ایستگاه‌ها</h3>
				<div class="space-y-2">
					@foreach($nearestTransit as $transit)
					<div class="flex items-center justify-between p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow cursor-pointer" 
						 onclick="focusOnTransit({{ $transit['lat'] }}, {{ $transit['lng'] }})">
						<div class="flex items-center gap-3">
							@if($transit['type'] === 'metro')
							<div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
								<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
								</svg>
							</div>
							@else
							<div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
								<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
								</svg>
							</div>
							@endif
							<div>
								<p class="text-sm font-medium text-gray-900">{{ $transit['name'] }}</p>
								<p class="text-xs text-gray-500">{{ $transit['type'] === 'metro' ? 'مترو' : 'ایستگاه اتوبوس' }}</p>
							</div>
						</div>
						<div class="text-right">
							<p class="text-sm font-semibold text-primary-600">{{ $transit['distance_text'] }}</p>
						</div>
					</div>
					@endforeach
				</div>
			</div>
			@endif
		</div>

		<div id="neshan-map" class="neshan-map"></div>
	</div>

	@push('scripts')
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			if (typeof window.initNeshanMap === 'function') {
				window.initNeshanMap({
					latitude: @js($latitude),
					longitude: @js($longitude),
					zoom: @js($zoom),
					apiKey: @js(config('filament-neshan-map.api_key')),
					markerIconUrl: @js(asset('vendor/filament-neshan-map/marker.svg'))
				});
			}
		});

		Livewire.on('map-updated', (data) => {
			if (window.updateMapCenter) {
				window.updateMapCenter(data.latitude, data.longitude, data.zoom);
			}
		});

		Livewire.on('transit-updated', (transitData) => {
			if (window.updateTransitMarkers) {
				window.updateTransitMarkers(transitData);
			}
		});

		function focusOnTransit(lat, lng) {
			if (window.updateMapCenter) {
				window.updateMapCenter(lat, lng, 16);
			}
		}

		function selectSearchResult(lat, lng, address) {
			document.getElementById('address-search').value = address;
			document.getElementById('search-results').classList.add('hidden');
			
			Livewire.dispatch('search-selected', {
				lat: lat,
				lng: lng,
				address: address
			});
		}

		// نمایش/مخفی کردن نتایج جستجو بر اساس تغییرات Livewire
		Livewire.on('search-results-updated', () => {
			const searchResults = document.getElementById('search-results');
			const hasResults = searchResults.querySelectorAll('.search-result-item').length > 0;
			if (hasResults) {
				searchResults.classList.remove('hidden');
			} else {
				searchResults.classList.add('hidden');
			}
		});
	</script>
	@endpush
</x-filament-widgets::widget>

