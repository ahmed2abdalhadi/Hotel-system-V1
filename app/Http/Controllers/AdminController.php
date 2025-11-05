<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Gallary;
use Illuminate\Http\Request;
use function Pest\Laravel\get;
use function Pest\Laravel\delete;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SendEmailNotification;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
        public function index(){

            // $usertype = Auth()->user()->usertype;

               $usertype = Auth::user()->usertype;
                    if ($usertype=='user'){
                        $room = Room::all();
                         $gallary = Gallary::all();

                        return view('home.index', compact('room','gallary'));

                    // return view('dashboard');

                    }
                    elseif ($usertype == 'admin')
                    {
                    return view('admin.home');
                        }

                        else{
                            return redirect()->back();
                        }




        }


public function home()
{
    $room = Room::all();
     $gallary = Gallary::all();

    return view('home.index', compact('room','gallary')); // ✅ مررنا المتغير باسم "room"
}



 public function create_room(){

 return view('admin.create_room');

 }



 public function add_room(Request $request){


  $data =new Room();
  $data-> room_title = $request ->room_title;
  $data-> description = $request ->description;
  $data-> price = $request ->price;
  $data-> wifi = $request ->wifi;
  $data-> room_type = $request ->type;

  $image = $request ->image;



  if ($image)
{
$imagename=time().'.'.$image->getClientOriginalExtension();
$request->image-> move('room',$imagename);
$data->image=$imagename;



}
    $data->save();



 return view('admin.create_room');

 }


 public function view_room(){

  $data = Room::all();

 return view('admin.view_room',compact('data'));

 }


 public function room_delete($id){

  $data = Room::find($id);
  $data -> delete();


 return redirect()->back() ;

 }

 public function room_update($id){

  $data = Room::find($id);

 return view('admin.room_update',compact('data'));

 }


 public function edit_room(Request $request,$id){

  $data = Room::find($id);

  $data-> room_title = $request ->room_title;
  $data-> description = $request ->description;
  $data-> price = $request ->price;
  $data-> wifi = $request ->wifi;
  $data-> room_type = $request ->type;

  $image = $request ->image;

  if ($image)
{
$imagename=time().'.'.$image->getClientOriginalExtension();
$request->image-> move('room',$imagename);
$data->image=$imagename;

}
    $data->save();
 return redirect()->back() ;


 }

 public function bookings(){
//  $data = Room::all();
 $data = Booking::all();
 return view('admin.bookings',compact('data'));

 }

 public function delete_booking($id){

  $data = Booking::find($id);
  $data -> delete();

 return redirect()->back() ;

 }
 public function approve_book($id){

  $data = Booking::find($id);

  $data ->status = 'approve';
  $data -> save();

 return redirect()->back() ;

 }
 public function rejected_book($id){

  $data = Booking::find($id);

  $data ->status = 'rejected';
  $data -> save();

 return redirect()->back() ;

 }



 public function view_gallary(){
 $data = Gallary::all();

 return view('admin.gallary',compact('data'));

 }

 public function updload_gallary(Request $request){

$data =new Gallary;
  $image = $request ->image;

  if ($image)
{
$imagename=time().'.'.$image->getClientOriginalExtension();
$request->image-> move('gallary',$imagename);
$data->image=$imagename;

}
    $data->save();

 return redirect()->back();

 }

 public function delete_gallary($id){

  $data = Gallary::find($id);
  $data -> delete();


 return redirect()->back() ;

 }

  public function all_messages(){
 $data = Contact::all();

 return view('admin.all_messages',compact('data'));

 }

  public function send_mail($id){

  $data = Contact::find($id);


 return view('admin.send_mail',compact('data'));

 }


 public function mail(Request $request,$id){

$data = Contact::find($id);

$details = [

'greeting' => $request->greeting,
'mail_body'=>$request->mail_body,
'action_text'=>$request->action_text,
'action_url'=>$request->action_url,
'end_line'=>$request->end_line,



];

//    Notification::send($data,new SendEmailNotification($details));


   Notification::route('mail', $data->email)->notify(new SendEmailNotification($details));

    return redirect()->back()->with('message', 'Email sent successfully!');



}

        }