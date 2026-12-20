<!DOCTYPE html><html><body style="font-family:Arial;padding:30px">
<h1>Edit Student</h1>
<form method="POST" action="/students/{{ $student->id }}">@csrf @method('PUT')
<input name="name" value="{{ $student->name }}" required><br><br>
<input name="class" value="{{ $student->class }}" required><br><br>
<input name="marks" value="{{ $student->marks }}" required><br><br>
<button>Update</button></form><br><a href="/students">Back</a>
</body></html>
