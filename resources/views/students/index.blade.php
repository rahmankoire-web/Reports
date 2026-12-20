<!DOCTYPE html><html><head><title>Students</title>
<style>body{font-family:Arial;padding:30px} table{width:100%;border-collapse:collapse} th,td{border:1px solid #ccc;padding:10px} .btn{padding:10px 20px;background:#28a745;color:white;text-decoration:none;border-radius:5px}</style>
</head><body>
<h1>Students List</h1>
<a class="btn" href="/students/create">+ Add Student</a> <a href="/">Home</a>
<br><br>
@if(session('success'))<p style="color:green">{{ session('success') }}</p>@endif
<table><tr><th>Name</th><th>Class</th><th>Marks</th><th>Action</th></tr>
@forelse($students as $s)
<tr><td>{{ $s->name }}</td><td>{{ $s->class }}</td><td>{{ $s->marks }}</td>
<td><a href="/students/{{ $s->id }}/edit">Edit</a></td></tr>
@empty
<tr><td colspan="4">No students yet. Click Add Student.</td></tr>
@endforelse
</table></body></html>
