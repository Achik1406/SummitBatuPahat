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
<section class ="contactus">
    <div class="container">
    <div class="contactinfo">
        <div>
            <h2>Contact Info</h2>
        <ul class="info">
            <li>
            <span><i class="fas fa-street-view"></i></span>
            <span>addressAddress</span>
            </li>
            <li>
            <span><i class="fa fa-envelope" aria-hidden="true"></i></span>
            <span>mymail@gmail.com</span>
            </li>
            <li>
            <span><i class="fas fa-phone-alt"></i></span>
            <span>+795768678757</span>
            </li>
        </ul>      
        </div>
        <ul class="sci">
            <li><a><i class="fab fa-instagram fa-2x"></i></a></li>
            <li><a><i class="fab fa-pinterest-p fa-2x"></i></a></li>
            <li><a><i class="fab fa-linkedin-in fa-2x"></i></a></li>
            <li><a><i class="fab fa-twitter fa-2x"></i></a></li>
        </ul>
    </div>
    <div class="contactForm">
        <h2>Send a message</h2>
        <div class="formBox">
        <div class="inputBox w50">
            <input type="text" name="" required>
            <span>First name</span>
        </div>
        <div class="inputBox w50">
            <input type="text" name="" required>
            <span>Last name</span>
        </div>
        <div class="inputBox w50">
            <input type="text" name="" required/>
            <span>Email</span>
        </div>
        <div class="inputBox w50">
            <input type="text" name="" required>
            <span>Mobile Number</span>
        </div>
        <div class="inputBox w100">
            <textarea required name=""></textarea>
            <span>Write your message here...</span>
        </div>
        <div class="inputBox w100">
            <input type="submit" value="Send"/>
        </div>
        </div>
    </div>
    </div>
</section>
@endsection