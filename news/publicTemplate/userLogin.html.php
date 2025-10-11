<h2>Login</h2>
<form action="/public/userLogin" method="POST">
    <label>Email</label>
    <input type="text" name="user[email]" required/>
    <label>Password</label>
    <input type="password" name="user[password]" required/>
    <input type="submit" name="submit" value="submit" />
</form>