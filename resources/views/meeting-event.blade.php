@extends('layouts.app')

@section('title')
    Summit Signature Batu Pahat
@endsection

@section('content')

<section class="promoabout">
  <div class="container-abt">
      <h2>Meeting & Event</h2>
      <p class="subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

  </div>
</section>

<section class="seating-plan">
  <button class="seating-title">Seating plan</button>
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th rowspan="2">Meeting Room<br><small>length × width × height (m)</small></th>
          <th colspan="4">Seat Capacity</th>
        </tr>
        <tr>
          <th>U-Shape</th>
          <th>Classroom</th>
          <th>Dining</th>
          <th>Theatre</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Laksamana<br><small>4.8 × 36 × 10</small></td>
          <td>N/A</td>
          <td>300</td>
          <td>300</td>
          <td>450</td>
        </tr>
        <tr>
          <td>Laksamana 1<br><small>4.8 × 36 × 10</small></td>
          <td>40</td>
          <td>100</td>
          <td>150</td>
          <td>150</td>
        </tr>
        <tr>
          <td>Laksamana 2<br><small>4.8 × 36 × 10</small></td>
          <td>30</td>
          <td>80</td>
          <td>60</td>
          <td>60</td>
        </tr>
        <tr>
          <td>Laksamana 3<br><small>4.8 × 36 × 10</small></td>
          <td>30</td>
          <td>80</td>
          <td>60</td>
          <td>60</td>
        </tr>
        <tr>
          <td>Pahlawan<br><small>4.8 × 36 × 10</small></td>
          <td>20</td>
          <td>20</td>
          <td>20</td>
          <td>20</td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

<section class="meeting-package-section py-5">
  <div class="container-package">
     <h2>Meeting & Event Package</h2>
    <div class="swiper mySwiper meeting-package-swiper">
      <div class="swiper-wrapper">
        
        <div class="swiper-slide d-flex align-items-center">
          <div class="image-left">
            <img src="images/resources/room1.jpg" class="img-fluid rounded" alt="Meeting Package 1">
          </div>
          <div class="text-right ps-4">
            <h5 class="slide-title mb-1">Deluxe Meeting Package</h5>
            <p class="slide-summary small text-muted">Spacious room with king bed, city view, and elegant décor.</p>
          </div>
        </div>

        <div class="swiper-slide d-flex align-items-center">
          <div class="image-left">
            <img src="images/resources/room2.jpg" class="img-fluid rounded" alt="Meeting Package 2">
          </div>
          <div class="text-right ps-4">
            <h5 class="slide-title mb-1">Executive Meeting Suite</h5>
            <p class="slide-summary small text-muted">Includes living area, workspace, and premium amenities.</p>
          </div>
        </div>

        <div class="swiper-slide d-flex align-items-center">
          <div class="image-left">
            <img src="images/resources/room3.jpg" class="img-fluid rounded" alt="Meeting Package 3">
          </div>
          <div class="text-right ps-4">
            <h5 class="slide-title mb-1">Family Meeting Room</h5>
            <p class="slide-summary small text-muted">Perfect for families, with two beds and extra space.</p>
          </div>
        </div>

      </div>

      <!-- Navigation buttons -->
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
    </div>
  </div>
</section>


@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  const swiper = new Swiper(".mySwiper", {
    loop: true,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    spaceBetween: 30,
  });
</script>
@endpush