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

<section class="room">
    <div class="our_room">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage">
                        <h2 class="margin_0">Our Room List</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @forelse($rooms as $room)
               <div class="col-md-4 col-sm-6">
                  <div id="serv_hover" class="room fixed-box">
                        <div class="room_img fixed-img">
                           <figure>
                              <img src="{{ asset($room->image ?? 'images/noimage.png') }}" alt="{{ $room->title }}"/>
                           </figure>
                        </div>
                        <div class="bed_room fixed-text">
                           <h3>{{ $room->title }}</h3>
                           <p>{{ Str::limit($room->summary, 100) }}</p>
                        </div>
                  </div>
               </div>
            @empty
               <p>No rooms found.</p>
            @endforelse

            </div>
        </div>
    </div>
</section>

	<!-- ================ Explore section end ================= -->	
  <div id="carousel">

        <h2>Gallery Container</h2>


       <div class="hideLeft">
        <img src="https://i1.sndcdn.com/artworks-000165384395-rhrjdn-t500x500.jpg">
      </div>

      <div class="prevLeftSecond">
        <img src="https://i1.sndcdn.com/artworks-000185743981-tuesoj-t500x500.jpg">
      </div>

      <div class="prev">
        <img src="https://i1.sndcdn.com/artworks-000158708482-k160g1-t500x500.jpg">
      </div>

      <div class="selected">
        <img src="https://i1.sndcdn.com/artworks-000062423439-lf7ll2-t500x500.jpg">
      </div>

      <div class="next">
        <img src="https://i1.sndcdn.com/artworks-000028787381-1vad7y-t500x500.jpg">
      </div>

      <div class="nextRightSecond">
        <img src="https://i1.sndcdn.com/artworks-000108468163-dp0b6y-t500x500.jpg">
      </div>

      <div class="hideRight">
        <img src="https://i1.sndcdn.com/artworks-000064920701-xrez5z-t500x500.jpg">
      </div>

    </div>

    <div class="buttons">
      <button id="prev">Prev</button>
      <button id="next">Next</button>
    </div>



    <!-- features & amenities -->
     <section class="features-amenities">
        <div class="container">
          <h2>FEATURES & AMENITIES</h2>
          <p class="subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>

          <div class="amenities-grid">
            <div class="amenity-item">
              <i class="fas fa-smoking-ban"></i>
              <span>Lorem ipsum</span>
            </div>
            <div class="amenity-item">
              <i class="fas fa-concierge-bell"></i>
              <span>Lorem ipsum</span>
            </div>
            <div class="amenity-item">
              <i class="fas fa-wifi"></i>
              <span>Lorem ipsum</span>
            </div>
            <div class="amenity-item">
              <i class="fas fa-parking"></i>
              <span>Lorem ipsum</span>
            </div>
            <div class="amenity-item">
              <i class="fas fa-coffee"></i>
              <span>Lorem ipsum</span>
            </div>
            <div class="amenity-item">
              <i class="fas fa-utensils"></i>
              <span>Lorem ipsum</span>
            </div>
          </div>
        </div>
      </section>

       <!-- features & amenities end-->

   @endsection