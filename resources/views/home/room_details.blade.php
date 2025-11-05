
{{-- لاستيراد البيانات  --}}

<base href="/public">

<!DOCTYPE html>
<html lang="en">
   <head>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

@include('home.css')

  <style type="text/css">
label{
display: inline-block;
width: 200px;
}

input{
    width: 100%;
}



  </style>

   </head>
   <!-- body -->
   <body class="main-layout">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <!-- end loader -->
      <!-- header -->
      <header>
        @include('home.header')
      </header>
      <!-- end header inner -->
      <div  class="our_room">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2>Our Room</h2>
                     <p>Lorem Ipsum available, but the majority have suffered </p>
                  </div>
               </div>
            </div>

   <div class="row">
   {{-- <div class="col-md-8 offset-md-2 "> --}}
   <div class="col-md-8 ">
      <div id="serv_hover" class="room">
         <div class="room_img" style="padding: 12px;">
            <figure>
               <img src="{{ asset('room/' . $room->image) }}" width="750" height="300px" alt="Room Image">
            </figure>
         </div>


         <div class="bed_room">
            <h2>{{ $room->room_title }}</h2>

            <p style="padding: 12px;">{{$room->description}}</p>
            <h3 style="padding: 12px;"> Free Wifi:{{ $room->wifi }}</h3>

            <h3 style="padding: 12px;"> Room Type :{{ $room->room_type }}</h3>
            <h2 style="padding: 12px;"> Price :{{ $room->price }}</h2>


         </div>
      </div>
   </div>


{{-- ///////////////////////////////////////////////////////////// --}}




<div class="col-md-4">

<h1>BOOK ROOM </h1>
<div>
    @if(session()->has('message'))
<div class="alert alert-success">
    <button type="button" class="close" data-bs-dismiss="alert">X</button>
    {{ session()->get('message') }}
 </div>
    @endif
</div>


@if($errors)

@foreach($errors->all() as $errors)

<li style="color:red;">
    {{ $errors }}
</li>


@endforeach
@endif

      <form action="{{ url('add_booking',$room->id) }}" method="POST" >
   @csrf

        <div>
        <label>name</label>
        {{-- <input type="text" name="name" id="name" placeholder="name"> --}}
        <input type="text" name="name" id="name" placeholder="name"

        @if(Auth::id())
         value="{{ Auth::user()->name }}"
          @endif     >


    </div>
    <div>
        <label>email</label>
        <input type="email" name="email" id="email" placeholder="email"
           @if(Auth::id())
         value="{{ Auth::user()->email }}"
          @endif  >
    </div>
    <div>
        <label>phone</label>
        <input type="number" name="phone" id="phone" placeholder="phone"
           @if(Auth::id())
         value="{{ Auth::user()->phone }}"
          @endif  >
    </div>
    <div>
        <label>start_date</label>
        <input type="date" name="startDate" id="startDate" >
    </div>
    <div>
        <label>end_date</label>
        <input type="date" name="endDate" id="endDate">
    </div>


    <div  style="padding-top: 20px;">
        <input type="submit" value="BOOK ROOM" class="btn btn-primary">
    </div>

  </form>
</div>





















</div>
 </div>
 </div>






      <!--  footer -->
      @include('home.footer')

      <script type="text/javascript">
$(function() {
    var dtToday = new Date();

    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();

    if (month < 10)
        month = '0' + month.toString();

    if (day < 10)
        day = '0' + day.toString();

    var maxDate = year + '-' + month + '-' + day;

    $('#startDate').attr('min', maxDate);
    $('#endDate').attr('min', maxDate);
});




      </script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
   </body>
</html>
