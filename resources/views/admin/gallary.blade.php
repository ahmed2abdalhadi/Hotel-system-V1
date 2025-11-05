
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
                   <h2 class="title_deg">Gallary</h2>
                    {{-- لاظهار الاشارة مع  زر الاغلاق
                <div>
                    @if (session()->has('message'))
                <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
                {{ session()->get('message') }}
                </div>
                @endif --}}



{{-- ---------------------------------------------------------------- --}}

<div class="row">
@foreach ($data as $data )

<div class="col-md-4">
   <span style="margin: 50px;"></span>

   <img src="{{ asset('gallary/' . $data->image) }}" style="height:200px!important;with:300px!important;" alt="Room Image">
   {{-- <span style="padding-bottom: 10px;"></span> --}}
      {{-- <span style="margin: 20px;"></span> --}}

 <a onclick="return confirm('Are you sure to delete this?')" href="{{ url('delete_gallary', $data->id) }}" class="btn btn-danger btn-sm">Delete Image</a>
   <span style="margin: 50px;"></span>


</div>


@endforeach



</div>














<br>

                <form action="{{ url('updload_gallary')}} " method="POST"  enctype="multipart/form-data">
                    {{-- ,$data->id --}}

                    @csrf


         <div class="div_pad">
         <label>Updload Image</label>
          <input type="file" name="image"  placeholder="image" >
            </div>



          <input type="submit"  class="btn btn-warning"  value="Add Image" >





        </form>


</div>

             </div>
              </div>
            </div>


@include('admin.footer')



  </body>
</html>
