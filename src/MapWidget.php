<?php

namespace YourVendor\FilamentNeshanMap;

use Filament\Widgets\Widget;
use Livewire\Attributes\On;

class MapWidget extends Widget
{
	protected static string $view = 'filament-neshan-map::map-widget';

	public ?float $latitude = 35.699756;
	public ?float $longitude = 51.338076;
	public ?int $zoom = 14;
	public ?string $address = null;
	public ?array $searchResults = [];
	public ?array $nearestTransit = [];
	public ?float $distance = null;

	public function mount(): void
	{
		//
	}

	#[On('map-clicked')]
	public function onMapClicked($lat, $lng): void
	{
		$this->latitude = (float) $lat;
		$this->longitude = (float) $lng;
		$this->reverseGeocode($this->latitude, $this->longitude);
	}

	#[On('search-selected')]
	public function onSearchSelected($lat, $lng, $address): void
	{
		$this->latitude = (float) $lat;
		$this->longitude = (float) $lng;
		$this->address = $address;
		$this->zoom = 16;
		$this->findNearestTransit($this->latitude, $this->longitude);
		$this->dispatch('map-updated', [
			'latitude' => $this->latitude,
			'longitude' => $this->longitude,
			'zoom' => $this->zoom
		]);
	}

	public function updatedAddress($value): void
	{
		if (strlen($value) >= 3) {
			$this->geocode($value);
			$this->dispatch('search-results-updated', $this->searchResults);
		} else {
			$this->searchResults = [];
			$this->dispatch('search-results-updated', []);
		}
	}

	public function geocode(string $address): void
	{
		if (strlen($address) < 3) {
			return;
		}

		$apiKey = config('filament-neshan-map.api_key');
		
		if (empty($apiKey)) {
			return;
		}
		
		$url = "https://api.neshan.org/v1/search?term=" . urlencode($address) . "&lat={$this->latitude}&lng={$this->longitude}";
		
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Api-Key: ' . $apiKey
		]);
		
		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		
		if ($httpCode === 200) {
			$data = json_decode($response, true);
			
			if (isset($data['items']) && count($data['items']) > 0) {
				$this->searchResults = $data['items'];
			} else {
				$this->searchResults = [];
			}
		}
	}

	public function reverseGeocode(float $lat, float $lng): void
	{
		$apiKey = config('filament-neshan-map.api_key');
		
		if (empty($apiKey)) {
			return;
		}
		
		$url = "https://api.neshan.org/v5/reverse?lat={$lat}&lng={$lng}";
		
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Api-Key: ' . $apiKey
		]);
		
		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		
		if ($httpCode === 200) {
			$data = json_decode($response, true);
			
			if (isset($data['formatted_address'])) {
				$this->address = $data['formatted_address'];
			}
		}
		
		$this->findNearestTransit($lat, $lng);
		
		$this->dispatch('map-updated', [
			'latitude' => $this->latitude,
			'longitude' => $this->longitude,
			'zoom' => $this->zoom
		]);
	}

	public function findNearestTransit(float $lat, float $lng): void
	{
		$apiKey = config('filament-neshan-map.api_key');
		
		if (empty($apiKey)) {
			$this->nearestTransit = [];
			return;
		}
		
		$transit = [];
		
		// جستجوی نزدیک‌ترین مترو
		$url = "https://api.neshan.org/v1/search?term=مترو&lat={$lat}&lng={$lng}";
		
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Api-Key: ' . $apiKey
		]);
		
		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		
		if ($httpCode === 200) {
			$metroData = json_decode($response, true);
			
			if (isset($metroData['items']) && count($metroData['items']) > 0) {
				$nearestMetro = $metroData['items'][0];
				$distance = $this->calculateDistance($lat, $lng, $nearestMetro['location']['y'], $nearestMetro['location']['x']);
				$transit[] = [
					'type' => 'metro',
					'name' => $nearestMetro['title'] ?? 'مترو',
					'lat' => $nearestMetro['location']['y'],
					'lng' => $nearestMetro['location']['x'],
					'distance' => round($distance, 2),
					'distance_text' => $this->formatDistance($distance)
				];
			}
		}
		
		// جستجوی ایستگاه اتوبوس
		$urlBus = "https://api.neshan.org/v1/search?term=ایستگاه اتوبوس&lat={$lat}&lng={$lng}";
		
		$chBus = curl_init();
		curl_setopt($chBus, CURLOPT_URL, $urlBus);
		curl_setopt($chBus, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($chBus, CURLOPT_HTTPHEADER, [
			'Api-Key: ' . $apiKey
		]);
		
		$responseBus = curl_exec($chBus);
		$httpCodeBus = curl_getinfo($chBus, CURLINFO_HTTP_CODE);
		curl_close($chBus);
		
		if ($httpCodeBus === 200) {
			$busData = json_decode($responseBus, true);
			
			if (isset($busData['items']) && count($busData['items']) > 0) {
				$nearestBus = $busData['items'][0];
				$distance = $this->calculateDistance($lat, $lng, $nearestBus['location']['y'], $nearestBus['location']['x']);
				$transit[] = [
					'type' => 'bus',
					'name' => $nearestBus['title'] ?? 'ایستگاه اتوبوس',
					'lat' => $nearestBus['location']['y'],
					'lng' => $nearestBus['location']['x'],
					'distance' => round($distance, 2),
					'distance_text' => $this->formatDistance($distance)
				];
			}
		}
		
		$this->nearestTransit = $transit;
		
		$this->dispatch('transit-updated', $transit);
	}

	private function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
	{
		$earthRadius = 6371000; // متر
		
		$dLat = deg2rad($lat2 - $lat1);
		$dLng = deg2rad($lng2 - $lng1);
		
		$a = sin($dLat / 2) * sin($dLat / 2) +
			cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
			sin($dLng / 2) * sin($dLng / 2);
		
		$c = 2 * atan2(sqrt($a), sqrt(1 - $a));
		
		return $earthRadius * $c;
	}

	private function formatDistance(float $distance): string
	{
		if ($distance < 1000) {
			return round($distance) . ' متر';
		}
		
		return round($distance / 1000, 2) . ' کیلومتر';
	}
}

