<h1>Student List</h1>

<a href = "{{ route('students.create') }}"> Add new student </a>

<table border = "1">

    <tr>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Actions</th>
    </tr>

    @foreach($students as $s)

    <tr>

        <td>{{ $s->first_name }}</td>
        <td>{{ $s->last_name }}</td>

        <td>

            <a href = "{{ route('students.edit', $s->id) }}"> Edit </a>

            <form action = "{{ route('students.destroy', $s->id) }}" method = "POST">

                @csrf
                @method('DELETE')

                <button type = "submit"> Delete </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>