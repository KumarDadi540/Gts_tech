<html>
<form method="POST" name="email" action="sendemail.php" enctype="multipart/form-data">
    <table border=0 cellPadding=5 cellSpacing=10 width=100%>
        <tr>
            <td><label for='position'>Position:</label></td>
            <td><input type=text name=position class=position value="" READONLY size=35 /></td>
        </tr>
        <tr>
            <td><label for='uploaded_file'>Resume:</label></td>
            <td><input type="file" name="uploaded_file"></td>
        </tr>
        <tr>
            <td colSpan=2 align=center><input class=subbtn type="submit" value="Submit" name='submit' /></td>
        </tr>
        <tr>
            <td colSpan=2><hr /></td>
        </tr>
        <tr>
            <td colSpan=2 align=center style="padding-top: 5px;"><input type=button value="Close Window" class="close" /></td>
        </tr>
    </table>
</form>
</html>
