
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
                   <h2 class="title_deg">Send Mail</h2>

                <div>
                    @if (session()->has('message'))
                <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
                {{ session()->get('message') }}
                </div>
                @endif



                   <h1>Mail Send to : {{$data->name}}</h1>

                <form action="{{ url('mail/' . $data->id) }} " method="POST"  enctype="multipart/form-data">

                    @csrf
                    <div class="div_pad">
                        <label> greeting</label>
                        <input type="text" name="greeting"  placeholder="greeting" >
                    </div>

                 <div class="div_pad">
                     <label> mail_body</label>
                    <textarea name="mail_body"   id="mail_body"></textarea>
                      </div>

                    <div class="div_pad">
                        <label> action_text</label>
                        <input type="text" name="action_text"  placeholder="action_text" >
                    </div>




                      <div class="div_pad">
                      <label> action_url</label>
                      <input type="text" name="action_url"  placeholder="action_url" >
                          </div>

                      <div class="div_pad">
                      <label> end_line</label>
                      <input type="text" name="end_line"  placeholder="end_line" >
                          </div>


          <input type="submit"  class="btn btn-warning"  value=" Send Mail" >



        </form>










</div>


             </div>
              </div>
            </div>


@include('admin.footer')



  </body>
</html>
