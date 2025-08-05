@extends('layouts.app')

@section('title')
    Summit Signature Batu Pahat
@endsection

@section('content')
<!-- about -->
      <div class="about">
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-5">
                  <div class="titlepage">
                     <h2>About Us</h2>
                     <p>The passage experienced a surge in popularity during the 1960s when Letraset used it on their dry-transfer sheets, and again during the 90s as desktop publishers bundled the text with their software. Today it's seen all around the web; on templates, websites, and stock designs. Use our generator to get your own, or read on for the authoritative history of lorem ipsum. </p>
                     <a class="read_more" href="Javascript:void(0)"> Read More</a>
                  </div>
               </div>
               <div class="col-md-7">
                  <div class="about_img">
                     <figure><img src="images/resources/room1.jpg" alt="#"/></figure>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- end about -->
    

      <div class="room">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-lg-6 mb-4 mb-lg-0">
                  <div class="swiper mySwiper">
                  <div class="swiper-wrapper">
                     <div class="swiper-slide text-center">
                     <img src="images/resources/room1.jpg" class="img-fluid rounded mb-3" alt="Room 1">
                     <h5 class="slide-title mb-1">Deluxe Room</h5>
                     <p class="slide-summary small text-muted">Spacious room with king bed, city view, and elegant décor.</p>
                     </div>
                     <div class="swiper-slide text-center">
                     <img src="images/resources/room2.jpg" class="img-fluid rounded mb-3" alt="Room 2">
                     <h5 class="slide-title mb-1">Executive Suite</h5>
                     <p class="slide-summary small text-muted">Includes living area, workspace, and premium amenities.</p>
                     </div>
                     <div class="swiper-slide text-center">
                     <img src="images/resources/room3.jpg" class="img-fluid rounded mb-3" alt="Room 3">
                     <h5 class="slide-title mb-1">Family Room</h5>
                     <p class="slide-summary small text-muted">Perfect for families, with two beds and extra space.</p>
                     </div>
                  </div>

                  <!-- Navigation buttons -->
                  <div class="swiper-button-next"></div>
                  <div class="swiper-button-prev"></div>
                  </div>
               </div>

               <!-- Text Content Column -->
               <div class="col-md-5">
                  <div class="room-info">
                     <h2>Our Premium Rooms</h2>
                     <p>Experience comfort in our well-appointed rooms featuring modern amenities, stylish interiors, and beautiful views. Perfect for both leisure and business stays.</p>
                  </div>
               </div>
            </div>
         </div>
      </div>

<div  class="our_room">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2>Our Offer</h2>
                     <p>Lorem Ipsum available, but the majority have suffered </p>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-md-4 col-sm-6">
                  <div id="serv_hover"  class="room">
                     <div class="room_img">
                        <figure><img src="images/resources/room1.jpg" alt="#"/></figure>
                     </div>
                     <div class="bed_room">
                        <h3>offer 1</h3>
                        <p>If you are going to use a passage of Lorem Ipsum, you need to be sure there </p>
                     </div>
                  </div>
               </div>
               <div class="col-md-4 col-sm-6">
                  <div id="serv_hover"  class="room">
                     <div class="room_img">
                        <figure><img src="images/resources/room2.jpg" alt="#"/></figure>
                     </div>
                     <div class="bed_room">
                        <h3>offer 3</h3>
                        <p>If you are going to use a passage of Lorem Ipsum, you need to be sure there </p>
                     </div>
                  </div>
               </div>
               <div class="col-md-4 col-sm-6">
                  <div id="serv_hover"  class="room">
                     <div class="room_img">
                        <figure><img src="images/resources/room3.jpg" alt="#"/></figure>
                     </div>
                     <div class="bed_room">
                        <h3>offer 4</h3>
                        <p>If you are going to use a passage of Lorem Ipsum, you need to be sure there </p>
                     </div>
                  </div>
               </div>
               
            </div>
         </div>
      </div>


<!-- events section -->
<div class="events-section">
   <div class="container">
      <div class="row justify-content-center align-items-center">
         <!-- Event content -->
         <div class="col-lg-5 col-md-12 mb-4 mb-lg-0">
            <div class="events-content">
               <h2>Events & Functions</h2>
               <p>We provide versatile event spaces suitable for corporate functions, weddings, private parties, and more. Let us help you create memorable moments with professional service and elegant settings tailored to your needs.</p>
               <a class="events-btn" href="Javascript:void(0)"> Read More</a>
            </div>
         </div>

         <!-- Event image -->
         <div class="col-lg-6 col-md-12">
            <div class="events-image">
               <figure><img src="images/resources/room1.jpg" alt="Event Room"/></figure>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- end events section -->




<div class="container">
  <h1>Gallery</h1>

  <div class="gallery-wrap">
    <div class="item item-1"></div>
    <div class="item item-2"></div>
    <div class="item item-3"></div>
    <div class="item item-4"></div>
    <div class="item item-5"></div>
  </div>
 </div>


 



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