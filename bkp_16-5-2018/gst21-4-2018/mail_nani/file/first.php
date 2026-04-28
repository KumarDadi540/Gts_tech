<html><form method="POST" name="email" action="sendmail.php" enctype="multipart/form-data" onsubmit="return validateForm()";>

    <table border=0 cellPadding=5 cellSpacing=10 width=100%>
   
        <tr>
            <td><label for='name'>Name:</label></td>
            <td><input  type="text" name="name" maxlength="50" size="30"></td>
        </tr>
         <tr>
            <td><label for='familyname'>Family Name:</label></td>
            <td><input  type="text" name="fname" maxlength="50" size="30"></td>
        </tr>
         <tr>
            <td><label for='age'>Age:</label></td>
            <td><input  type="text" name="age" maxlength="50" size="30"></td>
        </tr>
        <tr>
            <td><label for='experience'>Years of Experience:</label></td>
            <td><input  type="text" name="exp" maxlength="50" size="30"></td>
        </tr>
        <tr>
            <td><label for='university'>University Attened:</label></td>
            <td><input  type="text" name="university" maxlength="50" size="30"></td>
        </tr>
         <tr>
            <td><label for='phone'>Phone Number:</label></td>
            <td><input  type="text" name="phone" maxlength="50" size="30"></td>
        </tr>
        <tr>
            <td><label for='resume'>Resume:</label></td>
            <td><input type="file" name="resume"></td>
        </tr>
        <tr>
            <td colSpan=2 align=center><input class=subbtn type="submit" value="Submit" name='submit' /></td>
        </tr>
        
    </table>
</form>
</html>

<?php
$name=$_POST['name'];
$fname=$_POST['fname'];
$age=$_POST['age'];
$exp=$_POST['exp'];
$university=$_POST['university'];
$phone=$_POST['phone'];

$email_to='pnani197@gmail.com';

$emailsubject=ucfirst($name).' Resume';
$body.="Hi,\n";
$body.="Please find Mr.".$name." details below:\n\n";
$body.="Name: ".$name."\n";
$body.="Family Name: ".$fname." \n";
$body.="Age: ".$age." \n";
$body.="Experience: ".$exp." \n";
$body.="University: ".$university." \n";
$body.="Phone: ".$phone." \n";

mail("rajletsgetlost@gmail.com", $emailsubject, $body, "From:" . $name);
  echo "completed";
  ?>