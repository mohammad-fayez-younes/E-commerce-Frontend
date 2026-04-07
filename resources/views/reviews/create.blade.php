 @extends('layouts.master')
 @section('title', 'Reviews')
 @section('content')
     <!-- contact form -->
     <div class="contact-from-section mt-100 mb-100">
         <div class="container">
             <div class="row">
                 <div class="col-lg-8 mb-5 mb-lg-0">
                     <div class="form-title">
                         <h2>Have you any question?</h2>
                         <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur, ratione! Laboriosam est,
                             assumenda. Perferendis, quo alias quaerat aliquid. Corporis ipsum minus voluptate? Dolore, esse
                             natus!</p>
                     </div>
                     <div id="form_status">
                         @if (session('success'))
                             <div class="alert alert-success">
                                 {{ session('success') }}
                             </div>
                         @endif

                         @if ($errors->any())
                             <div class="alert alert-danger">
                                 @foreach ($errors->all() as $error)
                                     <p>{{ $error }}</p>
                                 @endforeach
                             </div>
                         @endif
                     </div>
                     <div class="contact-form">
                         <form method="POST" action="{{ route('reviews.store') }}" id="fruitkha-contact"
                             onSubmit="return valid_datas( this );">
                             @csrf
                             <p>
                                 <input required min="3" max="255" type="text" placeholder="Name"
                                     name="name" value="{{ old('name', session('user.name')) }}" id="name">
                                 <input max="255" type="email" placeholder="Email" name="email"
                                     value="{{ old('email', session('user.email')) }}" id="email">
                             </p>
                             <p>
                                 <input required type="text" placeholder="Phone" name="phone"
                                     value="{{ old('phone', session('user.phone')) }}" id="phone">
                                 <input required min="10" max="255" type="text" placeholder="Subject"
                                     name="subject" value="{{ old('subject') }}" id="subject">
                             </p>
                             <p>
                                 <textarea required min="10" max="1000" name="message" id="message" cols="30" rows="10"
                                     placeholder="Message">{{ old('message') }}</textarea>
                             </p>
                             <p><input type="submit" value="Submit"></p>
                         </form>
                     </div>
                 </div>
                 <div class="col-lg-4">
                     <div class="contact-form-wrap">
                         <div class="contact-form-box">
                             <h4><i class="fas fa-map"></i> Shop Address</h4>
                             <p>34/8, East Hukupara <br> Gifirtok, Sadan. <br> Country Name</p>
                         </div>
                         <div class="contact-form-box">
                             <h4><i class="far fa-clock"></i> Shop Hours</h4>
                             <p>MON - FRIDAY: 8 to 9 PM <br> SAT - SUN: 10 to 8 PM </p>
                         </div>
                         <div class="contact-form-box">
                             <h4><i class="fas fa-address-book"></i> Contact</h4>
                             <p>Phone: +00 111 222 3333 <br> Email: support@fruitkha.com</p>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- end contact form -->

     <!-- find our location -->
     <div class="find-location blue-bg">
         <div class="container">
             <div class="row">
                 <div class="col-lg-12 text-center">
                     <p> <i class="fas fa-map-marker-alt"></i> Find Our Location</p>
                 </div>
             </div>
         </div>
     </div>
     <!-- end find our location -->

     <!-- google map section -->
     <div class="ratio ratio-16x9">
         <iframe src="https://www.google.com/maps?q=Damascus,Syria&output=embed" style="border:0;" allowfullscreen
             loading="lazy" referrerpolicy="no-referrer-when-downgrade">
         </iframe>
     </div>
     <!-- end google map section -->
 @endsection
