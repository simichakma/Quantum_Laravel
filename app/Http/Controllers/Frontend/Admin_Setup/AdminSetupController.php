<?php

namespace App\Http\Controllers\Frontend\Admin_Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User_Info;
use App\Models\Attendence;

class AdminSetupController extends Controller
{
    /////////////////////////// --------------- Event Methods start---------- //////////////////////////
    // Show Event
    public function ShowEvent(Request $req){
        $name = "Event";
        $js = "admin_setup/event";
        if ($req->ajax()) {
            return view('common_modals.single_input.ajaxBlade', compact('name', 'js'));
        }
        return view('common_modals.single_input.main', compact('name','js'));
    } // End Method



    /////////////////////////// --------------- Branch Table Methods start ---------- //////////////////////////
    // Show All Branch
    public function ShowBranch(Request $req){
        $name = "Branch";
        $js = 'admin_setup/branch';
        if ($req->ajax()) {
            return view('setup.branch.ajaxBlade', compact('name', 'js'));
        }
        else{
            return view('setup.branch.main', compact('name', 'js'));
        }
    } // End Method
    
    
    
    /////////////////////////// --------------- EventUser Table Methods start ---------- //////////////////////////
    // Show All EventUser
    public function ShowEventUser(Request $req){
        $name = "Event User";
        $js = 'admin_setup/event_user';
        if ($req->ajax()) {
            return view('setup.event_user.ajaxBlade', compact('name', 'js'));
        }
        else{
            return view('setup.event_user.main', compact('name', 'js'));
        }
    } // End Method



      /////////////////////////// --------------- attendance Table Methods start ---------- //////////////////////////
    // Show All EventUser
    public function ShowAttendance(Request $req){
        $name = "Attendance";
        $js = 'admin_setup/attendance';
        if ($req->ajax()) {
            return view('setup.attendance.ajaxBlade', compact('name', 'js'));
        }
        else{
            return view('setup.attendance.main', compact('name', 'js'));
        }
    } // End Method


    public function ShowAttendanceSignature(Request $req) {
        $name = "Attendance From Signature";
        $js = 'admin_setup/attendance_signature';

        if ($req->ajax()) {
            return view('setup.attendance_signature.ajaxBlade', compact('name', 'js'));
        }
        else {
            return view('setup.attendance_signature.main', compact('name', 'js'));
        }
    }

 public function ProcessAttendanceSignature(Request $request)
{
    $attendanceDate = $request->attendance_date;
    $eventId = $request->event_id;
    $regNos = $request->reg_nos; // comma-separated or array
    $regList = is_array($regNos) ? $regNos : explode(',', $regNos);



    $inserted = 0;
    $skipped = 0;
    $notFound = 0;

    foreach ($regList as $regNo) {
        $regNo = trim($regNo);

        // Check if reg_no exists in User_Info table
        $userExists = \App\Models\User_Info::where('reg_no', $regNo)->exists();
        if (!$userExists) {
            $notFound++;
            continue;
        }

        // Check if attendance already exists for this event and date
        $exists = \App\Models\Attendence::where('event_id', $eventId)
                    ->where('reg_no', $regNo)
                    ->where('date', $attendanceDate)
                    ->exists();

        if ($exists) {
            $skipped++;
        } else {
            \App\Models\Attendence::create([
                'event_id' => $eventId,
                'reg_no' => $regNo,
                'date' => $attendanceDate,
            ]);
            $inserted++;
        }
    }

    return response()->json([
        'status' => 'success',
        'message' =>
            "✅ Inserted: $inserted \n" .
            "⏩ Skipped (already exists): $skipped \n" .
            "❌ Not found in UserInfos: $notFound"
    ]);
}





}
