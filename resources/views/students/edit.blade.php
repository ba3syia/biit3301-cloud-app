<h1>Edit Student</h1>

<form action="{{ route('students.update', $student->id) }}" method="POST">

    @csrf
    @method('PUT')

    <input type = "text" name = "first_name" value = "{{ $student->first_name }}">

    <input type = "text" name = "last_name" value = "{{ $student->last_name }}">

    <button type = "submit"> Update </button>

</form>