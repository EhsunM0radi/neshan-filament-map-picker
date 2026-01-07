<?php

namespace YourVendor\FilamentNeshanMap;

use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentNeshanMapServiceProvider extends PackageServiceProvider
{
	public function configurePackage(Package $package): void
	{
		$package
			->name('filament-neshan-map')
			->hasViews()
			->hasConfigFile()
			->hasAssets()
	}

	public function packageBooted(): void
	{
		FilamentAsset::register([
			Css::make('filament-neshan-map-styles', __DIR__ . '/../resources/css/map.css'),
			Js::make('filament-neshan-map-scripts', __DIR__ . '/../resources/js/map.js'),
		], package: 'your-vendor/filament-neshan-map');

		Livewire::component('neshan-map-widget', MapWidget::class);
	}

	public function packageRegistered(): void
	{
		$this->publishes([
			__DIR__ . '/../public/vendor/filament-neshan-map' => public_path('vendor/filament-neshan-map'),
		], 'filament-neshan-map-assets');
	}
}

