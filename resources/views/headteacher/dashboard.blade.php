<!DOCTYPE html>
<html><head><title>Head Teacher Dashboard</title><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="font-family:sans-serif;background:#f4f4f4;padding:20px">
<h1>Head Teacher Dashboard</h1>
<p>Welcome, Head Teacher</p>
<div style="display:flex;gap:15px;flex-wrap:wrap">
<div style="background:#fff;padding:20px;border-radius:10px;flex:1"><h3>Total Students</h3><h1>{{ $totalStudents }}</h1></div>
<div style="background:#fff;padding:20px;border-radius:10px;flex:1"><h3>Total Teachers</h3><h1>{{ $totalTeachers }}</h1></div>
<div style="background:#fff;padding:20px;border-radius:10px;flex:1"><h3>Total Users</h3><h1>{{ $totalUsers }}</h1></div>
</div>
<br><a href="/dashboard">Back to Dashboard</a>
</body></html>
