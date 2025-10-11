<h2>Register</h2>
<form action="/public/userRegistration" method="POST">
    <label>Name</label>
    <input type="text" name="user[name]" required/>
    <label>Email</label>
    <input type="text" name="user[email]" required/>
    <label>Password</label>
    <input type="password" name="user[password]" required/>
    <input type="submit" name="submit" value="submit" />
</form>