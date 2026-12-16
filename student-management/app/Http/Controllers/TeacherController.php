<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class TeacherController extends Controller
{
// Display student listing
public function index()
{
$teachers = [
[
'id' => 1,
'name' => 'Rohit Sharma',
'email' => 'rohit@gmail.com',
'course' => 'PHP',
],
[
'id' => 2,
'name' => 'Priyanka Pande',
'email' => 'priyanka@gmail.com',
'course' => 'Laravel',
],
[
'id' => 3,
'name' => 'Piyuhs Joshi',
'email' => 'piyush@gmail.com',
'course' => 'Python',
],
[
'id' => 4,
'name' => 'Shreya Patil',
'email' => 'shreya@gmail.com',
'course' => 'ReactJS',
]
];
$totalTeachers = count($teachers);
return view('teachers.index', compact(
'teachers',
'totalTeachers',
));
}
// Display registration form
public function create()
{
return view('teachers.create');
}
// Process registration form
public function store(Request $request)
{
// Validate submitted data
$validated = $request->validate([
'name' => 'required|string|min:3|max:100',
'email' => 'required|email',
'phone' => 'required|digits:10',
'course' => 'required|string',
]);
// Only validated data is processed
$data = $request->only([
'name',
'email',
'phone',
'course',
]);
// Return confirmation page
return view('teachers.success', compact('data'));
}
}