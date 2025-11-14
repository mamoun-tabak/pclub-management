<tr>
    <th scope="row">{{ $students->firstItem() + $index }}</th>
    <td>{{ $student->name }}</td>
    <td dir="ltr">{{ $student->university_id }}</td>
    <td>{{ $student->college }}</td>
    <td>{{ $student->committee->name }}</td>
    <td width="150">
        <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-circle btn-outline-primary" title="عرض"><i class="fa fa-eye"></i></a>
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-circle btn-outline-secondary" title="تعديل"><i class="fa fa-edit"></i></a>
        <form method="POST" action="{{ route('students.destroy', $student->id) }}" onsubmit="confirm('هل أنت متأكد ؟')" style="display: inline">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-sm btn-circle btn-outline-danger" title="حذف"><i class="fa fa-times"></i></button>
        </form>    
    </td>
</tr>