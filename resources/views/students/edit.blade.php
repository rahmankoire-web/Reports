<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        </head>
        <body style="font-family:Arial;background:#f3f5f9;padding:20px">

        <div style="max-width:600px;margin:auto;background:white;padding:25px;border-radius:12px">

        <h2>Edit Student Details</h2>

        @if($errors->any())
            @foreach($errors->all() as $error)
                    <p style="color:red">{{ $error }}</p>
                        @endforeach
                        @endif

                        <form method="POST" action="{{ route('students.update',$student) }}">
                            @csrf
                                @method('PUT')

                                    @foreach([
                                            'admission_no'=>'Admission Number',
                                                    'first_name'=>'First Name',
                                                            'last_name'=>'Last Name',
                                                                    'academic_year'=>'Academic Year',
                                                                            'parent_name'=>'Parent Name',
                                                                                    'parent_phone'=>'Parent Phone'
                                                                                        ] as $field=>$label)

                                                                                                <label>{{ $label }}</label><br>
                                                                                                        <input name="{{ $field }}"
                                                                                                                    value="{{ old($field,$student->$field) }}"
                                                                                                                                style="width:100%;padding:12px;margin:8px 0 15px;box-sizing:border-box">
                                                                                                                                        <br>

                                                                                                                                            @endforeach

                                                                                                                                                <label>Gender</label>
                                                                                                                                                    <select name="gender" style="padding:12px;width:100%">
                                                                                                                                                            <option value="Male" @selected($student->gender=='Male')>Male</option>
                                                                                                                                                                    <option value="Female" @selected($student->gender=='Female')>Female</option>
                                                                                                                                                                        </select>

                                                                                                                                                                            <br><br>

                                                                                                                                                                                <label>Class</label>
                                                                                                                                                                                    <select name="class_name" style="padding:12px;width:100%">
                                                                                                                                                                                            @foreach(['S.1','S.2','S.3','S.4','S.5','S.6'] as $class)
                                                                                                                                                                                                        <option value="{{ $class }}" @selected($student->class_name==$class)>
                                                                                                                                                                                                                        {{ $class }}
                                                                                                                                                                                                                                    </option>
                                                                                                                                                                                                                                            @endforeach
                                                                                                                                                                                                                                                </select>

                                                                                                                                                                                                                                                    <br><br>

                                                                                                                                                                                                                                                        <button style="padding:13px;background:green;color:white;border:0">
                                                                                                                                                                                                                                                                Update Student
                                                                                                                                                                                                                                                                    </button>
                                                                                                                                                                                                                                                                    </form>

                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                    </body>
                                                                                                                                                                                                                                                                    </html>