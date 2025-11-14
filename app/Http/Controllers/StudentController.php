<?php

namespace App\Http\Controllers;

use App\Repositories\CommitteeRepository;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Pagination\LengthAwarePaginator;

class StudentController extends Controller
{

    function __construct(protected CommitteeRepository $committee) {
        $this->committee = $committee;
    }

    function index() {
        $committees = $this->committee->pluck();
        $students = Student::latest()->where(function ($query) {
            if ($committeeId = request("committee_id")) {
                $query->where("committee_id", $committeeId);
                return $query;
            }
        })->where(
            function ($query) {
                if ($search = request()->query('search')) {
                    $query->where("name", "LIKE", "%{$search}%");
                    // $query->orWhere("last_name", "LIKE", "%{$search}%");
                    return $query;
                }
            }
        )->paginate(10);
        return view('students.index', compact('students', 'committees'));
    }

    public function create() {
        $student = new Student();
        $committees = $this->committee->pluck();
        return view('students.create', compact('committees', 'student'));
    }

    function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:50',
            'university_id' => 'required|string|max:20|unique:students,university_id',
            'email' => 'required|email|unique:students,email',
            'college' => 'required|max:40',
            'level' => 'required|integer|min:1|max:10',
            'phone' => 'required|max:15|unique:students,phone',
            'committee_id' => 'required|exists:committees,id',
        ]);
        Student::create($request->all());
        return redirect()->route('students.index')->with('message', 'تم إضافة الطالب بنجاح');
    }

    function show($id) {
        $committees = $this->committee->pluck();
        $student = Student::findOrFail($id);
        return view('students.show', compact('committees', 'student'));
    }

    function edit($id) {
        $committees = $this->committee->pluck();
        $student = Student::findOrFail($id);
        return view('students.edit', compact('committees', 'student'));
    }

    function update(Request $request, $id) {
        $student = Student::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:50',
            'university_id' => 'required|string|max:20|unique:students,university_id,' . $id,
            'email' => 'required|email|unique:students,email,' . $id,
            'college' => 'required|max:40',
            'level' => 'required|integer|min:1|max:10',
            'phone' => 'required|max:15|unique:students,phone,' . $id,
            'committee_id' => 'required|exists:committees,id',
        ]);
        $student->update($request->all());
        return redirect()->route('students.index', $id)->with('message', 'تم تحديث معلومات الطالب بنجاح');
    }

    function destroy(Request $request, $id) {
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect()->route('students.index', $id)->with('message', 'تمت إزالة الطالب بنجاح');
    }
}
