<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
    </head>
    <body style="font-family:Arial;padding:25px;background:#f3f5f9">

    <div style="background:white;padding:25px;max-width:600px;margin:auto">

        <h2>Student Information</h2>

            <p><b>Admission Number:</b> {{ $student->admission_no }}</p>
                <p><b>First Name:</b> {{ $student->first_name }}</p>
                    <p><b>Last Name:</b> {{ $student->last_name }}</p>
                        <p><b>Gender:</b> {{ $student->gender }}</p>
                            <p><b>Class:</b> {{ $student->class_name }}</p>
                                <p><b>Academic Year:</b> {{ $student->academic_year }}</p>
                                    <p><b>Parent:</b> {{ $student->parent_name }}</p>
                                        <p><b>Parent Phone:</b> {{ $student->parent_phone }}</p>

                                            <a href="{{ route('students.edit',$student) }}">Edit Student</a>
                                                |
                                                    <a href="{{ route('students.index') }}">Back</a>

                                                    </div>
                                                    </body>
                                                    </html>