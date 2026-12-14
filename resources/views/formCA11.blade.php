<!DOCTYPE html>
<html>
<head>

    <!-- Title Form-->
     <title>Student Form</title>

</head>

    <body>
   
        <h2>Student Form</h2>

        <form action="{{ route(

            <div>
                <label>First Name</label><br>

                <input
                    type="text" name="firstName">

            </div>

            <br>

            <div>
                <label>Last Name</label><br>

                <input
                    type="text" name="lastName">

            </div>

            <br>

            <button
                type="submit">

                Submit
            </button> 
            
        </form>