let neshanMap = null;
let currentMarker = null;
let transitMarkers = [];

window.initNeshanMap = function(config) {
	if (!window.L || !window.L.Map) {
		console.error('Neshan Map SDK not loaded');
		return;
	}

	neshanMap = new L.Map('neshan-map', {
		key: config.apiKey,
		maptype: 'neshan',
		poi: true,
		traffic: false,
		center: [config.latitude, config.longitude],
		zoom: config.zoom,
	});

	const redIcon = new L.Icon({
		iconUrl: config.markerIconUrl || '/vendor/filament-neshan-map/marker.svg',
		iconSize: [40, 40],
		iconAnchor: [20, 40],
		popupAnchor: [0, -40],
	});

	const metroIcon = new L.Icon({
		iconUrl: 'data:image/svg+xml;base64,' + btoa(`
			<svg width="32" height="32" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
				<circle cx="16" cy="16" r="14" fill="#3B82F6" stroke="white" stroke-width="2"/>
				<path d="M8 16 L16 8 L24 16 L16 24 Z" fill="white"/>
			</svg>
		`),
		iconSize: [32, 32],
		iconAnchor: [16, 16],
	});

	const busIcon = new L.Icon({
		iconUrl: 'data:image/svg+xml;base64,' + btoa(`
			<svg width="32" height="32" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
				<circle cx="16" cy="16" r="14" fill="#10B981" stroke="white" stroke-width="2"/>
				<rect x="8" y="12" width="16" height="8" fill="white" rx="1"/>
			</svg>
		`),
		iconSize: [32, 32],
		iconAnchor: [16, 16],
	});

	currentMarker = L.marker([config.latitude, config.longitude], {
		icon: redIcon,
		draggable: true,
	}).addTo(neshanMap);

	currentMarker.on('dragend', function(e) {
		const position = e.target.getLatLng();
		Livewire.dispatch('map-clicked', {
			lat: position.lat,
			lng: position.lng
		});
	});

	neshanMap.on('click', function(e) {
		const lat = e.latlng.lat;
		const lng = e.latlng.lng;

		currentMarker.setLatLng([lat, lng]);

		Livewire.dispatch('map-clicked', {
			lat: lat,
			lng: lng
		});
	});

	const searchInput = document.getElementById('address-search');
	const searchResults = document.getElementById('search-results');
	let searchTimeout = null;

	// جستجو از طریق Livewire انجام می‌شود
	// این بخش فقط برای نمایش نتایج استفاده می‌شود

	// گوش دادن به تغییرات Livewire برای نمایش نتایج جستجو
	Livewire.on('search-results-updated', (results) => {
		if (results && results.length > 0) {
			displaySearchResults(results);
		} else {
			searchResults.classList.add('hidden');
		}
	});

	function displaySearchResults(items) {
		searchResults.innerHTML = '';
		searchResults.classList.remove('hidden');

		items.slice(0, 5).forEach(item => {
			const resultItem = document.createElement('div');
			resultItem.className = 'search-result-item';
			resultItem.innerHTML = `
				<div class="p-3 hover:bg-gray-100 cursor-pointer rounded-lg">
					<p class="text-sm font-medium text-gray-900">${item.title || 'بدون عنوان'}</p>
					<p class="text-xs text-gray-500">${item.address || ''}</p>
				</div>
			`;

			resultItem.addEventListener('click', function() {
				const lat = item.location.y;
				const lng = item.location.x;
				const address = item.title || item.address || '';

				neshanMap.setView([lat, lng], 16);
				currentMarker.setLatLng([lat, lng]);

				Livewire.dispatch('search-selected', {
					lat: lat,
					lng: lng,
					address: address
				});

				searchResults.classList.add('hidden');
				searchInput.value = address;
			});

			searchResults.appendChild(resultItem);
		});
	}

	document.addEventListener('click', function(e) {
		if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
			searchResults.classList.add('hidden');
		}
	});
}

window.updateMapCenter = function(lat, lng, zoom) {
	if (neshanMap) {
		neshanMap.setView([lat, lng], zoom || neshanMap.getZoom());
		if (currentMarker) {
			currentMarker.setLatLng([lat, lng]);
		}
	}
};

window.updateTransitMarkers = function(transitData) {
	transitMarkers.forEach(marker => {
		neshanMap.removeLayer(marker);
	});
	transitMarkers = [];

	if (!transitData || transitData.length === 0) return;

	transitData.forEach(transit => {
		const icon = transit.type === 'metro' ? metroIcon : busIcon;
		const marker = L.marker([transit.lat, transit.lng], {
			icon: icon
		}).addTo(neshanMap);

		marker.bindPopup(`
			<div class="p-2">
				<p class="font-semibold text-sm">${transit.name}</p>
				<p class="text-xs text-gray-600">${transit.type === 'metro' ? 'مترو' : 'ایستگاه اتوبوس'}</p>
				<p class="text-xs text-primary-600 mt-1">فاصله: ${transit.distance_text}</p>
			</div>
		`);

		transitMarkers.push(marker);
	});
};

