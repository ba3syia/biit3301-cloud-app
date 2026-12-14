<h1>Create Student</h1>

<form action="{{ route('students.store') }}" method="POST">

    @csrf

    <div style = "margin-bottom: 13px;">
        <label>First Name</label><br>
        <input type = "text" name = "first_name" placeholder = "Enter your first name">
    </div>

    <div style ="margin-bottom: 13px;">

        <label>Last Name</label><br>
        <input type = "text" name = "last_name" placeholder = "Enter your last name">
    </div>

    <button type="submit"> Save </button>

</form>