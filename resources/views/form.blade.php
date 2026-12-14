<!DOCTYPE html>
<html>
<head>

        <!-- title Form -->
              <!-- title Form -->
        <title>Student Form</title>

        <style>

        body {
            text-align: center;
            font-family: Arial;
        }

        form {
            display: inline-block;
            text-align: left;
        }

        input, textarea {
            width: 250px;
            margin-bottom: 10px;
        }

    </style>

</head>

    <body>

        <h2>Student Form</h2>

        <form action="/submit" method="POST">
            @csrf
            <!-- important/ required dlm Form -->

            <div>
                <label>Name</label><br>
                <input type="text" name="name">
            </div>

            <br>

            <div>
                <label>Phone</label><br>
                <input type="text" name="phone">
            </div>

            <!-- line break -->
            <br> 

            <div>
                <label>Address</label><br>
                <textarea name="address"></textarea>
            </div>

            <br>

            <!-- Submit Button -->
             <button
                type="submit"
            >
                Submit
            </button>

        </form>

</body>
</html>