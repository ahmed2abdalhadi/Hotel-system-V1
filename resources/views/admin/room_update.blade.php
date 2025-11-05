
<!DOCTYPE html>
<html>
  <head>
    @include('admin.css')
    <style>


.div_center{
    text-align: center;
    margin: auto;
}

.title_deg{

    font-size: 30px;
    padding: 30px;
    font-weight: bold;
    color: white;

}


.center{
    margin:auto;
    width: 50%;
    text-align: center;
    margin-top: 50px;
    border: 1px solid white;

}
  label{
    display: inline-block;
    width: 200px;
  }
.div_pad{
    padding:1px;
}



    </style>
  </head>
  <body>
 @include('admin.header')

<div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
@include('admin.sidebar')
<!-- Sidebar Navigation end-->

    <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            <div class="div_center">
                 </div class="center">
                   <h2 class="title_deg">ADD BOOK</h2>
                    {{-- لاظهار الاشارة مع  زر الاغلاق --}}
                <div>
                    @if (session()->has('message'))
                <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
                {{ session()->get('message') }}
                </div>
                @endif


                {{-- بداية الصفحة  --}}

                <form action="{{ url('edit_room',$data->id)}} " method="POST"  enctype="multipart/form-data">

                    @csrf
                    <div class="div_pad">
                        <label> room_title</label>
                        <input type="text" name="room_title" value="{{ $data->room_title }}" placeholder="room_title" >
                    </div>


                     <div class="div_pad">
                     <label> description</label>
                    <textarea name="description"  value="{{ $data->description }}" id="description"></textarea>
                      </div>

                    <div class="div_pad">
                    <label> price</label>
                    <input type="text" name="price"  value="{{ $data->price }}"placeholder="price" >
                        </div>





          <div class="div_pad">
         <label> room_type</label>
                  <select name="type" id="type" >
                <option  selected value="regular" value="{{ $data->room_type }}">regular</option>
                <option value="premium">premium</option>
                <option value="deluxe">deluxe</option>
         </select>
            </div>

          <div class="div_pad">
         <label> Free Wifi</label>
                  <select name="wifi" id="wifi" >
                <option  selected value="yes">yes</option>
                <option value="{{ $data->wifi }}">no</option>
         </select>
            </div>


         <div class="div_pad">
         <label>Image</label>
          <input type="file" name="image"  placeholder="image" >
            </div>



          <input type="submit"  class="btn btn-warning"  value="New Room" >






{{--
          <div class="div_pad">
         <label> room_type</label>
         <select name="category_id" id="category_id" required>
       <option value="">Select room_type</option>
       @foreach ( $data as $data )
              <option value="{{ $data->id }}">{{ $data->cat_title }}</option>
       @endforeach
         </select>
            </div> --}}




{{-- wifi
room_type --}}





















        </form>










</div>


             </div>
              </div>
            </div>


@include('admin.footer')



  </body>
</html>
