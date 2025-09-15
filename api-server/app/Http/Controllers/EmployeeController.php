<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeCreateRequest;
use App\Models\Employee;
use App\Models\EmployeeAttendance;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Morilog\Jalali\Jalalian;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
    
        $start = Carbon::now()->startOfMonth()->format('Y-m-d');
        $end = Carbon::now()->endOfMonth()->format('Y-m-d');

        return response()->json(Employee::with('dedicated_items')->get()->each(function($emp) use($start,$end){
            $emp->presented = EmployeeAttendance::where('employee_id',$emp->id)->whereBetween(DB::raw('DATE(created_at)'),[
                $start,
                $end,
            ])->where('status','حاضر')->count('id');
            $emp->absented = EmployeeAttendance::where('employee_id',$emp->id)->whereBetween(DB::raw('DATE(created_at)'),[
                $start,
                $end,
            ])->where('status','غیر حاضر')->count('id');
            $emp->left = EmployeeAttendance::where('employee_id',$emp->id)->whereBetween(DB::raw('DATE(created_at)'),[
                $start,
                $end,
            ])->where('status','رخصت')->count('id');
            $emp->late_come = EmployeeAttendance::where('employee_id',$emp->id)->whereBetween(DB::raw('DATE(created_at)'),[
                $start,
                $end,
            ])->where('status','ناوخته امضا')->count('id');
        }), 200);
    }

    /**
     * Show the form for creating a new resource.
     * u551957487_
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created employee in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EmployeeCreateRequest $request)
    {
      //  return response()->json('asd',419);
        // Store the image if uploaded
        $imagePath = null;
        if ($request->hasFile('image')) {
            $extension = $request->file('image')->getClientOriginalExtension();
            $photoName = 'photo' . time() . '.' . $extension;
            $photoNameToStore = '/storage/photos/' . $photoName;
            $request->file("image")->move("storage/photos", $photoName);
            $imagePath = $photoNameToStore; // Store the image in the 'public/images' directory
        }

       

        $attachements = [];
        if ($request->has('attachements')) {
            //$attachements = [];
            $index = 0;
            foreach ($request->file('attachements') as $file) {
                $extension = $file->getClientOriginalExtension();
                $photoName = $file->getClientOriginalName();
                $photoNameToStore = '/storage/photos/' . $photoName;
                $file->move("storage/photos", $photoName);
                $attachements[] = $photoNameToStore; // Store each attachment in the 'public/images' directory
            }
        }


        // Create a new employee record

        $employee = [
            'name' => $request->input('name'),
            'father_name' => $request->input('father_name'),
            'grand_fa_name' => $request->input('grand_fa_name'),
            'original_address' => $request->input('original_address'),
            'department' => $request->input('department'),
            'current_address' => $request->input('current_address'),
            'dob' => $request->input('dob'),
            'blood_group' => $request->input('blood_group'),
            'national_id' => $request->input('national_id'),
            'nationality' => $request->input('nationality'),
            'militery_status' => $request->input('militery_status'),

            'job_title' => $request->input('job_title'),
            'position' => $request->input('position'),
            'salary' => $request->input('salary'),
            'shift' => $request->input('shift'),
            'contract_type' => $request->input('contract_type'),
            'job_start_date' => $request->input('job_start_date'),
            'edu_description' => $request->input('edu_description'),
            'edu_level' => $request->input('edu_level'),
            'edu_field_of_study' => $request->input('edu_field_of_study'),
            'edu_start_date' => $request->input('edu_start_date'),
            'edu_end_date' => $request->input('edu_end_date'),
            'facebook' => $request->input('facebook'),
            'whatsapp' => $request->input('whatsapp'),
            'youtube' => $request->input('youtube'),
            'email' => $request->input('email'),
            'mobile' => $request->input('mobile'),
            'twitter' => $request->input('twitter'),
            // Store the file paths as JSON
            'attachments' => $attachements ? $attachements : [],
            'created_user_id' => Auth::user()->id,
        ];

        if ($request->is_update == 'true') {
            $t = $imagePath ?  [
                'image' => $imagePath,
            ] : [];
            Employee::where('id', $request->id)->update(array_merge($employee, $t));
        } else {
            $t = [
                'image' => $imagePath,
                //'attachments' => $attachements ? json_encode($attachements) : [],
            ];
            Employee::create(array_merge($employee, $t));
        }

        // Return a success response
        return response()->json([
            'message' => 'Employee created successfully',
            'data' => $employee
        ], 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(EmployeeAttendance::with('user')->where('employee_id', $id)->orderByDesc('created_at')->get(), 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $att = EmployeeAttendance::find($id);
        $employee_id = $att->employee_id;
        $att->delete();

        return response()->json(EmployeeAttendance::with('user')->where('employee_id', $employee_id)->orderByDesc('created_at')->get(), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required',
            'day' => 'required',
            'date' => 'required'
        ]);

        if (EmployeeAttendance::where('employee_id', $id)->where(DB::raw('DATE(created_at)'), Jalalian::fromFormat('Y-m-d', $request->date)->toCarbon()->toDateString())->exists()) {
            return response()->json([
                'message' => 'Duplicate Entry for date is not allowed',
            ], 419);
        }

        $status = new EmployeeAttendance();
        $status->created_user_id = Auth::user()->id;
        $status->employee_id = $id;
        $status->status = $request->status;
        $status->day = $request->day;
        $status->created_at = Carbon::createFromFormat('Y-m-d', Jalalian::fromFormat('Y-m-d', $request->date)->toCarbon()->toDateString())->toDateTime();
        $status->save();



        return response()->json(EmployeeAttendance::with('user')->where('employee_id', $id)->orderByDesc('created_at')->get(), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Employee::destroy($id);

        return response()->json(Employee::with('dedicated_items')->get(), 200);
    }
}
