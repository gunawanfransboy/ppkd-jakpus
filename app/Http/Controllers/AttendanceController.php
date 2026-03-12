<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $attendances = Attendance::with('student')->latest()->get();
        return view('attendance.index', compact('attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::get();
        return view('attendance.create', compact('students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $date = $request->date;
        $attendances = $request->attendances;
        foreach ($attendances as $attendance) {
            // Jika datanya ada, kita update
            $existingAttendance = Attendance::where('student_id', $attendance['student_id'])
                ->whereDate('date', $date)
                ->first();
            if ($existingAttendance) {
                $existingAttendance->update([
                    'status_in' => $attendance['status_in'] ?? null,
                    'check_in' => $attendance['check_in'] ?? null,
                    'status_out' => $attendance['status_out'] ?? null,
                    'check_out' => $attendance['check_out'] ?? null,
                    'note' => $attendance['note'] ?? null,
                ]);
            } else
                //kalo tidak ada insert
                Attendance::create([
                    'student_id' => $attendance['student_id'],
                    'date' => $date,
                    'status_in' => $attendance['status_in'] ?? null,
                    'check_in' => $attendance['check_in'] ?? null,
                    'status_out' => $attendance['status_out'] ?? null,
                    'check_out' => $attendance['check_out'] ?? null,
                    'note' => $attendance['note'] ?? null,
                ]);
            Alert::success('Success', 'Attendance created successfully');
            return redirect()->route('attendance.index');
        }
        // $request->validate([
        //     'date' => 'required|date',
        //     'attendances' => 'required|array',
        //     'attendances.*.student_id' => 'required|exists:students,id',
        // ]);

        // try {
        //     DB::beginTransaction();

        //     foreach ($request->attendances as $attendanceData) {
        //         // Only save if checkbox is checked (student_id exists)
        //         if (isset($attendanceData['student_id']) && !empty($attendanceData['student_id'])) {
        //             Attendance::create([
        //                 'student_id' => $attendanceData['student_id'],
        //                 'date' => $request->date,
        //                 'check_in' => $attendanceData['check-in'] ?? null,
        //                 'check_out' => $attendanceData['check-out'] ?? null,
        //                 'status_in' => $attendanceData['status_in'] ?? null,
        //                 'status_out' => $attendanceData['status_out'] ?? null,
        //                 'note' => $attendanceData['note'] ?? null,
        //             ]);
        //         }
        //     }

        //     DB::commit();

        //     return redirect()->route('attendance.index')
        //         ->with('success', 'Attendance data saved successfully!');
        // } catch (\Exception $e) {
        //     DB::rollBack();
        //     return redirect()->back()
        //         ->with('error', 'Failed to save attendance: ' . $e->getMessage())
        //         ->withInput();
        // }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $attendance = Attendance::with('student')->findOrFail($id);
        return view('attendance.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $attendance = Attendance::with('student')->findOrFail($id);
        $title = 'Edit Attendance';
        // $students = Student::get();
        return view('attendance.edit', compact('attendance', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate;
        ([
            'date' => 'required|date',
            'status_in' => 'nullable|string',
            'status_out' => 'nullable|string',
        ]);
        $attendance = Attendance::findOrFail($id);
        $attendance->update([
            'date' => $request->date,
            'status_in' => $request->status_in,
            'check_in' => $request->check_in,
            'status_out' => $request->status_out,
            'check_out' => $request->check_out,
            'note' => $request->note,
        ]);
        Alert::success('Success', 'Data Attendance has been updated');
        return redirect()->route('attendance.index');

        // Jika datanya ada, kita update
        // $request->validate([
        //     'date' => 'required|date',
        //     'student_id' => 'required|exists:students,id',
        // ]);

        // try {
        //     $attendance = Attendance::findOrFail($id);

        //     $attendance->update([
        //         'student_id' => $request->student_id,
        //         'date' => $request->date,
        //         'check_in' => $request->check_in,
        //         'check_out' => $request->check_out,
        //         'status_in' => $request->status_in,
        //         'status_out' => $request->status_out,
        //         'note' => $request->note,
        //     ]);

        //     return redirect()->route('attendance.index')
        //         ->with('success', 'Attendance updated successfully!');
        // } catch (\Exception $e) {
        //     return redirect()->back()
        //         ->with('error', 'Failed to update attendance: ' . $e->getMessage())
        //         ->withInput();
        // }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $attendance = Attendance::findOrFail($id);
            $attendance->delete();

            return redirect()->route('attendance.index')
                ->with('success', 'Attendance deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete attendance: ' . $e->getMessage());
        }
    }
}
