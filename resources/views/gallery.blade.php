@extends('layouts.app')

@section('title')
    Summit Signature Batu Pahat
@endsection

@section('content')

<section class="promoabout">
  <div class="container-abt">
      <h2>Gallery</h2>
      <p class="subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

  </div>
</section>


<section class="gallery">
  <div class="container">
    <div class="grid">
      <!-- Row 1 -->
      <div class="item">
        <img src="https://assets.codepen.io/1159990/smart-watch.jpg" />
      </div>
      <div class="item">
        <img src="https://assets.codepen.io/1159990/camera-film.jpg" />
      </div>
      <div class="item">
        <img src="https://assets.codepen.io/1159990/coffee.jpg" />
      </div>

      <!-- Row 2 -->
      <div class="item span-2">
        <img src="https://assets.codepen.io/1159990/phone.jpg" />
      </div>
      <div class="item span-2">
        <img src="https://assets.codepen.io/1159990/keyboard.jpg" />
      </div>

      <!-- Row 3 -->
      <div class="item span-3">
        <img src="https://assets.codepen.io/1159990/wrist-watch.jpg" />
      </div>
    </div>
  </div>
</section>




@endsection