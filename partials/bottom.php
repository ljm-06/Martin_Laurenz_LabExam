<?php
/*
 * partials/bottom.php
 * Closes the form column and adds the copyright line and help button.
 */
?>
        </div>

        <p class="copyright">&copy; <?= date('Y') ?> KeySpace · Secure access, simplified.</p>
    </main>
</div>

<button type="button" class="help-btn" aria-expanded="false" aria-controls="help-card" title="Help">?</button>
<div class="help-card" id="help-card" role="dialog" aria-label="Help" hidden>
    <p class="help-card__title">Need a hand?</p>
    <ul>
        <li>All fields are required.</li>
        <li>Passwords need 8+ characters with uppercase, lowercase, a number, and a symbol.</li>
        <li>Use <strong>Show</strong> to check what you typed.</li>
    </ul>
</div>
</body>
</html>
