<! All PHP code has been removed from this form.
    The form will not work without PHP.
    See contactForm.inc.php for full code.
    Need to add Compose package - See video for setrup.>
    <div>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>#target" method="POST">
            <h2>Reach Out</h2>
            <label for="fname">First Name</label>
            <span class="error"></span>
            <input type="text" id="fname" name="fname" value="">
            <label for="lname">Last Name</label>
            <span class="error"></span>
            <input type="text" id="lname" name="lname" value="">
            <label for="email">Email</label>
            <span class="error"></span>
            <input type="text" id="email" name="email" value="">
            <label for="message">Message</label>
            <span class="error"></span>
            <textarea type="text" id="message" name="message" value=""></textarea>
            <button type="submit">Submit</button>
        </form>

    </div>