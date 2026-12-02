@extends('layouts.app')

@php
    $vehicleName = trim($vehicle->year.' '.$vehicle->brand->name.' '.$vehicle->model);
    $listingUrl = route('inventory.show', $vehicle->slug);
    $previewImage = $galleryCover ? url($galleryCover->url('detail')) : asset('assets/img/konastone-logo.png');
    $whatsAppShareUrl = 'https://wa.me/?text='.rawurlencode($vehicleName."\n".$listingUrl);
@endphp

@section('title', $vehicleName.' | Konastone Autos and Imports')
@section('meta_description', 'View vehicle details, specifications, and photos from Konastone Autos and Imports.')
@section('canonical', $listingUrl)
@section('og_title', $vehicleName.' | Konastone Autos and Imports')
@section('og_description', 'View vehicle details, specifications, and photos from Konastone Autos and Imports.')
@section('og_url', $listingUrl)
@section('og_image', $previewImage)

@section('page-sections')
<div class="breadcumb-wrapper single-inventory">
<div class="container">
<div class="breadcumb-content">
<ul class="breadcumb-menu">
<li>
<a href="{{ url('/') }}">Home</a>
</li>
<li>Inventory</li>
<li>Single Inventory</li>
</ul>
</div>
</div>
</div>
<section class="th-inventory-wrapper inventory-details space-extra-bottom">
<div class="th-container">
<div class="single-inventory-wrapper">
@forelse ($galleryImages as $image)
@php($imageUrl = $image->url('detail'))
<div class="single-inventory-item {{ $galleryCover && $image->is($galleryCover) ? 'active' : '' }}" data-bg-src="{{ $imageUrl }}">
<div class="single-inventory-img">
<div class="single-inventory-item-content">
<a href="{{ $imageUrl }}" class="simple-icon-btn popup-image">
<i class="fa-regular fa-image">
</i> View All Image</a>
</div>
</div>
</div>
@empty
<div class="single-inventory-item active" data-bg-src="{{ asset('assets/img/featured/single-inventory-gal-1.jpg') }}">
<div class="single-inventory-img">
</div>
</div>
@endforelse
@if ($hiddenGalleryImages->isNotEmpty())
<div class="d-none" aria-hidden="true">
@foreach ($hiddenGalleryImages as $image)
<a href="{{ $image->url('detail') }}" class="popup-image" tabindex="-1"></a>
@endforeach
</div>
@endif
</div>
</div>
<div class="container">
<div class="row gy-3 gx-40">
<div class="col-xxl-8 col-lg-7">
<div class="th-inventory inventory-single">
<div class="inventory-single-top">
<div class="media-body">
<h2 class="box-title">{{ $vehicle->year }} {{ $vehicle->brand->name }} {{ $vehicle->model }}</h2>
<p class="box-text">
<span>Listed by:</span> Konastone Autos and Imports</p>
</div>
<ul class="car-feature">
<li>
<div class="icon">
<img src="{{ asset('assets/img/icon/car-feature-icon-date-1-1.svg') }}" alt="icon">
</div>
<p>{{ $vehicle->year }}</p>
</li>
<li>
<div class="icon">
<img src="{{ asset('assets/img/icon/car-feature-icon-1-2.svg') }}" alt="icon">
</div>
<p>{{ $vehicle->engine_capacity ? number_format($vehicle->engine_capacity).' cc' : 'Not listed' }}</p>
</li>
<li>
<div class="icon">
<img src="{{ asset('assets/img/icon/car-feature-icon-1-2.svg') }}" alt="icon">
</div>
<p>{{ $vehicle->transmission ? ucfirst($vehicle->transmission) : 'Not listed' }}</p>
</li>
<li>
<div class="icon">
<img src="{{ asset('assets/img/icon/car-feature-icon-1-3.svg') }}" alt="icon">
</div>
<p>{{ $vehicle->fuel_type ? ucfirst($vehicle->fuel_type) : 'Not listed' }}</p>
</li>
</ul>
</div>
@if (filled($vehicle->description))
<div class="single-inventory-content">
<h5 class="title">Description</h5>
<p>{{ $vehicle->description }}</p>
</div>
@endif
</div>
<div class="vehicle-overview-wrap">
<h5 class="title">Vehicle Overview</h5>
<div class="vehicle-overview-body">
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-1.svg') }}" alt="icon">
</div>
<p>Body</p>
</div>
<div class="right">
<p>{{ $vehicle->body_type ? ucfirst($vehicle->body_type) : 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-2.svg') }}" alt="icon">
</div>
<p>Transmission</p>
</div>
<div class="right">
<p>{{ $vehicle->transmission ? ucfirst($vehicle->transmission) : 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-3.svg') }}" alt="icon">
</div>
<p>Condition</p>
</div>
<div class="right">
<p>{{ ucfirst(str_replace('_', ' ', $vehicle->condition)) }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-4.svg') }}" alt="icon">
</div>
<p>Mileage</p>
</div>
<div class="right">
<p>{{ $vehicle->mileage ? number_format($vehicle->mileage).' km' : 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-5.svg') }}" alt="icon">
</div>
<p>Drive Type</p>
</div>
<div class="right">
<p>{{ $vehicle->drivetrain ? strtoupper($vehicle->drivetrain) : 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-6.svg') }}" alt="icon">
</div>
<p>Engine Size</p>
</div>
<div class="right">
<p>{{ $vehicle->engine ?: 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-7.svg') }}" alt="icon">
</div>
<p>Fuel Type</p>
</div>
<div class="right">
<p>{{ $vehicle->fuel_type ? ucfirst($vehicle->fuel_type) : 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-8.svg') }}" alt="icon">
</div>
<p>Door</p>
</div>
<div class="right">
<p>{{ $vehicle->doors ?: 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-8.svg') }}" alt="icon">
</div>
<p>Cylinders</p>
</div>
<div class="right">
<p>{{ $vehicle->cylinders ?: 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-9.svg') }}" alt="icon">
</div>
<p>Engine capacity</p>
</div>
<div class="right">
<p>{{ $vehicle->engine_capacity ? number_format($vehicle->engine_capacity).' cc' : 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-10.svg') }}" alt="icon">
</div>
<p>Year</p>
</div>
<div class="right">
<p>{{ $vehicle->year }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-11.svg') }}" alt="icon">
</div>
<p>Color</p>
</div>
<div class="right">
<p>{{ $vehicle->exterior_color ?: 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-12.svg') }}" alt="icon">
</div>
<p>Stock number</p>
</div>
<div class="right">
<p>{{ $vehicle->stock_number ?: 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-13.svg') }}" alt="icon">
</div>
<p>Location</p>
</div>
<div class="right">
<p>{{ $vehicle->location ?: 'Not listed' }}</p>
</div>
</div>
<div class="overview-item">
<div class="left">
<div class="icon">
<img src="{{ asset('assets/img/icon/inventory-details-1-14.svg') }}" alt="icon">
</div>
<p>Stock id</p>
</div>
<div class="right">
<p>{{ $vehicle->status === \App\Enums\VehicleStatus::Reserved ? 'Reserved' : ($vehicle->status === \App\Enums\VehicleStatus::Sold ? 'Sold' : 'Available') }}</p>
</div>
</div>
</div>
</div>
@if ($vehicle->features->isNotEmpty())
<div class="vehicle-features-wrap">
<h5 class="title">Vehicle Features</h5>
<div class="sing-invent-features-body">
<div class="sing-invent-features-item">
<div class="checklist vehicle-features">
<ul>
@foreach ($vehicle->features as $feature)
<li>{{ $feature->name }}</li>
@endforeach
</ul>
</div>
</div>
</div>
</div>
@endif
@if (filled($vehicle->location))
<div class="sing-invent-map-wrap">
<h5 class="title">Location</h5>
<div class="sing-invent-map">
<p><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $vehicle->location }}</p>
</div>
</div>
@endif
<div class="contact-form style-3 sing-inventory">
<div class="title-area mb-35">
<h4 class="sec-title">Car Loan Calculator</h4>
<p class="box-text">Estimate your monthly auto loan payments with this calculator.</p>
</div>
@include('partials.finance-calculator', ['inputClass' => 'pill', 'buttonClass' => '', 'price' => $vehicle->status !== \App\Enums\VehicleStatus::Sold && $vehicle->currency === 'KES' && (float) $vehicle->price > 0 ? $vehicle->price : null])
@include('partials.finance-quote', ['quoteVehicle' => $vehicle])
</div>
</div>
<div class="col-xxl-4 col-lg-5">
<aside class="sidebar-area">
<div class="widget widget-style-smoke shadow-style">
    <div class="inventory-price-wrap">
        <h5 class="box-title">Our Price</h5>
        <div class="inventory-price-top">
            <h6 class="box-title">
                KSh {{ number_format((float) $vehicle->price, 0) }}
                @if ($vehicle->previous_price > $vehicle->price)
                    <del class="box-title">KSh {{ number_format((float) $vehicle->previous_price, 0) }}</del>
                @endif
            </h6>
        </div>
        @if ($vehicle->previous_price > $vehicle->price)
            <p class="saving">Price reduction: KSh {{ number_format((float) ($vehicle->previous_price - $vehicle->price), 0) }}</p>
        @endif
    </div>
    <div class="inventory-owner-bottom mt-3">
        <a href="{{ config('dealership.contact.whatsapp_url') }}" class="th-btn style3 whatsapp w-100" target="_blank" rel="noopener noreferrer">
            <img src="{{ asset('assets/img/icon/whatsapp.svg') }}" alt="" class="whatsapp-brand-icon" aria-hidden="true"> Chat on WhatsApp
        </a>
        <a href="tel:{{ config('dealership.contact.phone_formatted') }}" class="th-btn style3 w-100">Call dealer</a>
    </div>
    <div class="inventory-info-wrap mt-3 align-items-center">
        <details class="vehicle-share" data-vehicle-share data-title="{{ $vehicleName }}">
            <summary class="inventory-info-item">
                <span>Share</span>
                <span class="icon" aria-hidden="true"><i class="fa-sharp fa-regular fa-share-nodes"></i></span>
            </summary>
            <div class="vehicle-share__options">
                <a href="{{ $whatsAppShareUrl }}" target="_blank" rel="noopener noreferrer">Share on WhatsApp</a>
                <div>
                    <label for="vehicle-share-url">Listing link</label>
                    <input id="vehicle-share-url" type="url" value="{{ $listingUrl }}" readonly>
                </div>
                <button type="button" class="th-btn sm" data-copy-link hidden>Copy link</button>
                <span role="status"></span>
            </div>
        </details>
        <script type="module" src="{{ asset('assets/js/vehicle-share.js') }}"></script>
        <a href="{{ route('inventory.index') }}">Browse all vehicles</a>
    </div>
</div>
</aside>
</div>
</div>
</div>
</section>
@if ($relatedVehicles->isNotEmpty())
<section class="space-bottom" id="related-sec">
<div class="container">
<div class="row justify-content-center">
<div class="col-xxl-7 col-xl-7">
<div class="title-area text-center">
<h2 class="sec-title">Related Inventory</h2>
</div>
</div>
</div>
<div class="slider-area">
<div class="swiper th-slider has-shadow" id="relatedSlider1" data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"4"}}, "autoHeight": "true"}'>
<div class="swiper-wrapper">
@include('partials.related-vehicle-cards', ['relatedVehicles' => $relatedVehicles])
</div>
<button data-slider-prev="#relatedSlider1" class="slider-arrow slider-prev">
<i class="far fa-arrow-left">
</i>
</button> <button data-slider-next="#relatedSlider1" class="slider-arrow slider-next">
<i class="far fa-arrow-right">
</i>
</button>
</div>
</div>
</section>
@endif
@endsection
