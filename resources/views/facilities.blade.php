@extends('layouts.app')

@section('title')
    Summit Signature Batu Pahat
@endsection

@section('content')

<section class="roomabout">
  <div class="container-abt">
      <h2>Our Rooms & Suites</h2>
      <p class="subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>

  </div>
</section>
<div class="facilities-section">
  <div class="facilities-header">OUR FACILITIES</div>

  <div class="facilities-top">
    <div class="facilities-image">
        <img src="images/resources/room2.jpg" alt="Facilities Image" >
    </div>
  </div>

  <div class="divider"></div>

  <div class="facilities-grid">
    <!-- Repeating facility items -->
    <div class="facility">
      <div class="facility-title"><i class="fas fa-video"></i>24 hour CCTV</div>
      <div class="facility-subtext">loreal ipsum</div>
    </div>
    <div class="facility">
      <div class="facility-title"><i class="fas fa-wifi"></i>Wifi Access</div>
      <div class="facility-subtext">loreal ipsum</div>
    </div>
    <div class="facility">
      <div class="facility-title"><i class="fas fa-mobile-alt"></i>Cashless</div>
      <div class="facility-subtext">loreal ipsum</div>
    </div>
    <div class="facility">
      <div class="facility-title"><i class="fas fa-video"></i>24 hour CCTV</div>
      <div class="facility-subtext">loreal ipsum</div>
    </div>
    <div class="facility">
      <div class="facility-title"><i class="fas fa-wifi"></i>Wifi Access</div>
      <div class="facility-subtext">loreal ipsum</div>
    </div>
    <div class="facility">
      <div class="facility-title"><i class="fas fa-mobile-alt"></i>Cashless</div>
      <div class="facility-subtext">loreal ipsum</div>
    </div>
  </div>
</div>

<section class="services-section">
    <div class="services-title">OUR SERVICES</div>

    <div class="services-image-container">
      <img src="images/resources/room1.jpg" alt="Services Image">
    </div>

    <div class="services-divider"></div>

    <div class="services-grid">
      <div class="services-item">
        <div class="services-item-title"><i class="fas fa-concierge-bell"></i> 24/7 Support</div>
        <div class="services-item-subtext">Round-the-clock assistance</div>
      </div>
      <div class="services-item">
        <div class="services-item-title"><i class="fas fa-broom"></i> Cleaning Services</div>
        <div class="services-item-subtext">Daily and weekly cleaning</div>
      </div>
      <div class="services-item">
        <div class="services-item-title"><i class="fas fa-tools"></i> Maintenance</div>
        <div class="services-item-subtext">On-call repair staff</div>
      </div>
      <div class="services-item">
        <div class="services-item-title"><i class="fas fa-car-side"></i> Valet Parking</div>
        <div class="services-item-subtext">Safe and secure car care</div>
      </div>
      <div class="services-item">
        <div class="services-item-title"><i class="fas fa-truck"></i> Delivery</div>
        <div class="services-item-subtext">On-demand package drop-offs</div>
      </div>
      <div class="services-item">
        <div class="services-item-title"><i class="fas fa-hands-helping"></i> Customer Care</div>
        <div class="services-item-subtext">Friendly front-desk service</div>
      </div>
    </div>
  </section>
@endsection