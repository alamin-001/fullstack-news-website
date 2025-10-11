<article>
    Welcome to Northampton News. All the local news and events.

    <p>Email enquiries@northamptonnews.com</p>
    <p>Telephone 01604 112 112</p>
</article>
<form action="/public/contact" method="post">
    <label for="name">Name</label>
    <input type="text" name="contact[name]" id="name" required />
    <label for="email">Email</label>
    <input type="email" name="contact[email]" id="email" required />
    <label for="telephone">Telephone</label>
    <input type="tel" name="contact[telephone]" id="telephone" required />
    <label for="message">Message</label>
    <textarea name="contact[message]" id="message" required></textarea>
    <input type="submit" value="Send" name="submit" />
</form>