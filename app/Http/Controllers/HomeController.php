<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Gallary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class HomeController extends Controller
{
    //




 public function room_details($id){

  $room = Room::find($id);

 return view('home.room_details',compact('room'));

 }




 public function add_booking(Request $request,$id){

        $request->validate([

        'name'=>'required',
        'startDate'=>'required|date',
        'endDate'=>'date|after:startDate',

]);


$data =new Booking;

$data->room_id =$id;
$data->name =$request->name;
$data->email =$request->email;
$data->phone =$request->phone;

// جلب البيانات من الطلب
$startDate =$request->startDate;
$endDate =$request->endDate;
// التحقق من تداخل الحجز
$isBooked = Booking::where('room_id',$id)
->where('startDate','<=',$endDate)
->where('endDate','>=',$startDate)
->exists();

// إذا كانت الغرفة محجوزة
if($isBooked)
{
   return redirect()->back()->with('message','Room Is Already Booked Please Try Different Data');
}
// إذا لم تكن الغرفة محجوزة
else{

 $data->startDate =$request->startDate;
 $data->endDate =$request->endDate;

$data->save();
return redirect()->back()->with('message','Room Booked Successfully');



}



 }




 public function contact(Request $request){

        $request->validate([

        'name'=>'required',
        'email'=>'required',
        'phone'=>'required',

]);


$data =new Contact;

$data->name =$request->name;
$data->email =$request->email;
$data->phone =$request->phone;
$data->message =$request->message;

$data->save();

return redirect()->back()->with('message','Message Sent Successfully');



}


public function our_rooms(){
     $room = Room::all();

 return view('home.our_rooms',compact('room'));
}



public function  hotel_gallary(){
         $gallary = Gallary::all();

 return view('home.hotel_gallary',compact('gallary'));
}



public function  contact_us(){
      $data = Contact::all();

 return view('home.contact_us',compact('data'));
}



//    public function about()
//     {
//         return view('home.about');
//     }

 }
