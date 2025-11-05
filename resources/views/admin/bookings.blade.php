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
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Arrival Date</th>
                        <th>Leaving Date</th>
                        <th>Room_id</th>
                      <th>Room Title</th>
                      <th>Room Price</th>
                      <th>Room Image</th>
                      <th>Status</th>
                      <th>Action</th>
                      <th>Status Update</th>
                    </tr>
                  </thead>
                  <tbody>

                    @foreach ($data as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->startDate }}</td>
                        <td>{{ $item->endDate }}</td>
                        <td>{{ $item->room_id }}</td>
                      <td>{{ $item->room->room_title}}</td>
                      <td>{{ $item->room->price}}</td>
                      <td>
                        <img src="{{ asset('room/' . $item->room->image) }}" width="150" alt="Room Image">
                      </td>

                      <td>
                            {{-- {{ $item->status }} --}}
        @if($item->status == 'approve')
        <span style="color: skyblue;">Approve</span>
        @endif
        @if($item->status == 'rejected')
        <span style="color: red;">Rejected</span>
        @endif
        @if($item->status == 'waiting')
        <span style="color: yellow;">Waiting</span>
        @endif

         </td>

                    <td>
                        {{-- <a href="{{ url('room_update', $item->id) }}" class="btn btn-info btn-sm">Update</a> --}}
                        <a onclick="return confirm('Are you sure to delete this?')" href="{{ url('delete_booking', $item->id) }}" class="btn btn-danger btn-sm">Delete</a>
                      </td>
                    <td>

                        <a href="{{ url('approve_book', $item->id) }}" class="btn btn-success btn-sm">Approve</a>
                          <span style="padding-bottom: 10px;"></span>
                        <a href="{{ url('rejected_book', $item->id) }}" class="btn btn-warning btn-sm">Rejected</a>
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
