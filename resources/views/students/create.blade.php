<!DOCTYPE html><html><head><title>Add Student</title>
<style>body{font-family:Arial;padding:30px} input{padding:10px;width:300px;margin:5px} button{padding:10px 20px;background:#007bff;color:white;border:none}</style>
</head><body>
<h1>Add Student / Enter Marks</h1>
<form method="POST" action="/students">@csrf
<input name="name" placeholder="Student Name" required><br>
<input name="class" placeholder="Class e.g. S1" required><br>
<input name="marks" type="number" placeholder="Marks" required><br>
<button type="submit">Save Student</button>
</form><br><a href="/students">Back to List</a>
</body></html>
