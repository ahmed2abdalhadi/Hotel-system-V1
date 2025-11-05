<!DOCTYPE html>
<html>
  <head>
    @include('admin.css')
    <style>
      .div_center {
        text-align: center;
        margin: auto;
      }

      .cat_label {
        font-size: 30px;
        padding: 30px;
        font-weight: bold;
        color: white;
      }

      .center {
        margin: auto;
        width: 80%;
        text-align: center;
        margin-top: 50px;
        border: 1px solid white;
      }

      th {
        background-color: skyblue;
        padding: 10px;
      }

      td, tr {
        border: 1px solid white;
        padding: 10px;
          color: rgb(237, 237, 237);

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

              {{-- إشعار النجاح مع زر الإغلاق --}}
              @if (session()->has('message'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session()->get('message') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              @endif

              <h2 class="cat_label">View Room</h2>

              <div class="table-responsive">
                <table class="table table-bordered center">
                  <thead>
                    <tr>
                      <th>Room Title</th>
                      <th>Description</th>
                      <th>Price</th>
                      <th>Wi-Fi</th>
                      <th>Room Type</th>
                      <th>Image</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($data as $item)
                    <tr>
                      <td>{{ $item->room_title }}</td>
                      <td>{!! Str::limit($item->description, 150) !!}</td>
                      <td>{{ $item->price }}</td>
                      <td>{{ $item->wifi }}</td>
                      <td>{{ $item->room_type }}</td>
                      <td>
                        <img src="{{ asset('room/' . $item->image) }}" width="150" alt="Room Image">
                      </td>
                      <td>
                        {{-- يمكنك إلغاء التعليق عن هذه الأزرار إذا أردت تفعيلها --}}

                        <a href="{{ url('room_update', $item->id) }}" class="btn btn-info btn-sm">Update</a>
                        <a onclick="return confirm('Are you sure to delete this?')" href="{{ url('room_delete', $item->id) }}" class="btn btn-danger btn-sm">Delete</a>

                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>

    @include('admin.footer')

    <!-- تأكد من وجود jQuery و Bootstrap JS لتعمل التنبيهات -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  </body>
</html>
