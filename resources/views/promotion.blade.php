@extends('layouts.app')

@section('title')
    Summit Signature Batu Pahat
@endsection

@section('content')

<section class="promoabout">
  <div class="container-abt">
      <h2>Our Promotions</h2>
      <p class="subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

  </div>
</section>

<section class="tab-room">
    <div class="container"><h2>Our List Of Promotion </h2></div>
        <div id="exTab3" class="container">	
        <ul  class="nav nav-pills">
                    <li class="active">
                <a  href="#1b" data-toggle="tab">Rooms</a>
                    </li>
                    <li><a href="#2b" data-toggle="tab">Hi-Tea</a>
                    </li>
                    <li><a href="#3b" data-toggle="tab">Seminar</a>
                    </li>
                <li><a href="#4a" data-toggle="tab">Other</a>
                    </li>
                </ul>

                    <div class="tab-content clearfix">
                    <div class="tab-pane active" id="1b">
                <h3>.</h3>
                        </div>
                        <div class="tab-pane" id="2b">
                <h3>.</h3>
                        </div>
                <div class="tab-pane" id="3b">
                <h3>.</h3>
                        </div>
                <div class="tab-pane" id="4b">
                <h3>.</h3>
                        </div>
                    </div>
        </div>
</section>

@endsection