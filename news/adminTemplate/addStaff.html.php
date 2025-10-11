<h2>Add Staff</h2>
<form action="/admin/addStaff" method="POST">
    <label>Username</label>
    <input type="text" name="staff[username]" required/>
    <label>Password</label>
    <input type="password" name="staff[password]" required/>
    <input type="submit" name="submit" value="submit" />
</form>